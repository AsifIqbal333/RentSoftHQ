<?php

use App\Enums\FineStatus;
use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use App\Scopes\OwnerScope;
use App\Models\Setting;

if (!function_exists('is_admin')) {
    function is_admin()
    {
        return request()->user()->isAdmin();
    }
}

if (!function_exists('is_onwer')) {
    function is_onwer()
    {
        return request()->user()->isOwner();
    }
}

if (!function_exists('setting')) {
    function setting(string $key, string $owner_id = null)
    {
        if (is_null($owner_id)) {
            $owner_id = owner_id();
        }

        $siteSettings = cache()->remember('siteSettings', 3600, fn() => Setting::withoutGlobalScope(OwnerScope::class)->where('owner_id', 2)->get()->keyBy('key'));

        return isset($siteSettings[$key]) ? $siteSettings[$key]->value : null;
    }
}

if (!function_exists('next_number')) {
    function next_number($lastNumber, $digits = 4)
    {
        $lastNumber = (int) $lastNumber;
        $length = strlen((string) $lastNumber);
        $length = $length > $digits ? $length : $digits;
        $nextNumber = $lastNumber + 1;

        return str_pad($nextNumber, $length, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('active_nav_item')) {
    function active_nav_item($route)
    {
        return request()->routeIs($route) ? 'active' : '';
    }
}

if (!function_exists('lease_current_balance')) {
    function lease_current_balance(Invoice $invoice)
    {
        // check current month lease invoice how much is paid so for
        $invoice->load(['fine' => fn($q) => $q->whereStatus(FineStatus::UNPAID->value)]);
        $invoice->loadSum('payments', 'amount');

        $invoiceAmount = (float) $invoice->amount;
        $fineAmount = $invoice->fine ? (float) $invoice->fine->amount : 0;
        $totalInvoiceAmount = $invoiceAmount + $fineAmount;

        // Calculate how much has been paid previously for this invoice
        $previouslyPaid = $invoice->payments_sum_amount;
        $remainingAmount = $totalInvoiceAmount - $previouslyPaid;

        return number_format($remainingAmount, 2);
    }
}

if (!function_exists('lease_previous_balance')) {
    function lease_previous_balance(string $lease_id)
    {
        $totalBalance = 0;

        // Get all unpaid invoices for this lease, not this one
        $unpaidInvoices = Invoice::query()
            ->where('lease_id', $lease_id)
            // ->whereNot('id', $invoice->id)
            ->whereNot('status', InvoiceStatus::PAID->value)
            ->with(['fine' => fn($q) => $q->whereStatus(FineStatus::UNPAID->value)])
            ->withSum('payments', 'amount')
            ->get();

        foreach ($unpaidInvoices as $invoice) {
            $invoiceAmount = (float) $invoice->amount;
            $fineAmount = $invoice->fine ? (float) $invoice->fine->amount : 0;
            $totalInvoiceAmount = $invoiceAmount + $fineAmount;

            // Calculate how much has been paid previously for this invoice
            $previouslyPaid = $invoice->payments_sum_amount;
            $remainingAmount = $totalInvoiceAmount - $previouslyPaid;

            // Only add remaining amount to balance
            if ($remainingAmount > 0) {
                $totalBalance += $remainingAmount;
            }
        }

        return number_format($totalBalance, 2);
    }
}

