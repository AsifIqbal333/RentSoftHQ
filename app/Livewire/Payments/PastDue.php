<?php

namespace App\Livewire\Payments;

use App\Exports\PastDuePaymentExport;
use App\Enums\InvoiceStatus;
use App\Livewire\Paginator;
use App\Models\Invoice;
use App\Scopes\OwnerScope;
use Maatwebsite\Excel\Facades\Excel;

class PastDue extends Paginator
{
    public $leasesIds;

    public function mount()
    {
        parent::mount();
        $this->leasesIds = tenant_lease_ids();
    }
    public function render()
    {
        return view('livewire.payments.past-due', [
            'invoices' => Invoice::query()
                ->with(['lease'])
                ->when($this->isAdmin, fn($q) => $q->with('owner:id,name,email'))
                ->when($this->isTenant, fn($q) => $q->withoutGlobalScope(OwnerScope::class)->whereIn('lease_id', tenant_lease_ids()))
                ->where('status', InvoiceStatus::OVERDUE->value)
                ->when($this->start_date, fn($q) => $q->whereDate('due_date', '>=', $this->start_date))
                ->when($this->end_date, fn($q) => $q->whereDate('due_date', '<=', $this->end_date))
                ->latest()
                ->paginate($this->limit)
        ]);
    }

    public function export($type)
    {
        if ($type === 'excel') {
            $name = 'past-due-payments.xlsx';
            $format = \Maatwebsite\Excel\Excel::XLSX;
        } elseif ($type === 'csv') {
            $name = 'past-due-payments.csv';
            $format = \Maatwebsite\Excel\Excel::CSV;
        } elseif ($type === 'pdf') {
            $name = 'past-due-payments.pdf';
            $format = \Maatwebsite\Excel\Excel::DOMPDF;
        }

        return Excel::download(new PastDuePaymentExport($this->start_date, $this->end_date), $name, $format);
    }
}
