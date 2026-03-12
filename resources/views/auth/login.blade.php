@extends('layouts.app')

@section('content')
<style>
    /* Animasi Masuk (Fade In Up) */
    .animate-fade-in-up {
        animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Efek Interaktif Input Form */
    .form-control {
        border-radius: 10px;
        transition: all 0.3s ease;
        border: 1px solid #dee2e6;
    }

    .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        border-color: #86b7fe;
        transform: translateY(-2px); /* Input sedikit terangkat saat diklik */
    }

    /* Efek Tombol Login */
    .btn-login {
        border-radius: 10px;
        transition: all 0.3s ease;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .btn-login:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(13, 110, 253, 0.2);
    }

    /* Desain Ikon Profil Atas */
    .login-icon-wrapper {
        width: 80px;
        height: 80px;
        margin: 0 auto;
        background: linear-gradient(135deg, #e0ebff 0%, #f4f7fa 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
</style>

<div class="row justify-content-center align-items-center" style="min-height: 75vh;">
    <div class="col-11 col-sm-8 col-md-6 col-lg-4">
        <div class="card shadow-lg border-0 rounded-4 animate-fade-in-up">
            <div class="card-body p-4 p-md-5">

                <div class="text-center mb-4">
                    <div class="login-icon-wrapper mb-3">
                        <i class="bi bi-person-fill text-primary" style="font-size: 2.5rem;"></i>
                    </div>
                    <h3 class="fw-bold text-dark">Selamat Datang! 👋</h3>
                    <p class="text-muted">Silakan masuk untuk melanjutkan ke perpustakaan.</p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm d-flex align-items-center" role="alert">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                        <div>{{ $errors->first() }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-floating mb-3">
                        <input type="text" name="username" class="form-control form-control-lg bg-light" id="usernameInput" placeholder="Username" required autofocus>
                        <label for="usernameInput" class="text-muted">
                            <i class="bi bi-person me-1"></i> Username
                        </label>
                    </div>

                    <div class="form-floating mb-4">
                        <input type="password" name="password" class="form-control form-control-lg bg-light" id="passwordInput" placeholder="Password" required>
                        <label for="passwordInput" class="text-muted">
                            <i class="bi bi-shield-lock me-1"></i> Password
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 btn-login mb-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Masuk Sekarang
                    </button>
                </form>

                <div class="text-center mt-4 pt-2 border-top">
                    <p class="text-muted mb-0">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-decoration-none fw-bold text-primary ms-1" style="transition: 0.2s; border-bottom: 2px solid transparent;">
                            Daftar di sini
                        </a>
                    </p>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection