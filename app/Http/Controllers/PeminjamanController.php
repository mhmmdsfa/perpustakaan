<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index() {
        $user = Auth::user();
        if ($user->role == 'peminjam') {
            $peminjaman = Peminjaman::where('user_id', $user->id)->with('buku')->orderBy('created_at', 'desc')->get();
            $buku = Buku::where('stok', '>', 0)->get();
            return view('peminjaman.index_peminjam', compact('peminjaman', 'buku'));
        } else {
            $peminjaman = Peminjaman::with(['user', 'buku'])->orderBy('created_at', 'desc')->get();
            return view('peminjaman.index_admin', compact('peminjaman'));
        }
    }

    public function store(Request $request) {
        $request->validate([
            'buku_id' => 'required',
            'tanggal_pengembalian' => 'required|date|after_or_equal:today'
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        // Cek stok buku
        if ($buku->stok < 1) {
            return back()->withErrors(['stok' => 'Maaf, stok buku ini sedang habis.']);
        }

        // Kurangi stok buku
        $buku->decrement('stok');

        Peminjaman::create([
            'user_id' => Auth::id(),
            'buku_id' => $request->buku_id,
            'tanggal_peminjaman' => Carbon::now()->toDateString(),
            'tanggal_pengembalian' => $request->tanggal_pengembalian, // Tanggal dipilih user
            'status_peminjaman' => 'dipinjam',
            'denda' => 0
        ]);

        return redirect('/peminjaman')->with('success', 'Buku berhasil dipinjam');
    }

    public function kembalikan($id) {
        $peminjaman = Peminjaman::findOrFail($id);

        // Logika Denda Keterlambatan (Misal: Rp 2.000 per hari terlambat)
        $tgl_kembali_seharusnya = Carbon::parse($peminjaman->tanggal_pengembalian)->startOfDay();
        $tgl_sekarang = Carbon::now()->startOfDay();

        $denda = 0;
        if ($tgl_sekarang->greaterThan($tgl_kembali_seharusnya)) {
            $hari_terlambat = $tgl_kembali_seharusnya->diffInDays($tgl_sekarang);
            $denda = $hari_terlambat * 2000;
        }

        // Update status dan denda
        $peminjaman->update([
            'status_peminjaman' => 'dikembalikan',
            'denda' => $denda
        ]);

        // Tambah kembali stok buku
        $peminjaman->buku->increment('stok');

        return back()->with('success', 'Buku berhasil dikembalikan. Denda: Rp ' . number_format($denda, 0, ',', '.'));
    }
}