@extends('layouts.app')

@section('content')

<!-- Memuat Font Awesome untuk ikon PDF -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<style>
/* Styling untuk membuat tabel terlihat bagus */
.table-container {
    max-height: 500px;
    overflow-y: auto;
    overflow-x: auto;
    margin-top: 1.5rem;
}
table thead th {
    position: sticky;
    top: 0;
    background: #f8f9fa; /* Warna header */
    z-index: 10;
    text-align: center;
}
.card-custom {
    border: none;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    border-radius: 12px;
}
.btn-gradient {
    background: linear-gradient(45deg, #4e73df, #20c997);
    color: white;
    border: none;
}
.btn-gradient:hover {
    background: linear-gradient(45deg, #1cc88a, #4e73df);
    color: white;
}
/* Style untuk filter form agar tidak terlalu memakan tempat */
.filter-form-group {
    flex-grow: 1;
    min-width: 150px; /* Lebar minimum agar dropdown tidak terlalu sempit */
}
/* Style tambahan untuk tombol rekap agar selaras dengan tombol tambah */
.btn-outline-primary-custom {
    color: #4e73df;
    border-color: #4e73df;
}
.btn-outline-primary-custom:hover {
    background-color: #4e73df;
    color: white;
}
</style>

<div class="container py-4">
    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary mb-3">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>

    {{-- Judul dan Info Karyawan --}}
    <div class="card card-custom p-4 mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="mb-1">Detail Kehadiran</h3>
                <h4 class="text-primary mb-0">
                    {{ strtoupper($employee->name ?? 'Karyawan Tidak Ditemukan') }}
                </h4>
                <p class="text-muted mb-0">{{ $employee->position ?? 'Posisi Tidak Diketahui' }}</p>
            </div>
            
            {{-- TOMBOL REKAP ABSEN & TAMBAH KEHADIRAN --}}
            <div class="col-md-6 text-end d-flex justify-content-end align-items-center gap-2">
                
                {{-- Tombol Rekap Absen Bulanan (Memanggil Modal) --}}
                <button type="button" 
                        class="btn btn-lg btn-outline-primary-custom" 
                        data-bs-toggle="modal" 
                        data-bs-target="#rekapAbsenModal">
                    <i class="fas fa-file-pdf"></i> Rekap Absen
                </button>
                
                {{-- Tombol Tambah Kehadiran --}}
                <button type="button" 
                        class="btn btn-lg btn-gradient" 
                        data-bs-toggle="modal" 
                        data-bs-target="#addAttendanceModal">
                    + Tambah Kehadiran
                </button>
            </div>
        </div>
    </div>

    <!-- START: Form Filter Bulan dan Tahun -->
    <div class="card card-custom p-4 mb-4">
        <h5 class="mb-3">Filter Riwayat Presensi</h5>
        <form method="GET" action="{{ route('employee.attendance', $employee->id) }}" class="d-flex flex-wrap gap-3 align-items-end">
            @php
                // Ambil nilai filter saat ini dari Controller
                $currentMonth = request('month', now()->month);
                $currentYear = request('year', now()->year);
            @endphp

            <!-- Dropdown Bulan -->
            <div class="form-group filter-form-group">
                <label for="month">Bulan :</label>
                <select name="month" id="month" class="form-control">
                    @foreach(range(1, 12) as $month)
                        <option value="{{ $month }}" {{ $currentMonth == $month ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::createFromDate(null, $month, 1)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Dropdown Tahun -->
            <div class="form-group filter-form-group">
                <label for="year">Tahun :</label>
                <select name="year" id="year" class="form-control">
                    @php
                        $startYear = now()->year - 5;
                        $endYear = now()->year + 1;
                    @endphp
                    @foreach(range($endYear, $startYear) as $year)
                        <option value="{{ $year }}" {{ $currentYear == $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter"></i> Terapkan Filter
                </button>
            </div>
        </form>
    </div>
    <!-- END: Form Filter Bulan dan Tahun -->


    {{-- Tabel Kehadiran --}}
    <div class="card card-custom p-4">
        <h5 class="card-title mb-3">Riwayat Presensi</h5>
        {{-- Pesan Sukses/Error --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        <div class="table-container">
            <table class="table table-striped table-bordered align-middle">
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 15%;">Tanggal</th>
                        <th style="width: 10%;">Masuk</th>
                        <th style="width: 10%;">Pulang</th>
                        <th style="width: 10%;">Status</th>
                        <th style="width: 30%;">Kegiatan / Catatan</th>
                      
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attendances as $index => $attendance)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        
                        {{-- TANGGAL --}}
                        <td>{{ \Carbon\Carbon::parse($attendance->date)->translatedFormat('d M Y (l)') }}</td>
                        
                        {{-- MASUK (time_in) --}}
                        <td class="text-center">
                            @if ($attendance->time_in)
                                <span class="badge bg-success p-2">
                                    {{ \Carbon\Carbon::parse($attendance->time_in)->format('H:i') }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        
                        {{-- PULANG (time_out) --}}
                        <td class="text-center">
                            @if ($attendance->time_out)
                                <span class="badge bg-danger p-2">
                                    {{ \Carbon\Carbon::parse($attendance->time_out)->format('H:i') }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        
                        {{-- STATUS --}}
                        <td class="text-center">
                            <span class="badge 
                                @if($attendance->status == 'Hadir') bg-success 
                                @elseif($attendance->status == 'Izin') bg-warning 
                                @elseif($attendance->status == 'Sakit') bg-info
                                @else bg-danger 
                                @endif">
                                {{ $attendance->status }}
                            </span>
                        </td>
                        
                        {{-- KEGIATAN / CATATAN (activity dan note) --}}
                        <td>
                            <strong class="d-block">Kegiatan:</strong> {{ $attendance->activity ?? '-' }}
                            <strong class="d-block mt-1">Catatan:</strong> {{ $attendance->note ?? '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data kehadiran untuk bulan dan tahun yang dipilih.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ============================================= --}}
{{-- START MODAL SECTION (Modal Tambah & Modal Rekap) --}}
{{-- ============================================= --}}

{{-- MODAL FORM TAMBAH KEHADIRAN --}}
<div class="modal fade" id="addAttendanceModal" tabindex="-1" aria-labelledby="addAttendanceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addAttendanceModalLabel">Tambah Kehadiran untuk {{ $employee->name ?? 'Karyawan' }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('attendance.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    {{-- ID Karyawan tersembunyi untuk proses penyimpanan --}}
                    <input type="hidden" name="employee_id" value="{{ $employee->id ?? 0 }}">

                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="time_in" class="form-label">Jam Masuk (Wajib Diisi)</label>
                        <input type="time" class="form-control" id="time_in" name="time_in" value="{{ old('time_in', now()->format('H:i')) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="time_out" class="form-label">Jam Pulang (Boleh Kosong)</label>
                        <input type="time" class="form-control" id="time_out" name="time_out" value="{{ old('time_out') }}">
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status Kehadiran</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="">Pilih Status</option>
                            <option value="Hadir" {{ old('status') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="Izin" {{ old('status') == 'Izin' ? 'selected' : '' }}>Izin</option>
                            <option value="Sakit" {{ old('status') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                            <option value="Alpha" {{ old('status') == 'Alpha' ? 'selected' : '' }}>Alpha</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="kegiatan" class="form-label">Kegiatan</label>
                        <input type="text" class="form-control" id="kegiatan" name="activity" value="{{ old('activity') }}">
                    </div>

                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan</label>
                        <textarea class="form-control" id="catatan" name="note" rows="3">{{ old('note') }}</textarea>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gradient">Simpan Kehadiran</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL REKAP ABSEN BULANAN (BARU) --}}
<div class="modal fade" id="rekapAbsenModal" tabindex="-1" aria-labelledby="rekapAbsenModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rekapAbsenModalLabel">Rekap Absensi Bulanan (PDF)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{-- Menggunakan route yang sudah kita definisikan: attendance.export.pdf --}}
            <form action="{{ route('attendance.export.pdf', $employee->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Pilih Bulan dan Tahun untuk merekap absensi {{ $employee->name }}.</p>
                    
                    <div class="mb-3">
                        <label for="month_rekap" class="form-label">Bulan</label>
                        <select name="month" id="month_rekap" class="form-select" required>
                            @php
                                $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                $currentMonth = date('n');
                            @endphp
                            @foreach ($months as $index => $monthName)
                                <option value="{{ $index + 1 }}" {{ ($index + 1) == $currentMonth ? 'selected' : '' }}>
                                    {{ $monthName }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="year_rekap" class="form-label">Tahun</label>
                        <select name="year" id="year_rekap" class="form-select" required>
                            @php
                                $currentYear = date('Y');
                            @endphp
                            @for ($y = $currentYear; $y >= 2020; $y--)
                                <option value="{{ $y }}" {{ $y == $currentYear ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="alert alert-info small mt-4">
                        <i class="fas fa-info-circle"></i> Laporan akan diunduh dalam format PDF per tanggal 1-31.
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning"><i class="fas fa-file-pdf"></i> Export PDF</button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- =========================================== --}}
{{-- END MODAL SECTION --}}
{{-- =========================================== --}}

@endsection

@push('scripts')

<script>
// Script jika ada validasi error, modal akan terbuka kembali
@if ($errors->any())
// Asumsi Bootstrap 5
var modalElement = document.getElementById('addAttendanceModal');
if (modalElement) {
    var modal = new bootstrap.Modal(modalElement);
    modal.show();
} else {
    console.error("Modal element with ID 'addAttendanceModal' not found.");
}
@endif
</script>

@endpush
