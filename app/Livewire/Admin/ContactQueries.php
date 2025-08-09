<?php

namespace App\Livewire\Admin;

use App\Livewire\Paginator;
use App\Models\ContactusQuery;

class ContactQueries extends Paginator
{
    public function render()
    {
        return view('livewire.admin.contact-queries', [
            'queries' => ContactusQuery::query()
                ->when($this->query, fn($q) => $q->whereLikes(['name', 'email', 'phone', 'subject'], $this->query))
                ->when($this->start_date, fn($q) => $q->whereDate('created_at', '>=', $this->start_date), fn($q) => $q->whereMonth('created_at', now()->month))
                ->when($this->end_date, fn($q) => $q->whereDate('created_at', '<=', $this->end_date))
                ->latest()
                ->paginate($this->limit)
        ]);
    }

    public function deleteQuery($id)
    {
        ContactusQuery::where('id', $id)?->delete();
    }
}
