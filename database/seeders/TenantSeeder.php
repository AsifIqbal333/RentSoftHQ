<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\OwnerUser;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::factory(10)->create(['role_id' => UserRole::TENANT->value]);

        foreach ($users as $user) {
            OwnerUser::create(['owner_id' => 2, 'user_id' => $user->id]);
            $tenant = Tenant::factory()->create(['owner_id' => 2, 'user_id' => $user->id]);
            $tenant->images()->create(['url' => 'assets/avatar.jpg']);
            $tenant->images()->create(['url' => 'assets/driving_licence.png']);
        }
    }
}
