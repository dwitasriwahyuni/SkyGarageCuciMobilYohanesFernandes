<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@skygarage.com'],
            [
                'name' => 'Admin Sky Garage',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir@skygarage.com'],
            [
                'name' => 'Kasir Sky Garage',
                'password' => Hash::make('kasir12345'),
                'role' => 'staff',
            ]
        );
    }
}
