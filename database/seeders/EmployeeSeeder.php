<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data lama (jika ada, meskipun sudah di-truncate)
        // Kita tidak perlu menghapus attendances di sini, karena migration:refresh akan menghapus semua tabel.

        // Data 5 Karyawan Baru
        $employees = [
            // DITAMBAHKAN user_id => null SECARA EKSPLISIT
            ['name' => 'RIZKI MUHAMMAD RAMDAN', 'position' => 'Staff', 'user_id' => null],
            ['name' => 'RIAN SUPRIATNA', 'position' => 'Staff', 'user_id' => null],
            ['name' => 'ABDUL ROSYID HAMDANI', 'position' => 'Staff', 'user_id' => null],
            ['name' => 'ERRIK', 'position' => 'Staff', 'user_id' => null],
            ['name' => 'ANDRY', 'position' => 'Staff', 'user_id' => null],
        ];

        foreach ($employees as $employeeData) {
            // Gunakan findOrCreate untuk mencegah duplikasi jika dijalankan beberapa kali
            Employee::updateOrCreate(
                ['name' => $employeeData['name']],
                $employeeData
            );
        }

        // Contoh cara insert jika tidak ingin menggunakan Model
        // DB::table('employees')->insert($employees);
    }
}
