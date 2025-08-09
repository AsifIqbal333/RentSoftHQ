<?php

namespace App\Livewire;

use App\Models\Property;
use Livewire\Component;
use Livewire\WithPagination;

class Properties extends Paginator
{
    public function render()
    {
        return view('livewire.properties', [
            'properties' => Property::query()
                ->with(['lease.tenant'])
                ->when($this->isAdmin, fn($q) => $q->with('owner:id,name,email'))
                ->when($this->query, fn($q) => $q->whereLikes(['type', 'house_no', 'location', 'note', 'rent', 'status', 'lease.tenant.first_name', 'lease.tenant.last_name', 'owner.name', 'owner.email'], $this->query))
                ->latest()
                ->paginate($this->limit)
        ]);
    }

    public function deleteProperty($id)
    {
        Property::find($id)?->delete();
    }
}
