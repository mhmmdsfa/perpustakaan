@extends('layouts.app')

@section('content')
<style>
    /* Efek Muncul (Fade In Up) */
    .animate-fade-in-up {
        animation: fadeInUp 0.6s ease-out forwards;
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
        transition: all 0.2s ease-in-out;
    }
    .table-interactive tbody tr:hover {
        background-color: #f8faff !important;
        transform: scale(1.01);
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        z-index: 10;
        position: relative;
    }

    /* Animasi Tombol */
    .btn-animate {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .btn-animate:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }

    /* Style Badge Kategori */
    .badge-kategori {
        transition: all 0.3s;
        cursor: default;
    }
    .badge-kategori:hover {
        background-color: #0d6efd !important;
        color: white !important;
    }

    /* Animasi denyut (pulse) untuk stok habis */
    @keyframes pulseDanger {
        0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
        70% { box-shadow: 0 0 0 6px rgba(220, 53, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
    }
    .stok-habis {
        animation: pulseDanger 2s infinite;
    }
</style>

<div class="card shadow-sm border-0 rounded-3 animate-fade-in-up">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4 d-flex justify-content-between align-items-center">
        <h4 class="mb-0 fw-bold text-dark">
            <i class="bi bi-collection-fill text-primary me-2"></i> Katalog Buku
        </h4>

        @if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
        <button type="button" class="btn btn-primary btn-animate shadow-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#tambahBukuModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Buku Baru
        </button>
        @endif
    </div>

    <div class="card-body px-4 pb-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive mt-2">
            <table class="table table-hover table-interactive align-middle border-top">
                <thead class="table-light text-secondary">
                    <tr>
                        <th class="text-center px-3" width="5%">No</th>
                        <th width="18%">Judul Buku</th>
                        <th width="15%">Kategori</th>
                        <th width="15%">Penulis</th>
                        <th width="15%">Penerbit</th>
                        <th width="10%" class="text-center">Tahun</th>
                        <th width="10%" class="text-center">Stok</th>
                        <th width="12%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($buku as $item)
                    <tr>
                        <td class="text-center text-muted px-3">{{ $loop->iteration }}</td>
                        <td>
                            <a href="{{ route('buku.show', $item->id) }}" class="text-decoration-none fw-bold text-dark d-flex align-items-center">
                                <i class="bi bi-book text-primary me-2 opacity-75"></i> {{ $item->judul }}
                            </a>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                @foreach($item->kategori_relasi as $relasi)
                                    <span class="badge bg-info bg-opacity-10 text-primary border border-info border-opacity-25 rounded-pill badge-kategori px-2 py-1">
                                        {{ $relasi->kategori->nama_kategori }}
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="text-muted"><i class="bi bi-pen me-1 opacity-50"></i> {{ $item->penulis }}</td>
                        <td class="text-muted"><i class="bi bi-building me-1 opacity-50"></i> {{ $item->penerbit }}</td>
                        <td class="text-center fw-medium">{{ $item->tahun_terbit }}</td>

                        <td class="text-center">
                            @if($item->stok > 0)
                                <span class="badge bg-success bg-gradient rounded-pill px-3 py-2 shadow-sm fs-6">
                                    {{ $item->stok }} Tersedia
                                </span>
                            @else
                                <span class="badge bg-danger bg-gradient rounded-pill px-3 py-2 shadow-sm fs-6 stok-habis">
                                    Habis
                                </span>
                            @endif
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                @if(auth()->user()->role == 'peminjam')
                                <a href="{{ route('buku.show', $item->id) }}" class="btn btn-success btn-sm btn-animate rounded-pill px-3 shadow-sm">
                                    <i class="bi bi-eye"></i> Lihat & Pinjam
                                </a>
                                @endif

                                @if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
                                <button type="button" class="btn btn-warning btn-sm btn-animate text-dark shadow-sm" data-bs-toggle="modal" data-bs-target="#editBukuModal{{ $item->id }}" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="{{ route('buku.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm btn-animate shadow-sm" title="Hapus">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-journal-x fs-1 d-block mb-3 text-secondary opacity-50"></i>
                            <span class="fs-5">Belum ada buku di dalam katalog.</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
    @foreach($buku as $item)
    <div class="modal fade" id="editBukuModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light border-bottom-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Edit Buku & Stok</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('buku.update', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label text-muted fw-medium">Judul Buku</label>
                            <input type="text" name="judul" class="form-control form-control-lg fs-6" value="{{ $item->judul }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted fw-medium">Kategori Buku (Ubah)</label>
                            <select name="kategori_id" class="form-select">
                                <option value="">-- Kosongkan Jika Tidak Diubah --</option>
                                @foreach($kategori as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted fw-medium">Penulis</label>
                                <input type="text" name="penulis" class="form-control" value="{{ $item->penulis }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted fw-medium">Penerbit</label>
                                <input type="text" name="penerbit" class="form-control" value="{{ $item->penerbit }}" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted fw-medium">Tahun Terbit</label>
                                <input type="number" name="tahun_terbit" class="form-control" value="{{ $item->tahun_terbit }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-primary fw-bold">Jumlah Stok Saat Ini</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-box-seam text-primary"></i></span>
                                    <input type="number" name="stok" class="form-control border-primary" value="{{ $item->stok }}" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-animate px-4"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
@endif

@if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
<div class="modal fade" id="tambahBukuModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white border-bottom-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-journal-plus me-2"></i>Tambah Buku Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('buku.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-medium">Judul Buku</label>
                        <input type="text" name="judul" class="form-control form-control-lg fs-6 bg-light border-0 shadow-sm" placeholder="Masukkan judul buku..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-medium">Kategori Buku</label>
                        <select name="kategori_id" class="form-select bg-light border-0 shadow-sm" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted fw-medium">Penulis</label>
                            <input type="text" name="penulis" class="form-control bg-light border-0 shadow-sm" placeholder="Nama penulis" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted fw-medium">Penerbit</label>
                            <input type="text" name="penerbit" class="form-control bg-light border-0 shadow-sm" placeholder="Nama penerbit" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label text-muted fw-medium">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" class="form-control bg-light border-0 shadow-sm" placeholder="Contoh: 2023" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label text-muted fw-medium">Stok Awal</label>
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-box-seam text-muted"></i></span>
                                <input type="number" name="stok" class="form-control bg-light border-0" value="0" min="0" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-animate px-4"><i class="bi bi-plus-circle me-1"></i> Simpan Buku</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection