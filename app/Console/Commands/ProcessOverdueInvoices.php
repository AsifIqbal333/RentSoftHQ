<?php

namespace App\Console\Commands;

use App\Enums\InvoiceStatus;
use App\Enums\UserRole;
use App\Models\Fine;
use App\Models\Invoice;
use App\Models\User;
use App\Scopes\OwnerScope;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ProcessOverdueInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoices:process-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process overdue invoices and apply fines';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today();
        $infoMessage = "Processing overdue invoices for: " . $today->toDateString();
        Log::info($infoMessage);
        $this->info($infoMessage);

        $owners = User::select(['id'])->where('role_id', UserRole::OWNER->value)->get();

        foreach ($owners as $owner) {
            // Get all unpaid invoices where due_date + grace_days has passed
            $invoices = Invoice::query()
                ->with(['lease'])
                ->withoutGlobalScope(OwnerScope::class)
                ->where('owner_id', $owner->id)
                ->where('status', InvoiceStatus::UNPAID->value)
                ->get()
                ->filter(function ($invoice) use ($today) {
                    $graceDays = $invoice->lease->grace_days ?? 0;
                    $dueDate = Carbon::parse($invoice->due_date);
                    $finalDueDate = $dueDate->copy()->addDays($graceDays + 1); // +1 day to apply fine next day
                    return $today->greaterThanOrEqualTo($finalDueDate);
                });

            foreach ($invoices as $invoice) {
                $this->processInvoice($invoice, $today);
            }
        }



        $this->info('Overdue invoice processing completed.');
        return 0;
    }

    protected function processInvoice(Invoice $invoice, Carbon $today)
    {
        // Check if fine already exists for this invoice in current month
        $existingFine = Fine::query()
            ->withoutGlobalScope(OwnerScope::class)
            // ->where('owner_id', $ownerId)
            ->where('invoice_id', $invoice->id)
            ->whereYear('created_at', $today->year)
            ->whereMonth('created_at', $today->month)
            ->exists();

        if (!$existingFine) {
            // Calculate fine amount (you can customize this logic)
            $fineAmount = $this->calculateFineAmount($invoice);

            // Create fine record
            Fine::create([
                'owner_id' => $invoice->owner_id,
                'invoice_id' => $invoice->id,
                'amount' => $fineAmount,
            ]);

            // Update invoice status
            $invoice->update([
                'status' => InvoiceStatus::OVERDUE->value
            ]);
            $message = "Applied fine of {$fineAmount} to invoice #{$invoice->number} and marked as overdue";

            Log::info($message);
            $this->info($message);
        } else {
            $errorMessage = "Fine already exists for invoice #{$invoice->number} this month";
            Log::error($errorMessage);
            $this->error($errorMessage);
        }
    }

    protected function calculateFineAmount(Invoice $invoice): string
    {
        $fineAmount = setting('fine-amount', $invoice->owner_id);

        if ($fineAmount) {
            return $fineAmount;
        }

        // if fine amount is not set by admin yet then set 5% of the invoice amount
        $finePercentage = 5;
        $fineAmount = ($invoice->amount * $finePercentage) / 100;

        return number_format($fineAmount, 2);
    }
}
