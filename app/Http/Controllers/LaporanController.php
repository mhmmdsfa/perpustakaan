<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request) {
        $query = Peminjaman::with(['user', 'buku']);

        // Logika Filter Laporan
        if ($request->filter == 'harian') {
            $query->whereDate('tanggal_peminjaman', Carbon::today());
        } elseif ($request->filter == 'mingguan') {
            $query->whereBetween('tanggal_peminjaman', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
        } elseif ($request->filter == 'bulanan') {
            $query->whereMonth('tanggal_peminjaman', Carbon::now()->month)
                  ->whereYear('tanggal_peminjaman', Carbon::now()->year);
        }

        $laporan = $query->orderBy('created_at', 'desc')->get();
        $filter_aktif = $request->filter ?? 'semua';

        return view('laporan.index', compact('laporan', 'filter_aktif'));
    }
}