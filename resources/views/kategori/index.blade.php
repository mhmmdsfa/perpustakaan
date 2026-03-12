@extends('layouts.app')

@section('content')
<style>
    /* Efek Muncul (Fade In Up) */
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

    /* Ikon Kategori Bulat */
    .icon-circle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background-color: #e9ecef;
        color: #6c757d;
        margin-right: 12px;
        transition: background-color 0.3s, color 0.3s;
    }

    .table-interactive tbody tr:hover .icon-circle {
        background-color: #0d6efd;
        color: #ffffff;
    }
</style>

<div class="card shadow-sm border-0 rounded-3 animate-fade-in-up">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4 d-flex justify-content-between align-items-center">
        <h4 class="mb-0 fw-bold text-dark d-flex align-items-center">
            <i class="bi bi-tags-fill text-primary me-3 fs-3"></i> Data Kategori Buku
        </h4>
        <button type="button" class="btn btn-primary btn-animate shadow-sm rounded-pill px-4 py-2 fw-medium" data-bs-toggle="modal" data-bs-target="#tambahKategoriModal">
            <i class="bi bi-plus-lg me-2"></i> Tambah Kategori
        </button>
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
                        <th class="text-center px-3" width="10%">No</th>
                        <th width="70%">Nama Kategori</th>
                        <th class="text-center" width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategori as $item)
                    <tr>
                        <td class="text-center text-muted px-3 fw-medium">{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <span class="icon-circle shadow-sm">
                                    <i class="bi bi-tag"></i>
                                </span>
                                <span class="fw-bold text-dark fs-6">{{ $item->nama_kategori }}</span>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <button type="button" class="btn btn-warning btn-sm btn-animate text-dark px-3" data-bs-toggle="modal" data-bs-target="#editKategoriModal{{ $item->id }}" title="Edit">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </button>
                                <form action="{{ route('kategori.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ({{ $item->nama_kategori }}) ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm btn-animate px-3" title="Hapus">
                                        <i class="bi bi-trash3 me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-5 text-muted">
                            <i class="bi bi-tags fs-1 d-block mb-3 text-secondary opacity-50"></i>
                            <span class="fs-5">Belum ada kategori buku yang ditambahkan.</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach($kategori as $item)
<div class="modal fade" id="editKategoriModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-bottom-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Edit Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('kategori.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-2">
                        <label class="form-label text-muted fw-medium">Nama Kategori</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-tag text-muted"></i></span>
                            <input type="text" name="nama_kategori" class="form-control form-control-lg fs-6 border-start-0 ps-0" value="{{ $item->nama_kategori }}" required>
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

<div class="modal fade" id="tambahKategoriModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white border-bottom-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Kategori Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('kategori.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-2">
                        <label class="form-label text-muted fw-medium">Nama Kategori</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-tag text-muted"></i></span>
                            <input type="text" name="nama_kategori" class="form-control form-control-lg fs-6 bg-light border-start-0 ps-0" placeholder="Misal: Fiksi, Sejarah, Sains..." required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-animate px-4"><i class="bi bi-check2-circle me-1"></i> Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection