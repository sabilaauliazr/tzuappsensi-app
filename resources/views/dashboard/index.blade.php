@extends('layouts.app')

@section('content')

<style>
    /* 1. ANIMASI FADE-IN UNTUK CARD */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* 2. STYLE JUDUL DENGAN GRADIENT TEXT */
    h2.fw-bold {
        background: linear-gradient(45deg, #4e73df, #1cc88a);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-size: 2.25rem; /* Tambah ukuran sedikit */
        letter-spacing: 1px;
    }

    /* 3. SCROLL CONTAINER */
    .scroll-x {
        display: flex;
        overflow-x: auto;
        gap: 1.5rem; /* Jarak antar card diperbesar */
        padding-bottom: 15px; /* Tambah padding bawah untuk scrollbar */
        scroll-behavior: smooth;
    }
    .scroll-x::-webkit-scrollbar {
        height: 8px;
    }
    .scroll-x::-webkit-scrollbar-thumb {
        background: #bbb;
        border-radius: 4px;
    }

    /* 4. CUSTOM CARD DENGAN SHADOW DAN HOVER EFFECT */
    .card-custom {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); /* Bayangan default */
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
        border: 1px solid #f0f0f0; /* Garis tipis */
    }

    .card-custom:hover {
        transform: translateY(-5px); /* Geser sedikit ke atas */
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15); /* Bayangan dipertebal */
    }

    .card-img-top {
        filter: grayscale(10%); /* Sedikit efek agar foto lebih seragam */
        transition: filter 0.3s ease;
    }

    .card-custom:hover .card-img-top {
        filter: grayscale(0%); /* Warna kembali saat dihover */
    }

    /* 5. BUTTON GRADIENT HOVER */
    .btn-gradient {
        background-image: linear-gradient(to right, #4e73df 0%, #1cc88a 100%);
        color: white;
        font-weight: bold;
        border: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
        background-size: 200% auto; /* Untuk animasi gradient */
    }

    .btn-gradient:hover {
        background-position: right center; /* Geser gradient */
        box-shadow: 0 4px 10px rgba(78, 115, 223, 0.4);
        transform: translateY(-2px);
        color: white;
    }

    /* 6. STYLE ANIMASI STAGGERED */
    /* Tambahkan kelas ini ke div.col-md-4 */
    .employee-card {
        animation: fadeIn 0.6s ease-out forwards;
        opacity: 0;
    }
    /* Anda akan mengatur delay perulangan di Blade */
</style>

<div class="container py-4">

    {{-- Judul --}}
    <div class="mb-5 text-center">
        <h2 class="fw-bold">👩‍💼 Dashboard</h2>
        <p class="text-secondary lead">Lihat detail dan tambahkan presensi karyawan melalui tombol Selengkapnya.</p>
    </div>

    {{-- Grid Card --}}
    <div class="row g-4 scroll-x flex-nowrap">
        @php
            $employees = [
                ['id' => 1, 'name' => 'RIZKI MUHAMMAD RAMDAN', 'position' => 'Staff'],
                ['id' => 2, 'name' => 'RIAN SUPRIATNA', 'position' => 'Staff'],
                ['id' => 3, 'name' => 'ABDUL ROSYID HAMDANI', 'position' => 'Staff'],
                ['id' => 4, 'name' => 'ERRIK', 'position' => 'Staff'],
                ['id' => 5, 'name' => 'ANDRY', 'position' => 'Staff'],
            ];
        @endphp

        @foreach ($employees as $index => $employee)
            {{-- Tambahkan kelas employee-card dan style animasi delay --}}
            <div class="col-md-4 col-lg-3 flex-shrink-0 employee-card" style="min-width: 250px; animation-delay: {{ $index * 0.1 }}s;">
                <div class="card card-custom h-100 rounded-3">
                    <img src="{{ asset('images/avatar.jpg') }}" class="card-img-top" alt="Avatar {{ $employee['name'] }}" style="height: 180px; object-fit: cover;">
                    <div class="card-body text-center">
                        <h5 class="card-title mb-1 fw-bold">{{ strtoupper($employee['name']) }}</h5>
                        <p class="text-primary small">{{ $employee['position'] }}</p>
                    </div>
                    <div class="card-footer text-center bg-transparent border-0 pt-0 pb-3">
                        <a href="{{ route('employee.attendance', ['employee' => $employee['id']]) }}"
                            class="btn btn-sm btn-gradient rounded-pill px-4 py-2">
                            Selengkapnya &rarr;
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    
    {{-- MODAL LAMA DIHAPUS DARI SINI --}}

</div>
@endsection

@push('scripts')
{{-- TIDAK ADA LAGI JAVASCRIPT UNTUK MODAL DI SINI --}}
@endpush
