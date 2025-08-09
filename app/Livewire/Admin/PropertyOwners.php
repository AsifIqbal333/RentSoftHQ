<?php

namespace App\Livewire\Admin;

use App\Enums\UserRole;
use App\Livewire\Paginator;
use App\Models\User;

class PropertyOwners extends Paginator
{
    public function render()
    {
        return view('livewire.admin.property-owners', [
            'users' => User::query()
                ->with('subscriptions')
                ->where('role_id', UserRole::OWNER->value)
                ->when($this->query, fn($q) => $q->whereLikes(['name', 'email'], $this->query))
                ->when($this->start_date, fn($q) => $q->whereDate('created_at', '>=', $this->start_date), fn($q) => $q->whereMonth('created_at', now()->month))
                ->when($this->end_date, fn($q) => $q->whereDate('created_at', '<=', $this->end_date))
                ->latest()
                ->paginate($this->limit)
        ]);
    }
}
