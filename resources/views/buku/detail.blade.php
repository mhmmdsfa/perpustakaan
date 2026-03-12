@extends('layouts.app')

@section('content')
<style>
    /* Animasi Muncul Berurutan (Fade In Up) */
    .animate-fade-in-up {
        animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
        transform: translateY(20px);
    }
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.2s; }
    .delay-3 { animation-delay: 0.3s; }

    @keyframes fadeInUp {
        to { opacity: 1; transform: translateY(0); }
    }

    /* Efek Hover Card */
    .card-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.08) !important;
    }

    /* Efek Interaktif Tombol */
    .btn-interactive {
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        z-index: 1;
    }
    .btn-interactive:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    /* Desain Item Ulasan */
    .review-item {
        transition: background-color 0.2s;
        border-radius: 12px;
        padding: 16px;
        border: 1px solid transparent;
    }
    .review-item:hover {
        background-color: #f8f9fa;
        border-color: #e9ecef;
    }

    /* Rating Bintang */
    .star-rating {
        color: #ffc107;
        font-size: 0.95rem;
    }
</style>

<div class="mb-3 animate-fade-in-up delay-1">
    <a href="{{ url()->previous() }}" class="text-decoration-none text-secondary fw-medium custom-link">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="row">
    <div class="col-lg-5 col-md-12 mb-4 animate-fade-in-up delay-1">
        <div class="card shadow-sm border-0 rounded-4 card-hover h-100">
            <div class="card-header bg-primary bg-gradient text-white border-0 py-3 rounded-top-4 d-flex justify-content-between align-items-center">
                <span class="fw-bold fs-5"><i class="bi bi-book-half me-2"></i> Detail Buku</span>
                @if($buku->stok > 0)
                    <span class="badge bg-light text-success fw-bold px-3 py-2 rounded-pill shadow-sm">
                        <i class="bi bi-box-seam me-1"></i> Stok: {{ $buku->stok }}
                    </span>
                @else
                    <span class="badge bg-danger text-white fw-bold px-3 py-2 rounded-pill shadow-sm border border-light">
                        <i class="bi bi-exclamation-circle me-1"></i> Stok Habis
                    </span>
                @endif
            </div>

            <div class="card-body p-4 d-flex flex-column">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <h3 class="fw-bold text-dark mb-4" style="line-height: 1.3;">{{ $buku->judul }}</h3>

                <div class="bg-light p-3 rounded-3 mb-4">
                    <div class="mb-2 d-flex align-items-center">
                        <i class="bi bi-tags text-muted me-2 w-20px text-center"></i>
                        <strong class="me-2 text-dark">Kategori:</strong>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($buku->kategori_relasi as $relasi)
                                <span class="badge bg-info bg-opacity-10 text-primary border border-info border-opacity-25 rounded-pill px-2 py-1">
                                    {{ $relasi->kategori->nama_kategori }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-2 d-flex align-items-center">
                        <i class="bi bi-pen text-muted me-2 w-20px text-center"></i>
                        <strong class="me-2 text-dark">Penulis:</strong> <span class="text-secondary">{{ $buku->penulis }}</span>
                    </div>
                    <div class="mb-2 d-flex align-items-center">
                        <i class="bi bi-building text-muted me-2 w-20px text-center"></i>
                        <strong class="me-2 text-dark">Penerbit:</strong> <span class="text-secondary">{{ $buku->penerbit }}</span>
                    </div>
                    <div class="mb-0 d-flex align-items-center">
                        <i class="bi bi-calendar3 text-muted me-2 w-20px text-center"></i>
                        <strong class="me-2 text-dark">Tahun Terbit:</strong> <span class="text-secondary">{{ $buku->tahun_terbit }}</span>
                    </div>
                </div>

                <div class="mt-auto"></div>

                @if(auth()->user()->role == 'peminjam')
                <div class="mt-2 border-top pt-4">
                    <form action="{{ route('peminjaman.store') }}" method="POST" class="mb-3">
                        @csrf
                        <input type="hidden" name="buku_id" value="{{ $buku->id }}">

                        <div class="mb-3 bg-white border rounded-3 p-3 shadow-sm">
                            <label class="fw-bold text-primary mb-2 d-flex align-items-center">
                                <i class="bi bi-calendar-check me-2"></i> Tentukan Tanggal Pengembalian:
                            </label>
                            <input type="date" name="tanggal_pengembalian" class="form-control bg-light" min="{{ date('Y-m-d') }}" required>
                            <div class="mt-2 text-danger d-flex align-items-start" style="font-size: 0.8rem;">
                                <i class="bi bi-info-circle-fill me-1 mt-1"></i>
                                <span>*Denda <strong>Rp 2.000/hari</strong> jika terlambat mengembalikan buku.</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-{{ $buku->stok < 1 ? 'secondary' : 'success' }} btn-lg w-100 fw-bold rounded-pill btn-interactive shadow-sm d-flex align-items-center justify-content-center" {{ $buku->stok < 1 ? 'disabled' : '' }}>
                            @if($buku->stok < 1)
                                <i class="bi bi-x-circle me-2"></i> Maaf, Stok Habis
                            @else
                                <i class="bi bi-journal-check me-2"></i> Pinjam Buku Ini
                            @endif
                        </button>
                    </form>

                    <form action="{{ route('koleksi.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                        <button type="submit" class="btn btn-outline-warning w-100 fw-bold py-2 rounded-pill btn-interactive d-flex align-items-center justify-content-center" style="border-width: 2px;">
                            <i class="bi bi-bookmark-heart-fill me-2"></i> Tambahkan ke Koleksi Pribadi
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-7 col-md-12">

        @if(auth()->user()->role == 'peminjam')
        <div class="card shadow-sm border-0 rounded-4 mb-4 animate-fade-in-up delay-2">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold mb-0 text-dark d-flex align-items-center">
                    <i class="bi bi-pencil-square text-primary me-2 fs-4"></i> Berikan Ulasan & Rating Anda
                </h5>
            </div>
            <div class="card-body px-4 pb-4 pt-3">
                <form action="{{ route('ulasan.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="buku_id" value="{{ $buku->id }}">

                    <div class="mb-3">
                        <label class="form-label text-muted fw-medium">Ulasan Anda</label>
                        <textarea name="ulasan" class="form-control bg-light border-0 shadow-sm" rows="3" placeholder="Tuliskan pendapat Anda tentang buku ini..." required></textarea>
                    </div>

                    <div class="row align-items-center">
                        <div class="col-md-7 mb-3 mb-md-0">
                            <label class="form-label text-muted fw-medium me-2">Rating (1 - 5):</label>
                            <select name="rating" class="form-select bg-light border-0 shadow-sm" required>
                                <option value="" disabled selected>-- Pilih Rating --</option>
                                <option value="5">⭐⭐⭐⭐⭐ (5 - Sangat Bagus)</option>
                                <option value="4">⭐⭐⭐⭐ (4 - Bagus)</option>
                                <option value="3">⭐⭐⭐ (3 - Cukup)</option>
                                <option value="2">⭐⭐ (2 - Buruk)</option>
                                <option value="1">⭐ (1 - Sangat Buruk)</option>
                            </select>
                        </div>
                        <div class="col-md-5 text-md-end mt-2 mt-md-0">
                            <button type="submit" class="btn btn-primary px-4 py-2 w-100 rounded-pill btn-interactive shadow-sm mt-3">
                                <i class="bi bi-send-fill me-1"></i> Kirim Ulasan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @endif

        <div class="card shadow-sm border-0 rounded-4 animate-fade-in-up delay-3">
            <div class="card-header bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark d-flex align-items-center">
                    <i class="bi bi-chat-quote-fill text-primary me-2 fs-4"></i> Ulasan Pembaca Lainnya
                </h5>
                <span class="badge bg-light text-dark border border-secondary border-opacity-25 rounded-pill px-3 py-1">
                    {{ $buku->ulasan->count() }} Ulasan
                </span>
            </div>
            <div class="card-body px-4 py-3">

                @forelse($buku->ulasan as $u)
                <div class="review-item mb-2">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-gradient bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 42px; height: 42px;">
                                <span class="fw-bold fs-5">{{ strtoupper(substr($u->user->nama_lengkap, 0, 1)) }}</span>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">{{ $u->user->nama_lengkap }}</h6>
                                <div class="star-rating mt-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $u->rating)
                                            <i class="bi bi-star-fill text-warning"></i>
                                        @else
                                            <i class="bi bi-star text-muted opacity-25"></i>
                                        @endif
                                    @endfor
                                    <span class="text-muted ms-1 small">({{ $u->rating }}/5)</span>
                                </div>
                            </div>
                        </div>
                        <span class="text-muted small text-end" style="font-size: 0.75rem;">
                            <i class="bi bi-clock me-1"></i> {{ $u->created_at->format('d M Y, H:i') }}
                        </span>
                    </div>
                    <p class="mb-0 text-secondary ms-5 ps-1 position-relative" style="line-height: 1.5;">
                        <i class="bi bi-quote position-absolute top-0 start-0 translate-middle-x fs-5 opacity-25 text-primary" style="margin-left: -12px; margin-top: -5px;"></i>
                        {{ $u->ulasan }}
                    </p>
                </div>
                @if(!$loop->last)
                    <hr class="text-muted opacity-10 my-1 mx-5">
                @endif

                @empty
                <div class="text-center py-5">
                    <i class="bi bi-chat-square-text text-muted opacity-25" style="font-size: 3rem;"></i>
                    <h6 class="mt-3 text-dark fw-bold">Belum ada ulasan untuk buku ini.</h6>
                    <p class="text-secondary small mb-0">Jadilah yang pertama memberikan ulasan dan rating!</p>
                </div>
                @endforelse

            </div>
        </div>

    </div>
</div>
@endsection