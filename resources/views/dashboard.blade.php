@extends('layouts.app')

@section('content')
<style>
    /* Efek Muncul (Fade In Up) untuk Container Utama */
    .animate-fade-in-up {
        animation: fadeInUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
        transform: translateY(25px);
    }

    /* Delay animasi agar elemen muncul bergantian dengan halus */
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.25s; }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Efek Hover pada Card Utama */
    .card-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }

    .card-hover:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 30px rgba(13, 110, 253, 0.1) !important;
    }

    /* * ==========================================
     * ANIMASI POP UP PADA BARIS TABEL
     * ==========================================
     */

    /* Animasi Pop Up saat Halaman Dimuat (Initial Load) */
    .animate-pop-in {
        animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        opacity: 0;
        transform: scale(0.9);
    }

    @keyframes popIn {
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* Efek Hover "Pop Up" pada Baris Tabel */
    .table-interactive tbody tr {
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        cursor: default;
        border-bottom: 1px solid rgba(0,0,0,0.03);
        background-color: transparent;
    }

    .table-interactive tbody tr:hover {
        background-color: #ffffff !important;
        transform: scale(1.025) translateY(-2px); /* Scale diperbesar dan sedikit terangkat */
        box-shadow: 0 10px 25px rgba(0,0,0,0.1); /* Bayangan lebih dramatis */
        z-index: 100;
        position: relative;
        border-radius: 12px; /* Sudut lebih membulat agar terkesan seperti kartu */
    }

    /* Memperhalus tampilan Header tabel */
    .table-interactive th {
        text-transform: uppercase;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #6c757d;
        border-bottom: 2px solid #e9ecef !important;
    }

    /* Animasi Avatar inisial user */
    .avatar-circle {
        transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .table-interactive tbody tr:hover .avatar-circle {
        transform: scale(1.15) rotate(10deg);
        box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3) !important;
    }

    /* Animasi Bintang Rating */
    .rating-badge {
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .table-interactive tbody tr:hover .rating-badge {
        transform: scale(1.1);
    }

    /* Mencegah background tabel aslinya tumpang tindih saat baris di-hover */
    .table-responsive {
        overflow: visible !important;
    }
</style>

<div class="row">
    <div class="col-md-12 mb-4 animate-fade-in-up delay-1">
        <div class="card shadow-sm border-0 border-start border-primary border-5 card-hover" style="background: linear-gradient(135deg, #ffffff 0%, #f4f8ff 100%);">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="me-4 text-primary d-none d-md-flex align-items-center justify-content-center bg-primary bg-opacity-10 rounded-circle" style="width: 70px; height: 70px;">
                    <i class="bi bi-person-bounding-box" style="font-size: 2.2rem;"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-2 text-dark">Hallo, <span class="text-primary">{{ $user->nama_lengkap }}</span>! 👋</h2>
                    <p class="mb-0 text-secondary" style="font-size: 1.05rem;">
                        Anda login sebagai:
                        <span class="badge bg-primary bg-gradient fs-6 ms-2 px-3 py-2 rounded-pill shadow-sm">
                            <i class="bi bi-shield-check me-1"></i> {{ strtoupper($user->role) }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    @if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
    <div class="col-md-12 animate-fade-in-up delay-2">
        <div class="card shadow-sm border-0 rounded-4 overflow-visible">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center py-3 border-bottom-0 rounded-top-4">
                <span class="mb-0 h5 text-dark d-flex align-items-center">
                    <i class="bi bi-chat-right-quote-fill text-primary me-2 fs-4"></i> Ulasan Terkini
                </span>
                <span class="badge bg-light text-primary border border-primary border-opacity-25 rounded-pill px-3 py-2 shadow-sm">
                    <i class="bi bi-broadcast me-1"></i> Real-time
                </span>
            </div>

            <div class="card-body p-0 pb-3">
                <div class="table-responsive" style="padding: 0 15px;">
                    <table class="table table-interactive mb-0 align-middle" style="border-collapse: separate; border-spacing: 0 8px;">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center px-3 py-3 rounded-start" width="5%">No</th>
                                <th class="py-3" width="20%">Nama Peminjam</th>
                                <th class="py-3" width="25%">Buku yang Diulas</th>
                                <th class="py-3" width="25%">Isi Ulasan</th>
                                <th class="text-center py-3" width="10%">Rating</th>
                                <th class="py-3 rounded-end" width="15%">Waktu Ulasan</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @isset($ulasan)
                                @forelse($ulasan as $index => $u)
                                <tr class="animate-pop-in bg-white shadow-sm" style="animation-delay: {{ 0.3 + ($index * 0.1) }}s;">
                                    <td class="text-center text-muted px-3 fw-bold rounded-start">{{ $loop->iteration }}</td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle bg-primary bg-gradient text-white rounded-circle d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 38px; height: 38px; font-weight: 600; font-size: 1rem;">
                                                {{ strtoupper(substr($u->user->nama_lengkap, 0, 1)) }}
                                            </div>
                                            <span class="fw-bold text-dark">{{ $u->user->nama_lengkap }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center text-dark fw-medium">
                                            <i class="bi bi-book-half text-primary opacity-75 me-2 fs-5"></i>
                                            {{ $u->buku->judul }}
                                        </div>
                                    </td>
                                    <td class="text-secondary fst-italic position-relative">
                                        <i class="bi bi-quote position-absolute top-50 start-0 translate-middle-y fs-3 opacity-10 text-primary" style="margin-left: -5px;"></i>
                                        <span class="ms-3 text-dark">"{{ Str::limit($u->ulasan, 50) }}"</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm rating-badge fs-6 border border-warning">
                                            <i class="bi bi-star-fill text-danger me-1"></i> {{ $u->rating }} / 5
                                        </span>
                                    </td>
                                    <td class="text-muted rounded-end" style="font-size: 0.9rem;">
                                        <div class="d-flex flex-column">
                                            <span><i class="bi bi-calendar-event me-2 text-primary opacity-50"></i>{{ $u->created_at->format('d M Y') }}</span>
                                            <span class="mt-1"><i class="bi bi-clock me-2 text-primary opacity-50"></i>{{ $u->created_at->format('H:i') }}</span>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr class="animate-pop-in" style="animation-delay: 0.3s; background: transparent; box-shadow: none;">
                                    <td colspan="6" class="text-center text-muted py-5 rounded">
                                        <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3 shadow-sm" style="width: 80px; height: 80px;">
                                            <i class="bi bi-inbox fs-1 text-secondary opacity-50"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-1">Belum ada ulasan</h6>
                                        <p class="mb-0 text-secondary small">Peminjam belum memberikan ulasan buku saat ini.</p>
                                    </td>
                                </tr>
                                @endforelse
                            @endisset
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection