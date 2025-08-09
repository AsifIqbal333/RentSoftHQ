<?php

namespace App\Livewire\Payments;

use App\Exports\PaymentsExport;
use App\Livewire\Paginator;
use App\Models\Payment;
use Maatwebsite\Excel\Facades\Excel;

class All extends Paginator
{
    public $invoicesIds;

    public function mount()
    {
        parent::mount();
        $this->invoicesIds = tenant_invoice_ids();
    }
    public function render()
    {
        return view('livewire.payments.all', [
            'payments' => Payment::query()
                ->with(['invoice', 'lease'])
                ->when($this->isAdmin, fn($q) => $q->with('owner:id,name,email'))
                ->when($this->isTenant, fn($q) => $q->whereIn('invoice_id', $this->invoicesIds))
                ->when($this->query, fn($q) => $q->whereLikes(['lease.tenant.first_name', 'lease.tenant.last_name', 'lease.property.location', 'owner.name', 'owner.email'], $this->query))
                ->when($this->start_date, fn($q) => $q->whereDate('paid_at', '>=', $this->start_date), fn($q) => $q->whereMonth('created_at', now()->month))
                ->when($this->end_date, fn($q) => $q->whereDate('paid_at', '<=', $this->end_date))
                ->latest()
                ->paginate($this->limit)
        ]);
    }

    public function export($type)
    {
        if ($type === 'excel') {
            $name = 'payments.xlsx';
            $format = \Maatwebsite\Excel\Excel::XLSX;
        } elseif ($type === 'csv') {
            $name = 'payments.csv';
            $format = \Maatwebsite\Excel\Excel::CSV;
        } elseif ($type === 'pdf') {
            $name = 'payments.pdf';
            $format = \Maatwebsite\Excel\Excel::DOMPDF;
        }

        return Excel::download(new PaymentsExport($this->query, $this->start_date, $this->end_date), $name, $format);
    }

}
