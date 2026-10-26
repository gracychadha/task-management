<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Department::insert([
            ['name' => 'Graphic Designer', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Developer', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Operations', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Manager', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'AV', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        User::create([
            'name' => 'Tarun Mehta',
            'email' => 'tarun@example.com',
            'password' => 'password',
            'role' => UserRole::Admin->value,
            'email_verified_at' => now(),
            'is_active' => true,
        ]);
    }
}
