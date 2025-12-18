@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
    /* Menggunakan custom style untuk input group agar ikon mata rapi */
    .input-group-password {
        position: relative;
    }
    .input-group-password .toggle-password {
        position: absolute;
        top: 50%;
        right: 15px;
        transform: translateY(-50%);
        cursor: pointer;
        color: #6c757d;
        z-index: 100;
    }
</style>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    
    {{-- PERUBAHAN UTAMA: MENGGUNAKAN GRID COL-MD-6 DAN COL-LG-4 --}}
    {{-- col-md-6: mengambil 6/12 (setengah) lebar di layar medium ke atas (768px+) --}}
    {{-- col-lg-4: mengambil 4/12 (sepertiga) lebar di layar besar ke atas (992px+) --}}
    <div class="col-12 col-sm-8 col-md-6 col-lg-4">
        {{-- Hapus style="width: 400px;" yang kaku --}}
        <div class="card shadow-lg p-4" style="border-radius: 15px;"> 
            <h3 class="text-center mb-4">Login</h3>

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Username (menggunakan name="email" agar sesuai dengan kolom database) --}}
                <div class="mb-3">
                    <label for="email" class="form-label">Username</label>
                    <input id="email" 
                           type="text" 
                           class="form-control @error('email') is-invalid @enderror" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           autofocus>

                    @error('email')
                        <span class="invalid-feedback">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                {{-- Password dengan Toggle Mata --}}
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group-password">
                        <input id="password" 
                               type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               name="password" 
                               required>
                        <span id="togglePassword" class="toggle-password">
                            <i class="fa fa-eye-slash"></i>
                        </span>
                    </div>
                    

                    @error('password')
                        <span class="invalid-feedback d-block">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                {{-- Submit --}}
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary">Login</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function (e) {
        const passwordInput = document.getElementById('password');
        const icon = this.querySelector('i');
        
        // Toggle the type attribute
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        // Toggle the eye icon
        if (type === 'text') {
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        } else {
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
    });
</script>
@endsection