<?php

namespace App\Exports;

use App\Models\Payment;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class PaymentsExport implements FromView
{
    public function __construct(public string $query, public string $start_date, public string $end_date)
    {
    }

    public function view(): View
    {
        return view('exports.payments', [
            'type' => 'all',
            'payments' => Payment::query()
                ->with(['invoice', 'lease'])
                ->when($this->query, fn($q) => $q->whereLikes(['lease.tenant.first_name', 'lease.tenant.last_name', 'lease.property.location'], $this->query))
                ->when($this->start_date, fn($q) => $q->whereDate('paid_at', '>=', $this->start_date))
                ->when($this->end_date, fn($q) => $q->whereDate('paid_at', '<=', $this->end_date))
                ->latest()
                ->get()
        ]);
    }
}
