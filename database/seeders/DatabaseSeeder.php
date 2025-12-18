<?php

namespace Database\Seeders;

// Panggil semua Seeder yang dibutuhkan
use Illuminate\Database\Seeder;
use Database\Seeders\EmployeeSeeder; // Kita masih butuh EmployeeSeeder
use Database\Seeders\UserAndEmployeeSeeder; // Menggunakan nama seeder yang benar

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil seeder untuk mengisi data penting (User/Admin dan Karyawan)
        $this->call([
            // Ganti UserSeeder menjadi UserAndEmployeeSeeder
            UserAndEmployeeSeeder::class, 
            
            // EmployeeSeeder tidak dibutuhkan lagi jika UserAndEmployeeSeeder sudah membuat data karyawan
            // Hapus EmployeeSeeder::class, jika UserAndEmployeeSeeder sudah memasukkan 5 data karyawan
            // Jika UserAndEmployeeSeeder HANYA membuat Admin, biarkan EmployeeSeeder::class tetap ada.
            EmployeeSeeder::class,
        ]);
    }
}
