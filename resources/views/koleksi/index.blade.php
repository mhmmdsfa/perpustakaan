@extends('layouts.app')

@section('content')
<style>
    /* Animasi Muncul dari Bawah (Fade In Up) */
    .animate-fade-in-up {
        animation: fadeInUp 0.5s ease-out forwards;
        opacity: 0;
        transform: translateY(20px);
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Efek Kartu Koleksi */
    .card-koleksi {
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        border: 1px solid rgba(0,0,0,0.05);
        border-radius: 12px;
        background-color: #ffffff;
    }

    .card-koleksi:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        border-color: #ffc107; /* Warna aksen kuning saat dihover */
    }

    /* Pita Bookmark di pojok kartu */
    .bookmark-ribbon {
        position: absolute;
        top: -8px;
        right: 20px;
        font-size: 2.2rem;
        color: #ffc107;
        text-shadow: 0 4px 6px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }

    .card-koleksi:hover .bookmark-ribbon {
        transform: scale(1.1) translateY(2px);
    }

    /* Animasi Tombol */
    .btn-animate {
        transition: all 0.2s ease;
    }
    .btn-animate:hover {
        transform: scale(1.05);
    }
</style>

<div class="card shadow-sm border-0 rounded-4 animate-fade-in-up">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4 d-flex align-items-center">
        <h4 class="mb-0 fw-bold text-dark d-flex align-items-center">
            <i class="bi bi-bookmarks-fill text-warning me-3 fs-3"></i> Koleksi Pribadi Saya
        </h4>
    </div>

    <div class="card-body px-4 pb-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-flex align-items-center rounded-3" role="alert">
                <i class="bi bi-check-circle-fill fs-5 me-2"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-4 mt-1">
            @forelse($koleksi as $item)
            <div class="col-md-6 col-lg-4 animate-fade-in-up" style="animation-delay: {{ $loop->iteration * 0.1 }}s;">
                <div class="card card-koleksi h-100 position-relative">
                    <i class="bi bi-bookmark-fill bookmark-ribbon"></i>

                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="card-title fw-bold text-dark pe-4 mb-3" style="line-height: 1.4;">
                            {{ $item->buku->judul }}
                        </h5>

                        <div class="mb-2 text-muted d-flex align-items-center" style="font-size: 0.95rem;">
                            <i class="bi bi-pen me-2 opacity-75 text-primary"></i>
                            {{ $item->buku->penulis }}
                        </div>
                        <div class="mb-4 text-muted d-flex align-items-center" style="font-size: 0.95rem;">
                            <i class="bi bi-calendar3 me-2 opacity-75 text-primary"></i>
                            {{ $item->buku->tahun_terbit }}
                        </div>

                        <div class="mt-auto">
                            <hr class="text-muted opacity-25">
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('buku.show', $item->buku_id) }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 btn-animate fw-medium shadow-sm">
                                    <i class="bi bi-eye me-1"></i> Lihat Buku
                                </a>

                                <form action="{{ route('koleksi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Keluarkan buku ({{ $item->buku->judul }}) ini dari koleksi?')" class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-2 btn-animate fw-medium" title="Hapus dari koleksi">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @empty
            <div class="col-12 text-center py-5 animate-fade-in-up" style="animation-delay: 0.2s;">
                <div class="mb-4">
                    <i class="bi bi-journal-x text-muted opacity-25" style="font-size: 5rem;"></i>
                </div>
                <h5 class="text-dark fw-bold mb-2">Koleksi Anda masih kosong.</h5>
                <p class="text-secondary mb-4">Silakan cari buku menarik di katalog dan tambahkan ke koleksi pribadi Anda.</p>
                <a href="{{ url('/buku') }}" class="btn btn-primary rounded-pill px-4 py-2 btn-animate shadow-sm">
                    <i class="bi bi-search me-2"></i> Jelajahi Katalog Buku
                </a>
            </div>
            @endforelse
        </div>

    </div>
</div>
@endsection