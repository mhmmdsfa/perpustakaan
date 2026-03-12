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
        box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.15); /* Bayangan hijau (success) */
        border-color: #75b798;
        transform: translateY(-2px);
    }

    /* Efek Tombol Daftar */
    .btn-register {
        border-radius: 10px;
        transition: all 0.3s ease;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .btn-register:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(25, 135, 84, 0.2);
    }

    /* Desain Ikon Profil Atas */
    .register-icon-wrapper {
        width: 80px;
        height: 80px;
        margin: 0 auto;
        background: linear-gradient(135deg, #d1e7dd 0%, #e8f5e9 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
</style>

<div class="row justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-11 col-sm-10 col-md-8 col-lg-7 mt-4 mb-5">
        <div class="card shadow-lg border-0 rounded-4 animate-fade-in-up">
            <div class="card-body p-4 p-md-5">

                <div class="text-center mb-4">
                    <div class="register-icon-wrapper mb-3">
                        <i class="bi bi-person-plus-fill text-success" style="font-size: 2.5rem;"></i>
                    </div>
                    <h3 class="fw-bold text-dark">Buat Akun Baru 🚀</h3>
                    <p class="text-muted">Lengkapi data diri Anda untuk bergabung sebagai peminjam.</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                        <div>{{ $errors->first() }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-floating">
                                <input type="text" name="nama_lengkap" class="form-control bg-light" id="namaInput" placeholder="Nama Lengkap" required autofocus>
                                <label for="namaInput" class="text-muted"><i class="bi bi-person-badge me-1"></i> Nama Lengkap</label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-floating">
                                <input type="text" name="username" class="form-control bg-light" id="usernameInput" placeholder="Username" required>
                                <label for="usernameInput" class="text-muted"><i class="bi bi-at me-1"></i> Username</label>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-floating">
                                <input type="email" name="email" class="form-control bg-light" id="emailInput" placeholder="Email" required>
                                <label for="emailInput" class="text-muted"><i class="bi bi-envelope me-1"></i> Alamat Email</label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-floating">
                                <input type="password" name="password" class="form-control bg-light" id="passwordInput" placeholder="Password" required>
                                <label for="passwordInput" class="text-muted"><i class="bi bi-shield-lock me-1"></i> Password</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-floating mb-4">
                        <textarea name="alamat" class="form-control bg-light" id="alamatInput" placeholder="Alamat Lengkap" style="height: 100px;" required></textarea>
                        <label for="alamatInput" class="text-muted"><i class="bi bi-geo-alt me-1"></i> Alamat Lengkap</label>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100 btn-register mb-3">
                        <i class="bi bi-person-check-fill me-2"></i> Daftar Sekarang
                    </button>
                </form>

                <div class="text-center mt-4 pt-3 border-top">
                    <p class="text-muted mb-0">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-decoration-none fw-bold text-success ms-1" style="transition: 0.2s; border-bottom: 2px solid transparent;">
                            Masuk di sini
                        </a>
                    </p>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection