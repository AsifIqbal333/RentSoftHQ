<?php

namespace App\Livewire;

use App\Models\Lease;
use App\Models\Property;
use Livewire\Component;

class LeaseOwner extends Component
{
    public $owners, $properties = [], $tenants = [];
    public $initialProperties, $initialTenants;
    public ?Lease $lease = null;

    public $owner_id, $property_id, $tenant_id;
    public $isAdmin = false;

    public function mount($properties, $tenants, $lease = null)
    {
        $this->isAdmin = is_admin();
        $this->owners = owners();
        $this->initialProperties = $properties;
        $this->initialTenants = $tenants;
        $this->owner_id = !$this->isAdmin ? auth()->id() : null;
        $this->lease = $lease;
        if (old('owner_id', $this->lease?->owner_id)) {
            $this->owner_id = old('owner_id', $this->lease?->owner_id);
        }
        if (old('property_id', $this->lease?->property_id)) {
            $this->property_id = old('property_id', $this->lease?->property_id);
        }
        if (old('tenant_id', $this->lease?->tenant_id)) {
            $this->tenant_id = old('tenant_id', $this->lease?->tenant_id);
        }
        if ($this->owner_id) {
            $this->arrangeData();
        }

    }
    public function render()
    {
        return view('livewire.lease-owner');
    }

    public function updatedOwnerId()
    {
        $this->arrangeData();
    }

    private function arrangeData()
    {
        $this->properties = $this->initialProperties->where('owner_id', $this->owner_id);
        $this->tenants = $this->initialTenants->where('owner_id', $this->owner_id);
    }
}
