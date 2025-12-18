<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Employee;

class UserAndEmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data yang ada (opsional, tapi disarankan agar data lama tidak menumpuk)
        // User::truncate();
        // Employee::truncate();

        // 1. Buat user Admin dengan kredensial baru
        $admin = User::create([
            'name' => 'Admin TZU',
            'email' => 'ibu@tzu', // <--- EMAIL BARU
            'password' => Hash::make('tzuapps2025#'), // <--- PASSWORD BARU
            'role' => 'admin',
        ]);
    }
}
