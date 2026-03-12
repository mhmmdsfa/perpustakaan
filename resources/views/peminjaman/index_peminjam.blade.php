@extends('layouts.app')

@section('content')
<style>
    /* Animasi Muncul Lembut */
    .animate-fade-in-up {
        animation: fadeInUp 0.5s ease-out forwards;
        opacity: 0;
        transform: translateY(15px);
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Efek Hover Baris Tabel */
    .table-interactive tbody tr {
        transition: all 0.2s ease-in-out;
        cursor: default;
    }
    .table-interactive tbody tr:hover {
        background-color: #f0f7ff !important; /* Warna biru sangat lembut */
        transform: scale(1.01);
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        z-index: 10;
        position: relative;
        border-radius: 8px;
    }

    /* Transisi Badge */
    .badge-status {
        transition: all 0.3s ease;
    }
    .table-interactive tbody tr:hover .badge-status {
        transform: scale(1.05);
    }
</style>

<div class="container animate-fade-in-up">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3 border-0 d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
            <div>
                {{ session('success') }}
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-10 mt-3">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4 d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 45px; height: 45px;">
                        <i class="bi bi-clock-history fs-4"></i>
                    </div>
                    <h4 class="mb-0 fw-bold text-dark">
                        Riwayat Peminjaman Saya
                    </h4>
                </div>

                <div class="card-body px-4 pb-4 pt-2">
                    <div class="table-responsive rounded-3">
                        <table class="table table-hover table-interactive align-middle mb-0 border-top">
                            <thead class="table-light text-secondary">
                                <tr>
                                    <th scope="col" class="text-center px-3" width="5%">No</th>
                                    <th scope="col" width="30%">Judul Buku</th>
                                    <th scope="col" width="20%">Tanggal Pinjam</th>
                                    <th scope="col" width="25%">Tenggat Kembali</th>
                                    <th scope="col" class="text-center" width="20%">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($peminjaman as $p)
                                <tr>
                                    <td class="text-center text-muted px-3 fw-medium">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="fw-bold text-dark d-flex align-items-center">
                                            <i class="bi bi-book-half text-primary me-2 opacity-75"></i>
                                            {{ $p->buku->judul }}
                                        </div>
                                    </td>
                                    <td class="text-muted">
                                        <i class="bi bi-calendar-check me-1"></i> {{ $p->tanggal_peminjaman }}
                                    </td>
                                    <td class="text-muted">
                                        <i class="bi bi-calendar-x me-1 text-danger opacity-75"></i> {{ $p->tanggal_pengembalian }}
                                    </td>
                                    <td class="text-center">
                                        @if($p->status_peminjaman == 'dipinjam')
                                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 shadow-sm badge-status">
                                                <i class="bi bi-hourglass-split me-1"></i> Dipinjam
                                            </span>
                                        @else
                                            <span class="badge bg-success rounded-pill px-3 py-2 shadow-sm badge-status">
                                                <i class="bi bi-check-circle me-1"></i> Dikembalikan
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-3 text-secondary opacity-50"></i>
                                        <span class="fs-5 fw-medium">Belum ada riwayat peminjaman.</span>
                                        <p class="text-secondary small mt-1">Ayo mulai pinjam buku pertama Anda di katalog!</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection