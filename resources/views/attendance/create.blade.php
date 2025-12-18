@extends('layouts.app')

{{-- Pastikan layout Anda memiliki @yield('content') dan Bootstrap/Tailwind CSS sudah dimuat --}}

@section('content')

<div class="container py-5">
<div class="row justify-content-center">
<div class="col-md-8 col-lg-6">
<div class="card shadow-lg rounded-4 border-0">

        {{-- Judul dan Nama Karyawan --}}
        <div class="card-header bg-gradient-primary text-white rounded-top-4">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-calendar-alt me-2"></i> Tambah Kehadiran Harian
            </h5>
            {{-- Asumsi $employee sudah dikirim dari controller --}}
            <p class="mb-0 small opacity-75">Untuk Karyawan: {{ strtoupper($employee->name ?? 'NAMA KARYAWAN') }}</p>
        </div>
        
        <div class="card-body p-4">
            
            {{-- Menampilkan pesan error validasi jika ada --}}
            @if ($errors->any())
                <div class="alert alert-danger pb-0 rounded-3 mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Kehadiran --}}
            {{-- PENTING: enctype="multipart/form-data" diperlukan karena ada input file --}}
            <form action="{{ route('attendance.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                {{-- Hidden Input untuk ID Karyawan --}}
                <input type="hidden" name="employee_id" value="{{ $employee->id ?? '' }}"> 
                
                <div class="mb-3">
                    <label for="date" class="form-label fw-semibold">Tanggal *</label>
                    {{-- PERUBAHAN NAMA INPUT: dari 'tanggal' menjadi 'date' (sesuai Controller) --}}
                    <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date', now()->toDateString()) }}" required>
                </div>

                <div class="mb-3">
                    <label for="hari" class="form-label fw-semibold">Hari *</label>
                    {{-- PENTING: Field 'hari' tidak ada di tabel 'attendances' (diasumsikan) dan tidak divalidasi/disimpan di Controller --}}
                    <input type="text" class="form-control @error('hari') is-invalid @enderror" id="hari" name="hari" placeholder="Contoh: Senin" value="{{ old('hari') }}" required>
                     <div class="form-text text-danger">Peringatan: Field 'hari' tidak ada di Controller, hapus jika tidak diperlukan di database.</div>
                </div>
                
                {{-- Contoh: Jika ingin menambahkan Jam Masuk dan Jam Pulang --}}
                {{-- 
                <div class="mb-3">
                    <label for="time_in" class="form-label fw-semibold">Jam Masuk</label>
                    <input type="time" class="form-control @error('time_in') is-invalid @enderror" id="time_in" name="time_in" value="{{ old('time_in') }}">
                </div>
                <div class="mb-3">
                    <label for="time_out" class="form-label fw-semibold">Jam Pulang</label>
                    <input type="time" class="form-control @error('time_out') is-invalid @enderror" id="time_out" name="time_out" value="{{ old('time_out') }}">
                </div>
                --}}
                
                <div class="mb-3">
                    <label for="activity" class="form-label fw-semibold">Kegiatan *</label>
                    {{-- PERUBAHAN NAMA INPUT: dari 'kegiatan' menjadi 'activity' (sesuai Controller) --}}
                    <textarea class="form-control @error('activity') is-invalid @enderror" id="activity" name="activity" rows="3" placeholder="Deskripsi pekerjaan/aktivitas hari ini" required>{{ old('activity') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="note" class="form-label fw-semibold">Catatan (Opsional)</label>
                    {{-- PERUBAHAN NAMA INPUT: dari 'catatan' menjadi 'note' (sesuai Controller) --}}
                    <input type="text" class="form-control @error('note') is-invalid @enderror" id="note" name="note" placeholder="Catatan tambahan atau pengeluaran" value="{{ old('note') }}">
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label fw-semibold">Status *</label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="" disabled selected>Pilih Status Kehadiran</option>
                        <option value="Hadir" {{ old('status') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="Izin" {{ old('status') == 'Izin' ? 'selected' : '' }}>Izin</option>
                        {{-- PENTING: Nilai disesuaikan dengan Controller, yaitu 'Alpa' --}}
                        <option value="Alpa" {{ old('status') == 'Alpa' ? 'selected' : '' }}>Alpa</option> 
                        <option value="Sakit" {{ old('status') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                    </select>
                </div>
                
                <div class="d-flex justify-content-end gap-2 pt-3">
                    <a href="{{ route('employee.attendance', $employee->id ?? 0) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary btn-gradient">
                        <i class="fas fa-save me-1"></i> Simpan Kehadiran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

</div>

</div>

<style>
/* Custom CSS untuk tampilan lebih menarik (asumsi Anda menggunakan Bootstrap) */
.bg-gradient-primary {
background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
}
.btn-gradient {
background: #4e73df;
border-color: #4e73df;
color: white;
transition: background 0.3s;
}
.btn-gradient:hover {
background: #224abe;
border-color: #224abe;
}
.card-header {
border-bottom: 0;
}
.rounded-top-4 {
border-top-left-radius: 0.75rem!important;
border-top-right-radius: 0.75rem!important;
}
</style>

@endsection