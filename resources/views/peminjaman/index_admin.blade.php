@extends('layouts.app')

@section('content')
<style>
    /* Animasi Muncul Lembut (Fade In Up) */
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
    }
    .table-interactive tbody tr:hover {
        background-color: #f8faff !important;
        transform: scale(1.01);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        z-index: 10;
        position: relative;
        border-radius: 8px;
    }

    /* Animasi Tombol Action */
    .btn-animate {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .btn-animate:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }

    /* Memperhalus tampilan Header Tabel */
    .table-interactive th {
        text-transform: uppercase;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #6c757d;
        border-bottom: 2px solid #e9ecef !important;
    }
</style>

<div class="card shadow-sm border-0 rounded-4 animate-fade-in-up">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4 d-flex align-items-center">
        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 45px; height: 45px;">
            <i class="bi bi-journal-bookmark-fill fs-4"></i>
        </div>
        <h4 class="mb-0 fw-bold text-dark">Daftar Peminjaman Aktif</h4>
    </div>

    <div class="card-body px-4 pb-4 pt-2">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill fs-5 me-2 text-success"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive rounded-3">
            <table class="table table-hover table-interactive align-middle mb-0 border-top">
                <thead class="table-light">
                    <tr>
                        <th class="py-3 px-3" width="18%">Peminjam</th>
                        <th class="py-3" width="20%">Judul Buku</th>
                        <th class="py-3" width="12%">Tgl Pinjam</th>
                        <th class="py-3" width="12%">Tgl Kembali</th>
                        <th class="text-center py-3" width="12%">Status</th>
                        <th class="text-end py-3" width="12%">Denda</th>
                        <th class="text-center py-3" width="14%">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($peminjaman as $p)
                    <tr>
                        <td class="px-3">
                            <div class="fw-bold text-dark d-flex align-items-center">
                                <i class="bi bi-person-circle text-secondary opacity-50 me-2 fs-5"></i>
                                {{ $p->user->nama_lengkap }}
                            </div>
                        </td>
                        <td>
                            <div class="text-dark d-flex align-items-center fw-medium">
                                <i class="bi bi-book text-primary opacity-50 me-2"></i>
                                {{ $p->buku->judul }}
                            </div>
                        </td>
                        <td class="text-muted">
                            <i class="bi bi-calendar-arrow-up me-1 text-success opacity-75"></i>
                            {{ $p->tanggal_peminjaman }}
                        </td>
                        <td class="text-muted">
                            <i class="bi bi-calendar-arrow-down me-1 text-danger opacity-75"></i>
                            {{ $p->tanggal_pengembalian }}
                        </td>
                        <td class="text-center">
                            @if($p->status_peminjaman == 'dipinjam')
                                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 shadow-sm fw-medium">
                                    <i class="bi bi-hourglass-split me-1"></i> Dipinjam
                                </span>
                            @else
                                <span class="badge bg-success rounded-pill px-3 py-2 shadow-sm fw-medium">
                                    <i class="bi bi-check2-circle me-1"></i> Dikembalikan
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if($p->denda > 0)
                                <span class="text-danger fw-bold bg-danger bg-opacity-10 px-2 py-1 rounded d-inline-flex align-items-center">
                                    Rp {{ number_format($p->denda, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="text-muted">
                                    Rp 0
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($p->status_peminjaman == 'dipinjam')
                            <form action="{{ route('peminjaman.kembalikan', $p->id) }}" method="POST" class="m-0" onsubmit="return confirm('Apakah Anda yakin ingin menandai buku ini sudah dikembalikan?')">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-success btn-sm btn-animate rounded-pill px-3 shadow-sm fw-medium d-inline-flex align-items-center">
                                    <i class="bi bi-check-lg me-1"></i> Tandai Kembali
                                </button>
                            </form>
                            @else
                                <span class="badge bg-light text-secondary border border-secondary border-opacity-25 rounded-pill px-3 py-2 fw-medium">
                                    <i class="bi bi-check-all me-1"></i> Selesai
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-journal-x fs-1 text-secondary opacity-50"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Tidak Ada Peminjaman Aktif</h6>
                            <p class="mb-0 text-secondary small">Saat ini tidak ada data peminjaman buku yang sedang berlangsung.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection