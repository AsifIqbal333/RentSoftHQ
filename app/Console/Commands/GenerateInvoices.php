<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\Invoice;
use App\Models\Lease;
use App\Scopes\OwnerScope;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Console\Command;

class GenerateInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoices:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will generate invoices for each lease on each month';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $owners = User::select(['id'])->where('role_id', UserRole::OWNER->value)->get();

        foreach ($owners as $owner) {
            // Calculate before how many days the invoice will generate
            $daysBefore = (int) (setting('days-before', $owner->id) ?? 5);
            // $invoiceDueDays = (int) (setting('due-date') ?? 5);
            // $invoiceDueDate = now()->addDays($invoiceDueDays);

            $today = Carbon::today();
            $infoMessage = "Running invoice generation for: " . $today->toDateString();
            Log::info($infoMessage);
            $this->info($infoMessage);

            // Get all active leases
            $leases = Lease::withoutGlobalScope(OwnerScope::class)->where('owner_id', $owner->id)->where('active', true)->get();

            foreach ($leases as $lease) {
                $dueDay = $lease->due_date;

                // Calculate the next due date after today
                $nextDueDate = $today->copy()->setDay($dueDay);
                if ($nextDueDate->lt($today)) {
                    $nextDueDate->addMonth();
                }

                // Calculate invoice generation date (5 days before due date)
                $invoiceGenerationDate = $nextDueDate->copy()->subDays($daysBefore);
                $this->line("Lease {$lease->id}, Generate on: {$invoiceGenerationDate->toDateString()}");

                // Check if today is the invoice generation date
                if ($today->isSameDay($invoiceGenerationDate)) {
                    // Check if an invoice already exists for the target month
                    $existingInvoice = Invoice::query()
                        ->withoutGlobalScope(OwnerScope::class)
                        ->where('owner_id', $owner->id)
                        ->where('lease_id', $lease->id)
                        ->whereYear('due_date', $nextDueDate->year)
                        ->whereMonth('due_date', $nextDueDate->month)
                        ->exists();

                    if (!$existingInvoice) {
                        // Create the invoice
                        $this->createInvoice($lease);
                        $message = "Created invoice for lease ID: {$lease->id} (Due: {$nextDueDate->toDateString()})";

                        Log::info($message);
                        $this->info($message);
                    } else {
                        $errorMessage = "Invoice already exists for lease ID: {$lease->id} for {$nextDueDate->format('F Y')}";
                        Log::error($errorMessage);
                        $this->error($errorMessage);
                    }
                }
            }
        }


        $this->info('Invoice generation process completed.');
        return 0;

    }

    protected function createInvoice(Lease $lease)
    {
        $invoiceNumber = 'INV_' . strtoupper(Str::random(8));
        $dueDate = now()->setDay($lease->due_date);

        Invoice::create([
            'owner_id' => $lease->owner_id,
            'lease_id' => $lease->id,
            'number' => $invoiceNumber,
            'amount' => $lease->amount,
            'due_date' => $dueDate,
        ]);
    }
}
