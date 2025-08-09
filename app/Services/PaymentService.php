<?php

namespace App\Services;

use App\Enums\FineStatus;
use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use App\Models\Lease;
use App\Models\Payment;
use Carbon\Carbon;

class PaymentService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function calculateOutstandingBalance(Lease $lease): array
    {
        $unpaidInvoices = Invoice::where('lease_id', $lease->id)
            ->where('status', InvoiceStatus::UNPAID->value)
            ->orderBy('due_date', 'asc')
            ->with('fine')
            ->get();

        $breakdown = [];
        $total = 0;

        foreach ($unpaidInvoices as $invoice) {
            $invoiceAmount = (float) $invoice->amount;
            $fineAmount = $invoice->fine ? (float) $invoice->fine->amount : 0;
            $invoiceTotal = $invoiceAmount + $fineAmount;

            $breakdown[] = [
                'invoice_id' => $invoice->id,
                'due_date' => $invoice->due_date,
                'invoice_amount' => $invoiceAmount,
                'fine_amount' => $fineAmount,
                'total_amount' => $invoiceTotal,
                'overdue_days' => Carbon::now()->diffInDays($invoice->due_date, false)
            ];

            $total += $invoiceTotal;
        }

        return [
            'total_outstanding' => $total,
            'invoice_breakdown' => $breakdown,
            'total_invoices' => count($breakdown)
        ];
    }

    /**
     * Calculate current balance and rent for a lease
     */
    public function calculateLeaseBalance(Lease $lease)
    {
        // Get all unpaid invoices for this lease, ordered by due_date (oldest first)
        $unpaidInvoices = Invoice::where('lease_id', $lease->id)
            ->whereNot('status', InvoiceStatus::PAID->value)
            ->orderBy('due_date', 'asc')
            ->with(['fine'])
            ->withSum('payments', 'amount')
            ->get();

        $totalBalance = 0;
        $currentMonthRent = 0;
        $currentMonth = Carbon::now()->format('Y-m');

        foreach ($unpaidInvoices as $invoice) {
            $invoiceAmount = (float) $invoice->amount;
            $fineAmount = $invoice->fine ? (float) $invoice->fine->amount : 0;
            $totalInvoiceAmount = $invoiceAmount + $fineAmount;
            // Calculate how much has been paid previously for this invoice
            // $previouslyPaid = $invoice->payments->sum('amount');
            $previouslyPaid = $invoice->payments_sum_amount;
            $remainingAmount = $totalInvoiceAmount - $previouslyPaid;

            // Only add remaining amount to balance
            if ($remainingAmount > 0) {
                $totalBalance += $remainingAmount;

                // Check if this is current month's invoice
                $invoiceMonth = Carbon::parse($invoice->due_date)->format('Y-m');
                if ($invoiceMonth === $currentMonth) {
                    $currentMonthRent = $remainingAmount;
                }
            }
        }

        return [
            'current_balance' => number_format($totalBalance, 2),
            'current_rent' => number_format($currentMonthRent, 2),
            'unpaid_invoices' => $unpaidInvoices
        ];
    }

    /**
     * Process payment against invoices (oldest first)
     */
    public function processPayment(Lease $lease, float $paidAmount, Carbon $paymentDate, string $mode, string $referenceId = null)
    {
        // Get all unpaid invoices ordered by due_date (oldest first)
        $unpaidInvoices = Invoice::where('lease_id', $lease->id)
            ->whereNot('status', InvoiceStatus::PAID->value)
            ->orderBy('due_date', 'asc')
            ->with(['fine', 'payments'])
            ->get();

        $remainingAmount = $paidAmount;
        $totalBalance = $this->calculateTotalBalance($unpaidInvoices);

        foreach ($unpaidInvoices as $invoice) {
            if ($remainingAmount <= 0) {
                break;
            }

            $invoiceAmount = (float) $invoice->amount;
            $fine = $invoice->fine;
            $fineAmount = $fine ? (float) $fine->amount : 0;
            $totalInvoiceAmount = $invoiceAmount + $fineAmount;

            // Calculate how much has been paid previously for this invoice
            $previouslyPaid = (float) $invoice->payments->sum('amount');
            $remainingInvoiceAmount = $totalInvoiceAmount - $previouslyPaid;

            // Skip if this invoice is already fully paid
            if ($remainingInvoiceAmount <= 0) {
                continue;
            }

            if ($remainingAmount >= $remainingInvoiceAmount) {
                // Full payment for remaining amount of this invoice
                $this->processFullPayment($invoice, $fine, $remainingInvoiceAmount, $paymentDate, $mode, $totalBalance, $referenceId);
                $remainingAmount -= $remainingInvoiceAmount;
                $totalBalance -= $remainingInvoiceAmount;

            } else {
                // Partial payment for this invoice
                $this->processPartialPayment($invoice, $fine, $remainingAmount, $paymentDate, $mode, $totalBalance, $previouslyPaid, $invoiceAmount, $fineAmount, $referenceId);
                $totalBalance -= $remainingAmount;
                $remainingAmount = 0;
            }
        }
    }

    /**
     * Process full payment for an invoice
     */
    public function processFullPayment(Invoice $invoice, $fine, float $amount, Carbon $paymentDate, string $mode, float $previousBalance, string $referenceId = null)
    {
        // Mark invoice as paid
        $invoice->update(['status' => InvoiceStatus::PAID->value]);

        // Mark fine as paid if exists
        if ($fine) {
            $fine->update(['status' => FineStatus::PAID->value]);
        }

        // Create payment record
        return Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => $amount,
            'mode' => $mode,
            'type' => 'full',
            'paid_at' => $paymentDate,
            'previous_balance' => ($previousBalance - $amount),
            // 'previous_balance' => $previousBalance,
            'reference_id' => $referenceId
        ]);
    }

    /**
     * Process partial payment for an invoice
     */
    public function processPartialPayment(Invoice $invoice, $fine, float $paidAmount, Carbon $paymentDate, string $mode, float $previousBalance, float $previouslyPaid, float $invoiceAmount, float $fineAmount, string $referenceId = null)
    {
        $remainingPayment = $paidAmount;

        // Calculate how much fine has been paid previously
        $finePayments = 0;
        if ($fine) {
            // Get payments that were applied to fine
            $totalPreviousPayments = $previouslyPaid;
            $finePayments = min($totalPreviousPayments, $fineAmount);
        }

        $remainingFine = $fineAmount - $finePayments;

        // First, try to pay off remaining fine if exists
        if ($fine && $remainingFine > 0) {
            if ($remainingPayment >= $remainingFine) {
                // Can pay off remaining fine completely
                $fine->update(['status' => FineStatus::PAID->value]);
                $remainingPayment -= $remainingFine;
            }
            // If can't pay full fine, we still record the payment but fine remains unpaid
        }

        // Check if this payment completes the invoice
        $totalNeeded = $invoiceAmount + $fineAmount;
        $totalPaid = $previouslyPaid + $paidAmount;

        $paymentType = ($totalPaid >= $totalNeeded) ? 'full' : 'partial';

        // If invoice is now fully paid, mark it as paid
        if ($paymentType === 'full') {
            $invoice->update(['status' => InvoiceStatus::PAID->value]);
            if ($fine && $fine->status !== FineStatus::PAID->value) {
                $fine->update(['status' => FineStatus::PAID->value]);
            }
        }

        // Create payment record
        return Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => $paidAmount,
            'mode' => $mode,
            'type' => $paymentType,
            'paid_at' => $paymentDate,
            'previous_balance' => ($previousBalance - $paidAmount),
            // 'previous_balance' => $previousBalance,
            'reference_id' => $referenceId
        ]);
    }

    /**
     * Calculate total balance from unpaid invoices
     */
    public function calculateTotalBalance($unpaidInvoices)
    {
        $total = 0;

        foreach ($unpaidInvoices as $invoice) {
            $invoiceAmount = (float) $invoice->amount;
            $fineAmount = $invoice->fine ? (float) $invoice->fine->amount : 0;
            $totalInvoiceAmount = $invoiceAmount + $fineAmount;

            // Subtract what has been paid previously
            $previouslyPaid = (float) $invoice->payments->sum('amount');
            $remainingAmount = $totalInvoiceAmount - $previouslyPaid;

            if ($remainingAmount > 0) {
                $total += $remainingAmount;
            }
        }

        return $total;
    }
}
