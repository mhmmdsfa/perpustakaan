@extends('layouts.app')

@section('content')
<style>
    /* Efek Muncul (Fade In Up) */
    .animate-fade-in-up {
        animation: fadeInUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
        transform: translateY(20px);
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Efek Hover pada Baris Tabel */
    .table-interactive tbody tr {
        transition: all 0.25s ease-in-out;
        cursor: default;
        border-bottom: 1px solid rgba(0,0,0,0.03);
    }

    .table-interactive tbody tr:hover {
        background-color: #f8faff !important; /* Warna biru sangat muda */
        transform: scale(1.01);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        z-index: 10;
        position: relative;
        border-radius: 8px;
    }

    /* Desain Header Tabel */
    .table-interactive th {
        text-transform: uppercase;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #6c757d;
        border-bottom: 2px solid #e9ecef !important;
    }

    /* Animasi Avatar */
    .avatar-circle {
        width: 40px;
        height: 40px;
        transition: transform 0.3s ease;
    }
    .table-interactive tbody tr:hover .avatar-circle {
        transform: scale(1.1) rotate(5deg);
    }
</style>

<div class="card shadow-sm border-0 rounded-4 animate-fade-in-up">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4 d-flex align-items-center justify-content-between">
        <h4 class="mb-0 fw-bold text-dark d-flex align-items-center">
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 45px; height: 45px;">
                <i class="bi bi-people-fill fs-4"></i>
            </div>
            Manajemen Peminjam Terdaftar
        </h4>
        <span class="badge bg-light text-dark border border-secondary border-opacity-25 rounded-pill px-3 py-2 shadow-sm">
            Total: {{ $users->count() }} Peminjam
        </span>
    </div>

    <div class="card-body px-4 pb-4 pt-2">
        <div class="table-responsive rounded-3">
            <table class="table table-hover table-interactive align-middle mb-0 border-top">
                <thead class="table-light">
                    <tr>
                        <th class="text-center px-3 py-3" width="5%">No</th>
                        <th class="py-3" width="25%">Nama Lengkap</th>
                        <th class="py-3" width="15%">Username</th>
                        <th class="py-3" width="20%">Email</th>
                        <th class="py-3" width="20%">Alamat</th>
                        <th class="py-3" width="15%">Terdaftar Pada</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($users as $user)
                    <tr>
                        <td class="text-center text-muted px-3 fw-medium">{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-primary bg-gradient text-white rounded-circle d-flex justify-content-center align-items-center me-3 shadow-sm" style="font-weight: 600; font-size: 1rem;">
                                    {{ strtoupper(substr($user->nama_lengkap, 0, 1)) }}
                                </div>
                                <div class="fw-bold text-dark">{{ $user->nama_lengkap }}</div>
                            </div>
                        </td>
                        <td>
                            <span class="text-primary fw-medium px-2 py-1 bg-primary bg-opacity-10 rounded">
                                <i class="bi bi-at"></i>{{ $user->username }}
                            </span>
                        </td>
                        <td>
                            <a href="mailto:{{ $user->email }}" class="text-decoration-none text-muted">
                                <i class="bi bi-envelope text-secondary me-1 opacity-75"></i> {{ $user->email }}
                            </a>
                        </td>
                        <td class="text-muted text-truncate" style="max-width: 200px;" title="{{ $user->alamat }}">
                            <i class="bi bi-geo-alt text-secondary me-1 opacity-75"></i> {{ $user->alamat }}
                        </td>
                        <td class="text-muted">
                            <span class="d-inline-flex align-items-center">
                                <i class="bi bi-calendar-check text-success me-2 opacity-75"></i>
                                {{ $user->created_at->format('d M Y') }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-person-x fs-1 text-secondary opacity-50"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Belum Ada Peminjam</h6>
                            <p class="mb-0 text-secondary small">Saat ini belum ada user yang mendaftar ke sistem.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection