<?php

namespace App\Livewire;

use App\Models\Tenant;
use App\Traits\FileUpload;

class Tenants extends Paginator
{
    use FileUpload;

    public function render()
    {
        return view(
            'livewire.tenants',
            [
                'tenants' => Tenant::query()
                    ->with(['user', 'images'])
                    ->when($this->isAdmin, fn($q) => $q->with('owner:id,name,email'))
                    ->when($this->isAdmin, fn($q) => $q->with('owner:id,name,email'))
                    ->when($this->query, fn($q) => $q->whereLikes(['first_name', 'last_name', 'user.email', 'phone_number', 'address', 'owner.name', 'owner.email'], $this->query))
                    ->latest()
                    ->paginate($this->limit)
            ]
        );
    }

    public function deleteTenant($id)
    {
        $tenant = Tenant::find($id);
        if ($tenant) {
            $this->deleteFile($tenant->image);
            $this->deleteFile($tenant->driving_licence);
            $tenant->delete();
        }
    }
}
