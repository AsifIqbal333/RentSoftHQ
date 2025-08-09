<?php

namespace App\Exports;

use App\Models\Invoice;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Enums\InvoiceStatus;

class DuePaymentExport implements FromView
{
    public function __construct(public string $start_date, public string $end_date)
    {
    }

    public function view(): View
    {
        return view('exports.payments', [
            'type' => 'due',
            'invoices' => Invoice::query()
                ->with(['lease.tenant', 'lease.property'])
                ->whereNot('status', InvoiceStatus::PAID->value)
                ->whereMonth('created_at', now()->month)
                ->when($this->start_date, fn($q) => $q->whereDate('due_date', '>=', $this->start_date))
                ->when($this->end_date, fn($q) => $q->whereDate('due_date', '<=', $this->end_date))
                ->latest()
                ->get()
        ]);
    }
}
