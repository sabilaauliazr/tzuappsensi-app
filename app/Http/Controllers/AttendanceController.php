<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PDF; // PENTING: Pastikan DomPDF (barryvdh/laravel-dompdf) sudah di-install

class AttendanceController extends Controller
{
    /**
     * Menampilkan form untuk membuat data kehadiran baru.
     */
    public function create(Employee $employee)
    {
        // View ini biasanya digunakan untuk menampilkan modal/form
        return view('attendance.create', compact('employee'));
    }

    /**
     * Menyimpan data kehadiran baru.
     */
    public function store(Request $request)
    {
        // 1. Validasi Data
        $validatedData = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            // PERUBAHAN UTAMA: Mengubah validasi tanggal ke format standar Y-m-d (sesuai input type="date" HTML)
            'date' => 'required|date_format:Y-m-d', 
            'time_in' => 'nullable|date_format:H:i',
            'time_out' => 'nullable|date_format:H:i|after:time_in',
            'status' => 'required|string|in:Hadir,Sakit,Izin,Alpha',
            // PERUBAHAN NAMA INPUT: activity, note, photo
            'activity' => 'nullable|string|max:255',
            'note' => 'nullable|string|max:500',
        
        ]);

        // 2. Format Tanggal
        // Karena input type="date" mengirim Y-m-d, tidak perlu lagi konversi Carbon yang kompleks
        // $validatedData['date'] sudah siap untuk disimpan di DB
        
      
        // 4. Proses Penyimpanan Data
        $attendance = Attendance::create($validatedData);

        // 5. Redirect dengan Pesan Sukses
        return redirect()->route('employee.attendance', ['employee' => $attendance->employee_id])
                         ->with('success', 'Data kehadiran berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail kehadiran karyawan dengan filter bulan dan tahun (dipanggil oleh route employee.attendance).
     */
    public function show(Request $request, Employee $employee)
    {
        // Mengambil bulan dan tahun dari request, default ke bulan/tahun saat ini
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        // Filter data kehadiran
        $attendances = Attendance::where('employee_id', $employee->id)
                                 ->whereYear('date', $year)
                                 ->whereMonth('date', $month)
                                 ->orderBy('date', 'desc')
                                 ->get();

        return view('attendance.show', compact('employee', 'attendances', 'month', 'year'));
    }
    
    /**
     * Menampilkan detail satu item Attendance.
     */
    public function showItem(Attendance $attendance)
    {
        // ... Logika untuk menampilkan detail item attendance
    }

    // ==========================================================
    // METHOD UNTUK EXPORT PDF
    // ==========================================================
    /**
     * Menghasilkan laporan absensi bulanan dalam format PDF.
     */
    public function exportPdf(Request $request, Employee $employee)
    {
        $month = $request->input('month');
        $year = $request->input('year');

        // Validasi input
        if (!$month || !$year) {
            // Mengambil bulan dan tahun dari request jika tidak ada (meski seharusnya ada dari form POST)
            $month = $request->input('month', now()->month);
            $year = $request->input('year', now()->year);
        }

        // Ambil data kehadiran yang difilter
        $attendances = Attendance::where('employee_id', $employee->id)
                                 ->whereYear('date', $year)
                                 ->whereMonth('date', $month)
                                 ->orderBy('date', 'asc')
                                 ->get();
        
        // Konfigurasi Bulan dan Tahun untuk Judul
        // Gunakan Carbon untuk mendapatkan nama bulan dalam bahasa yang benar (tergantung konfigurasi Laravel)
        $dateTitle = Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y');
        
        $data = [
            'employee' => $employee,
            'attendances' => $attendances,
            'dateTitle' => $dateTitle,
            'month' => $month,
            'year' => $year,
        ];

        // Load view PDF dari resources/views/pdf/attendance_report.blade.php
        $pdf = PDF::loadView('pdf.attendance_report', $data);

        // Atur ukuran kertas dan orientasi
        $pdf->setPaper('a4', 'portrait');

        // Nama file yang akan diunduh
        $fileName = 'Absensi_' . str_replace(' ', '_', strtoupper($employee->name)) . '_' . $month . '_' . $year . '.pdf';

        // Mengunduh file PDF
        return $pdf->download($fileName);
    }
}
