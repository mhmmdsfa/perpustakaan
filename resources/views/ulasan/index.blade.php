@extends('layouts.app')

@section('content')
<div class="row">
    @if(auth()->user()->role == 'peminjam')
    <div class="col-md-4 mb-4">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">Beri Ulasan Buku</div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <form action="{{ route('ulasan.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Pilih Buku</label>
                        <select name="buku_id" class="form-select" required>
                            <option value="">-- Pilih Buku --</option>
                            @foreach($buku as $b)
                                <option value="{{ $b->id }}">{{ $b->judul }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Ulasan</label>
                        <textarea name="ulasan" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Rating (1-5)</label>
                        <input type="number" name="rating" class="form-control" min="1" max="5" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Kirim Ulasan</button>
                </form>
            </div>
        </div>
    </div>
    @endif

    <div class="{{ auth()->user()->role == 'peminjam' ? 'col-md-8' : 'col-md-12' }}">
        <div class="card shadow">
            <div class="card-header bg-white">Daftar Ulasan Pengguna</div>
            <div class="card-body">
                @foreach($ulasan as $u)
                <div class="border-bottom mb-3 pb-2">
                    <h6 class="mb-1"><strong>{{ $u->user->nama_lengkap }}</strong> mengulas <em>{{ $u->buku->judul }}</em></h6>
                    <p class="mb-1 text-muted">Rating: {{ $u->rating }} / 5 Bintang</p>
                    <p class="mb-0">"{{ $u->ulasan }}"</p>
                </div>
                @endforeach
                @if($ulasan->isEmpty())
                    <p class="text-center">Belum ada ulasan.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection