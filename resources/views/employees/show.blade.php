@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-4 text-center">
        {{-- Teks Halaman Depan di Screenshot: Detail Kehadiran --}}
        <h2 class="fw-bold">Detail Kehadiran @ {{ $employee->name }}</h2>
        <p class="text-muted">{{ $employee->position }}</p>
        
        {{-- Tombol Kembali Ke Dashboard (Jika ada rute 'dashboard') --}}
        <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm mb-3">
            ← Kembali ke Dashboard
        </a>
    </div>

    {{-- Kartu untuk Tambah Kehadiran (Menyesuaikan tata letak screenshot awal) --}}
    <div class="card p-3 mb-4 shadow-sm">
        <h5 class="card-title">Detail Kehadiran</h5>
        <p class="mb-2"><strong>{{ $employee->name }}</strong></p>
        <p class="text-muted">{{ $employee->position }}</p>
        <button class="btn btn-success rounded-pill" data-bs-toggle="modal" data-bs-target="#attendanceModal">
            + Tambah Kehadiran
        </button>
    </div>

    {{-- Filter bulan & tahun --}}
    <div class="card p-3 mb-4 shadow-sm">
        <h5 class="card-title">Filter Riwayat Presensi</h5>
        <form method="GET">
            <div class="row g-3">
                <div class="col-md-3">
                    <label>Bulan</label>
                    <select class="form-select" name="month">
                        {{-- Menggunakan Carbon untuk menampilkan nama bulan yang diterjemahkan --}}
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ request('month', now()->month) == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create(null, $m, 1)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Tahun</label>
                    <select class="form-select" name="year">
                        @for($year = 2023; $year <= 2030; $year++)
                            <option value="{{ $year }}" {{ request('year', now()->year) == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Terapkan Filter</button>
                </div>
            </div>
        </form>
    </div>

    {{-- Pesan Sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Tabel Riwayat Presensi --}}
    <div class="card p-4 shadow-sm">
        <h5 class="card-title">Riwayat Presensi</h5>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        
                        {{-- KOLOM JAM SUDAH ADA DI SINI --}}
                        <th>Masuk</th> 
                        <th>Pulang</th>
                        
                        <th>Status</th>
                        <th>Kegiatan / Catatan</th>
                        <th>Foto</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($attendances as $index => $a)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            {{-- Memformat tanggal agar tampil seperti di screenshot --}}
                            <td>{{ \Carbon\Carbon::parse($a->date)->translatedFormat('d M Y (l)') }}</td>
                            
                            {{-- PEMANGGILAN DATA JAM MENGGUNAKAN $a->time_in --}}
                            <td>{{ $a->time_in ?? '-' }}</td> 
                            <td>{{ $a->time_out ?? '-' }}</td>

                            <td>
                                {{-- Menyesuaikan tampilan status (opsional) --}}
                                @php
                                    $badgeClass = match ($a->status) {
                                        'Hadir' => 'success',
                                        'Sakit' => 'info',
                                        'Izin' => 'warning',
                                        default => 'danger',
                                    };
                                @endphp
                                <span class="badge bg-{{ $badgeClass }}">{{ $a->status }}</span>
                            </td>
                            <td>
                                <strong>Kegiatan:</strong> {{ $a->activity ?? '-' }}<br>
                                <strong>Catatan:</strong> {{ $a->note ?? '-' }}
                            </td>
                            <td>
                                @if($a->photo)
                                    <img src="{{ asset('storage/' . $a->photo) }}" width="50" alt="Foto Kehadiran">
                                @else
                                    Tidak Ada
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Tambah Kehadiran (Form) --}}
<div class="modal fade" id="attendanceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-3">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Kehadiran untuk {{ $employee->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <form action="{{ route('attendance.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="employee_id" value="{{ $employee->id }}"> 
                
                <div class="modal-body">
                    <div class="row g-3">
                        
                        <div class="col-md-6">
                            <label class="form-label">Tanggal</label>
                            <input type="date" class="form-control" name="date" required value="{{ old('date') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status Kehadiran</label>
                            <select class="form-select" name="status" required>
                                <option value="Hadir" {{ old('status') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                                <option value="Izin" {{ old('status') == 'Izin' ? 'selected' : '' }}>Izin</option>
                                <option value="Alpha" {{ old('status') == 'Alpha' ? 'selected' : '' }}>Alpha</option>
                                <option value="Sakit" {{ old('status') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                            </select>
                        </div>

                        {{-- FIELD JAM DENGAN NAMA 'time_in' dan 'time_out' --}}
                        <div class="col-md-6">
                            <label class="form-label">Jam Masuk (Wajib Diisi)</label>
                            <input type="time" class="form-control" name="time_in" required value="{{ old('time_in') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jam Pulang (Boleh Kosong)</label>
                            <input type="time" class="form-control" name="time_out" value="{{ old('time_out') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Kegiatan</label>
                            <input type="text" class="form-control" name="activity" value="{{ old('activity') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Catatan</label>
                            <textarea class="form-control" name="note">{{ old('note') }}</textarea>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Foto (Wajib Jika Hadir)</label>
                            <input type="file" class="form-control" name="photo" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill">Simpan Kehadiran</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Script JS opsional
</script>
@endpush