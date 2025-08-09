<?php

namespace App\Livewire;

use App\Models\Lease;


class Leases extends Paginator
{
    public function render()
    {
        return view('livewire.leases', [
            'leases' => Lease::query()
                ->with(['property', 'tenant'])
                ->when($this->isAdmin, fn($q) => $q->with('owner:id,name,email'))
                ->when($this->isTenant, fn($q) => $q->where('tenant_id', tenant_id()))
                ->when($this->query, fn($q) => $q->whereLikes(['amount', 'property.type', 'property.house_no', 'property.location', 'tenant.first_name', 'tenant.last_name', 'tenant.email', 'owner.name', 'owner.email'], $this->query))
                ->when($this->start_date, fn($q) => $q->whereDate('started_at', $this->start_date))
                ->when($this->end_date, fn($q) => $q->whereDate('started_at', $this->end_date))
                ->latest()
                ->paginate($this->limit)
        ]);
    }

    public function deleteLease($id)
    {
        Lease::find($id)?->delete();
    }
}
