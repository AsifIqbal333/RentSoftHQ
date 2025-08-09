<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create([
            'name' => 'Admin',
            'description' => "Full access to the system — can see all data across all owners and properties."
        ]);

        Role::create([
            'name' => 'Owner',
            'description' => "Owns one or more properties. Can create managers, users, and tenants."
        ]);

        Role::create([
            'name' => 'Manager',
            'description' => "Manages specific properties on behalf of the owner. Can handle leases, tenants, maintenance, etc."
        ]);

        Role::create([
            'name' => 'User',
            'description' => "General user working under the owner or manager with limited access, like viewing or editing property details."
        ]);

        Role::create([
            'name' => 'Tenant',
            'description' => "Lives in or rents a property. Limited access — typically only to their own lease and payment info."
        ]);
    }
}
