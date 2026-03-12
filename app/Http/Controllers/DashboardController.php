<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UlasanBuku;

class DashboardController extends Controller
{
    public function index() {
        $user = Auth::user();

        // Jika yang login adalah admin atau petugas, ambil semua data ulasan terbaru
        if ($user->role == 'administrator' || $user->role == 'petugas') {
            // Mengambil data ulasan beserta data user dan buku yang berelasi, diurutkan dari yang terbaru
            $ulasan = UlasanBuku::with(['user', 'buku'])->latest()->get();

            return view('dashboard', compact('user', 'ulasan'));
        }

        // Jika yang login hanya peminjam, tampilkan dashboard biasa tanpa tabel ulasan admin
        return view('dashboard', compact('user'));
    }
}