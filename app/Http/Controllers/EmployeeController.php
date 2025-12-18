<?php

// app/Http/Controllers/EmployeeController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function show($id)
    {
        // nanti bisa fetch dari DB, ini dummy dulu
        $employee = [
            'id' => $id,
            'name' => 'RIZKI MUHAMMAD RAMDAN',
            'position' => 'Staff'
        ];

        // data dummy kehadiran
        $attendances = [
            ['tanggal' => '1/9/2025', 'hari' => 'Senin', 'kegiatan' => 'Ambil tas kantor', 'catatan' => 'Rp 700.000', 'status' => 'Hadir', 'foto' => null],
            ['tanggal' => '2/9/2025', 'hari' => 'Selasa', 'kegiatan' => 'Meeting', 'catatan' => '-', 'status' => 'Izin', 'foto' => null],
        ];

        return view('employees.show', compact('employee', 'attendances'));
    }
}
