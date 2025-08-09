<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Paginator extends Component
{
    use WithPagination, WithoutUrlPagination;

    public string $query = "";
    public string $limit = "20";
    public string $start_date = "";
    public string $end_date = "";
    public bool $isAdmin = false;
    public bool $isOwner = false;
    public bool $isTenant = false;

    public function mount()
    {
        $this->isAdmin = request()->user()->isAdmin();
        $this->isOwner = request()->user()->isOwner();
        $this->isTenant = request()->user()->isTenant();
    }

    public function updatingStartDate()
    {
        $this->resetPage();
    }
    public function updatingEndDate()
    {
        $this->resetPage();
    }

    public function updatingLimit()
    {
        $this->resetPage();
    }

    public function updatingQuery()
    {
        $this->resetPage();
    }
}
