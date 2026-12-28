<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@nusareligi.id'],
            [
                'name' => 'Admin NusaReligi',
                'phone' => '089681198159',
                'password' => Hash::make('Admin123'),
                'role' => 'admin',
            ]
        );

        // Akun Customer (contoh untuk testing)
        User::updateOrCreate(
            ['email' => 'customer@nusareligi.id'],
            [
                'name' => 'Customer NusaReligi',
                'phone' => '081234567891',
                'password' => Hash::make('Customer123'),
                'role' => 'customer',
            ]
        );
    }
}