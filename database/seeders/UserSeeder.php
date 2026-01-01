<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Ahda Firly Barori',
            'email' => 'ahda@minidrive.com',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'RA. Shofia Tasmin Maulida',
            'email' => 'shofia@minidrive.com',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Demo User',
            'email' => 'demo@minidrive.com',
            'password' => Hash::make('demo123'),
        ]);
    }
}
