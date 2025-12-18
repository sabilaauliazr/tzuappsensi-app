<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TZUAppsensi - @yield('title')</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            font-family: "Segoe UI", sans-serif;
            background: linear-gradient(135deg, #f8fafc, #e8f0fe);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar {
            background: linear-gradient(90deg, #0d6efd, #6610f2);
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.3rem;
            color: #fff !important;
            /* Tambahkan style animasi di sini */
            display: flex; /* Untuk mensejajarkan ikon dan teks saat animasi */
            align-items: center; /* mensejajarkan vertikal */
            animation: logoPulse 2s infinite alternate; /* Menerapkan animasi pulse */
        }
        .navbar-brand .bi-people-fill {
            margin-right: 0.25rem; /* Sedikit jarak antara ikon dan teks */
        }

        /* Keyframes untuk animasi pulse */
        @keyframes logoPulse {
            0% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.05); /* Sedikit membesar */
                opacity: 0.9; /* Sedikit memudar */
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }
        /* Akhir penambahan animasi */

        .navbar .nav-link,
        .navbar .dropdown-toggle {
            color: #fff !important;
        }
        .content-wrapper {
            flex: 1;
            padding: 30px 0;
        }
        footer {
            background: #f1f5f9;
            padding: 15px 0;
            text-align: center;
            color: #6c757d;
            margin-top: auto;
            border-top: 1px solid #e5e7eb;
        }
        /* Card Custom */
        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform .3s ease, box-shadow .3s ease;
        }
        .card-custom:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        /* Gradient Button */
        .btn-gradient {
            background: linear-gradient(90deg, #0d6efd, #20c997);
            color: #fff;
            border: none;
            transition: all .3s ease;
        }
        .btn-gradient:hover {
            background: linear-gradient(90deg, #20c997, #0d6efd);
            transform: scale(1.05);
        }
        /* Profile Dropdown */
        .dropdown-menu {
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,.15);
            padding: 10px;
        }
        .dropdown-item:active {
            background-color: #0d6efd !important;
            color: #fff !important;
        }
    </style>
</head>
<body>
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg shadow-sm px-4">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <i class="bi bi-people-fill"></i> TZUAppsensi
            {{-- Menghapus class me-1 karena akan diatur oleh CSS .navbar-brand .bi-people-fill --}}
        </a>

        <div class="ms-auto d-flex align-items-center">
            @auth
                {{-- Dropdown Profil --}}
                <div class="dropdown">
                    <a class="d-flex align-items-center text-decoration-none dropdown-toggle"
                       href="#" role="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ Auth::user()->photo ?? asset('images/avatar.jpg') }}"
                             alt="Profil"
                             class="rounded-circle border"
                             style="width: 35px; height: 35px; object-fit: cover;">
                        <span class="ms-2 fw-semibold text-white">{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                        <li class="text-center p-2">
                            <img src="{{ Auth::user()->photo ?? asset('images/avatar.jpg') }}"
                                 class="rounded-circle mb-2"
                                 style="width: 60px; height: 60px; object-fit: cover;">
                            <p class="mb-0 fw-semibold">{{ Auth::user()->name }}</p>
                            <small class="text-muted">{{ Auth::user()->email }}</small>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login</a>
            @endauth
        </div>
    </nav>

    {{-- Content --}}
    <div class="content-wrapper container">
        @yield('content')
    </div>

    {{-- Footer --}}
    <footer>
        <p class="mb-0">© {{ date('Y') }} TZUAppsensi. All Rights Reserved.</p>
    </footer>

    {{-- JS Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>