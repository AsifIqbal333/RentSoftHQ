<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class OwnerScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        $isLoggedIn = request()->user() ? true : false;

        // $builder->when(request()->user() ? !request()->user()->isAdmin() : false, fn($q) => $q->where('owner_id', owner_id()));
        $builder
            ->when($isLoggedIn && request()->user()->isOwner(), fn($q) => $q->where('owner_id', auth()->id()))
            ->when($isLoggedIn && request()->user()->isManager(), fn($q) => $q->where('owner_id', owner_user_id()));
    }
}
