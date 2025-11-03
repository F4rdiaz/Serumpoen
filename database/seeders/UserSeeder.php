<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $admin = User::create([
            'name' => 'Admin Serumpoen',
            'email' => 'admin@serumpoen.com',
            'password' => Hash::make('password123'),
        ]);
        $admin->assignRole('admin');

        $owner = User::create([
            'name' => 'Owner Serumpoen',
            'email' => 'owner@serumpoen.com',
            'password' => Hash::make('password123'),
        ]);
        $owner->assignRole('owner');

        $kasir = User::create([
            'name' => 'Kasir 1',
            'email' => 'kasir@serumpoen.com',
            'password' => Hash::make('password123'),
        ]);
        $kasir->assignRole('kasir');
    }
}