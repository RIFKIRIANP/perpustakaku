<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $statistik = [
            'Kategori' => Kategori::count(),
            'Buku' => Buku::count(),
            'Anggota' => Anggota::count(),
            'Sedang Dipinjam' => Peminjaman::where('status', 'dipinjam')->count(),
        ];

        $terlambat = Peminjaman::where('status', 'dipinjam')
            ->whereDate('tanggal_jatuh_tempo', '<', now()->toDateString())
            ->count();

        $terbaru = Peminjaman::with(['anggota', 'buku'])->latest()->take(5)->get();

        return view('dashboard', compact('statistik', 'terlambat', 'terbaru'));
    }
}
