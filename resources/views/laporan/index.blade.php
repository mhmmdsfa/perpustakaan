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
    }
    .table-interactive tbody tr:hover {
        background-color: #f8faff !important;
        transform: scale(1.01);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        z-index: 10;
        position: relative;
        border-radius: 8px;
    }

    /* Animasi Tombol */
    .btn-animate {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .btn-animate:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }

    /* Mode Cetak (Print) yang Dioptimalkan */
    @media print {
        /* Sembunyikan elemen yang tidak perlu dicetak */
        .navbar, .btn, .print-hidden, #sidebar-wrapper, header, footer {
            display: none !important;
        }
        /* Bersihkan background dan shadow */
        body, .card {
            background-color: white !important;
            border: none !important;
            box-shadow: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        /* Matikan animasi tabel saat dicetak */
        .table-interactive tbody tr:hover {
            transform: none !important;
            box-shadow: none !important;
            background-color: transparent !important;
        }
        /* Penyesuaian Badge agar tidak blok warna hitam di printer biasa */
        .badge {
            border: 1px solid #000 !important;
            color: #000 !important;
            background-color: transparent !important;
        }
    }
</style>

<div class="card shadow-sm border-0 rounded-4 animate-fade-in-up">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4 d-flex justify-content-between align-items-center">
        <h4 class="mb-0 fw-bold text-dark d-flex align-items-center">
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center me-3 print-hidden" style="width: 45px; height: 45px;">
                <i class="bi bi-file-earmark-spreadsheet-fill fs-4"></i>
            </div>
            Laporan Peminjaman
        </h4>
        <button onclick="window.print()" class="btn btn-dark btn-animate shadow-sm rounded-pill px-4 py-2 print-hidden fw-medium">
            <i class="bi bi-printer me-2"></i> Cetak Laporan
        </button>
    </div>

    <div class="card-body px-4 pb-4 pt-2">
        <div class="mb-4 d-flex flex-wrap gap-2 print-hidden bg-light p-2 rounded-pill shadow-sm d-inline-flex">
            <a href="{{ route('laporan.index') }}" class="btn rounded-pill px-4 btn-{{ $filter_aktif == 'semua' ? 'primary shadow-sm' : 'light text-muted border-0' }} fw-medium btn-animate">
                <i class="bi bi-calendar3 me-1"></i> Semua Waktu
            </a>
            <a href="{{ route('laporan.index', ['filter' => 'harian']) }}" class="btn rounded-pill px-4 btn-{{ $filter_aktif == 'harian' ? 'primary shadow-sm' : 'light text-muted border-0' }} fw-medium btn-animate">
                Hari Ini
            </a>
            <a href="{{ route('laporan.index', ['filter' => 'mingguan']) }}" class="btn rounded-pill px-4 btn-{{ $filter_aktif == 'mingguan' ? 'primary shadow-sm' : 'light text-muted border-0' }} fw-medium btn-animate">
                Minggu Ini
            </a>
            <a href="{{ route('laporan.index', ['filter' => 'bulanan']) }}" class="btn rounded-pill px-4 btn-{{ $filter_aktif == 'bulanan' ? 'primary shadow-sm' : 'light text-muted border-0' }} fw-medium btn-animate">
                Bulan Ini
            </a>
        </div>

        <div class="table-responsive rounded-3">
            <table class="table table-hover table-interactive align-middle mb-0 border-top">
                <thead class="table-light text-secondary" style="text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.5px;">
                    <tr>
                        <th class="text-center px-3 py-3" width="5%">No</th>
                        <th class="py-3" width="18%">Peminjam</th>
                        <th class="py-3" width="22%">Buku</th>
                        <th class="py-3" width="15%">Tgl Peminjaman</th>
                        <th class="py-3" width="15%">Tgl Pengembalian</th>
                        <th class="text-center py-3" width="10%">Status</th>
                        <th class="text-end py-3 px-3" width="15%">Denda</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($laporan as $data)
                    <tr>
                        <td class="text-center text-muted px-3 fw-medium">{{ $loop->iteration }}</td>
                        <td>
                            <div class="fw-bold text-dark d-flex align-items-center">
                                <i class="bi bi-person-circle text-secondary opacity-50 me-2 fs-5"></i>
                                {{ $data->user->nama_lengkap }}
                            </div>
                        </td>
                        <td>
                            <div class="text-dark d-flex align-items-center">
                                <i class="bi bi-book text-primary opacity-50 me-2"></i>
                                {{ $data->buku->judul }}
                            </div>
                        </td>
                        <td class="text-muted">
                            <i class="bi bi-calendar-arrow-up me-1 text-success opacity-75"></i>
                            {{ $data->tanggal_peminjaman }}
                        </td>
                        <td class="text-muted">
                            <i class="bi bi-calendar-arrow-down me-1 text-danger opacity-75"></i>
                            {{ $data->tanggal_pengembalian ?? '-' }}
                        </td>
                        <td class="text-center">
                            @if(strtolower($data->status_peminjaman) == 'dipinjam')
                                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 shadow-sm fw-medium">
                                    <i class="bi bi-hourglass-split me-1"></i> Dipinjam
                                </span>
                            @else
                                <span class="badge bg-success rounded-pill px-3 py-2 shadow-sm fw-medium">
                                    <i class="bi bi-check2-circle me-1"></i> Kembali
                                </span>
                            @endif
                        </td>
                        <td class="text-end px-3">
                            @if($data->denda > 0)
                                <span class="text-danger fw-bold bg-danger bg-opacity-10 px-2 py-1 rounded">
                                    Rp {{ number_format($data->denda, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="text-muted">
                                    Rp 0
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-folder-x fs-1 text-secondary opacity-50"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Data Laporan Kosong</h6>
                            <p class="mb-0 text-secondary small">Tidak ada riwayat peminjaman pada filter waktu ini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($laporan->isNotEmpty())
        <div class="mt-4 pt-3 border-top text-end text-muted small print-hidden">
            <i class="bi bi-info-circle me-1"></i> Menampilkan total <strong>{{ $laporan->count() }}</strong> data transaksi.
        </div>
        @endif

    </div>
</div>
@endsection