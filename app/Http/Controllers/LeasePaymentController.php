<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Enums\FineStatus;
use App\Enums\InvoiceStatus;
use App\Http\Requests\LeasePaymentRequest;
use App\Models\Invoice;
use App\Models\Lease;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LeasePaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Lease $lease)
    {
        $data = $this->calculateLeaseBalance($lease);

        return view('leases.payment', compact('lease', 'data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LeasePaymentRequest $request, Lease $lease)
    {
        $paidAmount = (float) $request->paid_amount;
        $paymentDate = Carbon::parse($request->payment_date);

        DB::beginTransaction();
        try {
            $this->processPayment($lease, $paidAmount, $paymentDate, $request->mode);

            DB::commit();

            return redirect()->route(route_name() . '.leases.index')
                ->with('success', 'Payment processed successfully!');

        } catch (\Exception $e) {
            DB::rollback();

            return back()
                ->withErrors(['error' => 'Payment processing failed: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Calculate current balance and rent for a lease
     */
    private function calculateLeaseBalance(Lease $lease)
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
    private function processPayment(Lease $lease, float $paidAmount, Carbon $paymentDate, string $mode)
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
                $this->processFullPayment($invoice, $fine, $remainingInvoiceAmount, $paymentDate, $mode, $totalBalance, $previouslyPaid);
                $remainingAmount -= $remainingInvoiceAmount;
                $totalBalance -= $remainingInvoiceAmount;

            } else {
                // Partial payment for this invoice
                $this->processPartialPayment($invoice, $fine, $remainingAmount, $paymentDate, $mode, $totalBalance, $previouslyPaid, $invoiceAmount, $fineAmount);
                $totalBalance -= $remainingAmount;
                $remainingAmount = 0;
            }
        }
    }

    /**
     * Process full payment for an invoice
     */
    private function processFullPayment(Invoice $invoice, $fine, float $amount, Carbon $paymentDate, string $mode, float $previousBalance, float $previouslyPaid)
    {
        // Mark invoice as paid
        $invoice->update(['status' => InvoiceStatus::PAID->value]);

        // Mark fine as paid if exists
        if ($fine) {
            $fine->update(['status' => FineStatus::PAID->value]);
        }

        // Create payment record
        Payment::create([
            'invoice_id' => $invoice->id,
            'owner_id' => $invoice->owner_id,
            'amount' => $amount,
            'mode' => $mode,
            'type' => 'full',
            'paid_at' => $paymentDate,
            'previous_balance' => ($previousBalance - $amount)
            // 'previous_balance' => $previousBalance
        ]);
    }

    /**
     * Process partial payment for an invoice
     */
    private function processPartialPayment(Invoice $invoice, $fine, float $paidAmount, Carbon $paymentDate, string $mode, float $previousBalance, float $previouslyPaid, float $invoiceAmount, float $fineAmount)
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
        Payment::create([
            'invoice_id' => $invoice->id,
            'owner_id' => $invoice->owner_id,
            'amount' => $paidAmount,
            'mode' => $mode,
            'type' => $paymentType,
            'paid_at' => $paymentDate,
            'previous_balance' => ($previousBalance - $paidAmount)
            // 'previous_balance' => $previousBalance
        ]);
    }

    /**
     * Calculate total balance from unpaid invoices
     */
    private function calculateTotalBalance($unpaidInvoices)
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

    /**
     * Get payment history for a lease
     */
    // public function paymentHistory(Lease $lease)
    // {
    //     $payments = Payment::whereHas('invoice', function ($query) use ($lease) {
    //         $query->where('lease_id', $lease->id);
    //     })
    //         ->with([
    //             'invoice' => function ($query) {
    //                 $query->with('fine');
    //             }
    //         ])
    //         ->orderBy('paid_at', 'desc')
    //         ->paginate(15);

    //     return view('leases.payment-history', compact('lease', 'payments'));
    // }
}
