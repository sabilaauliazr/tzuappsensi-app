<?php

namespace App\Http\Controllers;

use App\Models\Employee; // PASTIKAN Model Employee di-import!
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Method untuk menampilkan Dashboard utama
    public function index()
    {
        // Ambil SEMUA data karyawan dari tabel employees
        // Pastikan Anda mengimpor Model Employee di bagian atas file ini
        $employees = Employee::all(); 

        // Kirim data karyawan ke view dashboard/index.blade.php
        return view('dashboard.index', compact('employees'));
        
        // Catatan: Jika Anda ingin membatasi karyawan yang dilihat (misalnya hanya yang user_id-nya NULL),
        // Anda bisa menggunakan: Employee::whereNull('user_id')->get();
    }
}
