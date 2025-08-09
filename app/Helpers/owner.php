<?php

use App\Enums\FineStatus;
use App\Enums\InvoiceStatus;
use App\Enums\UserRole;
use App\Models\Invoice;
use App\Models\Lease;
use App\Models\OwnerUser;
use App\Models\Setting;
use App\Models\Tenant;
use App\Models\User;
use App\Scopes\OwnerScope;

if (!function_exists('owners')) {
    function owners()
    {
        return User::where('role_id', UserRole::OWNER->value)
            ->select(['id', 'name', 'email'])
            ->get();
    }
}

if (!function_exists('route_name')) {
    function route_name($role_id = null)
    {
        if ($role_id === null) {
            $role_id = auth()->user()->role_id;
        }
        return match ($role_id) {
            UserRole::ADMIN->value => 'admin',
            UserRole::OWNER->value => 'owner',
            UserRole::MANAGER->value => 'manager',
            UserRole::USER->value => 'user',
            UserRole::TENANT->value => 'tenant',
        };

    }
}

if (!function_exists('owner_id')) {
    function owner_id()
    {
        if (!auth()->user()) {
            return 2;
        }

        $role_id = auth()->user()->role_id;

        return match ($role_id) {
            UserRole::OWNER->value => auth()->id(),
            UserRole::MANAGER->value => owner_user_id(),
            UserRole::USER->value => owner_user_id(),
            UserRole::TENANT->value => owner_user_id(),
        };

    }
}

if (!function_exists('owner_user_id')) {
    function owner_user_id()
    {
        $ownerUser = OwnerUser::where('user_id', auth()->id())->first();

        return $ownerUser?->owner_id;
    }
}

if (!function_exists('unique_username')) {
    function unique_username(string $name)
    {
        // Clean the name to create a basic username
        $username = strtolower(trim($name));
        $username = preg_replace('/\s+/', '_', $username); // Replace spaces with underscores
        $username = preg_replace('/[^a-z0-9_]/', '', $username); // Remove special chars
        $username = preg_replace('/_+/', '_', $username); // Replace multiple underscores with single

        // If empty after cleaning, use a fallback
        if (empty($username)) {
            $username = 'user';
        }

        // Check if the username exists
        $originalUsername = $username;
        $counter = 1;

        while (DB::table("users")->where("username", $username)->exists()) {
            $username = $originalUsername . $counter;
            $counter++;
        }

        return $username;
    }
}

if (!function_exists('tenant_id')) {
    function tenant_id()
    {
        $tenant = Tenant::select(['id'])->where('user_id', auth()->id())->first();

        return $tenant?->id;
    }
}

if (!function_exists('tenant_lease_ids')) {
    function tenant_lease_ids()
    {
        return Lease::withoutGlobalScope(OwnerScope::class)->where('tenant_id', tenant_id())->pluck('id');
    }
}

if (!function_exists('tenant_invoice_ids')) {
    function tenant_invoice_ids($leasesIds = null)
    {
        if (is_null($leasesIds)) {
            $leasesIds = tenant_lease_ids();
        }

        return Invoice::withoutGlobalScope(OwnerScope::class)->whereIn('lease_id', $leasesIds)->pluck('id');
    }
}
