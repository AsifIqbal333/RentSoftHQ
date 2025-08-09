<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'role_id' => UserRole::ADMIN->value,
                'name' => 'Admin',
                'username' => 'root',
                'email' => "admin@rentsofthq.com",
                'password' => Hash::make('password@123'),
                'remember_token' => Str::random(30),
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'role_id' => UserRole::OWNER->value,
                'name' => 'Owner',
                'username' => 'owner',
                'email' => "owner@rentsofthq.com",
                'password' => Hash::make('password@123'),
                'remember_token' => Str::random(30),
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        User::insert($users);
    }
}
