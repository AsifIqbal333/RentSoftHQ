<?php

namespace App\Livewire\Repairs;

use App\Livewire\Paginator;
use App\Models\RepairRequest;

class Index extends Paginator
{
    public function render()
    {
        return view('livewire.repairs.index', [
            'requests' => RepairRequest::query()
                ->with(['property'])
                ->when($this->isAdmin, fn($q) => $q->with('owner:id,name,email'))
                ->withCount('files')
                ->when($this->query, fn($q) => $q->whereLikes(['name', 'email', 'phone', 'property.house_no', 'property.location', 'owner.name', 'owner.email'], $this->query))
                ->when($this->start_date, fn($q) => $q->whereDate('created_at', $this->start_date))
                ->when($this->end_date, fn($q) => $q->whereDate('created_at', $this->end_date))
                ->latest()
                ->paginate($this->limit)
        ]);
    }
}
