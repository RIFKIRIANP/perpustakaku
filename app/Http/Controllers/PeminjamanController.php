<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $peminjamans = Peminjaman::with(['anggota', 'buku'])
            ->when(in_array($status, ['dipinjam', 'dikembalikan'], true),
                fn ($q) => $q->where('status', $status))
            ->latest('tanggal_pinjam')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('peminjaman.index', compact('peminjamans', 'status'));
    }

    public function create()
    {
        return view('peminjaman.form', [
            'peminjaman' => new Peminjaman(['tanggal_pinjam' => now(), 'tanggal_jatuh_tempo' => now()->addDays(7)]),
            'anggotas' => Anggota::orderBy('nama')->get(),
            'bukus' => Buku::where('stok', '>', 0)->orderBy('judul')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'anggota_id' => ['required', 'exists:anggotas,id'],
            'buku_id' => ['required', 'exists:bukus,id'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_jatuh_tempo' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
        ]);

        // Transaksi: simpan peminjaman + kurangi stok harus berhasil bersamaan
        DB::transaction(function () use ($data) {
            $buku = Buku::lockForUpdate()->findOrFail($data['buku_id']);

            if ($buku->stok < 1) {
                throw ValidationException::withMessages(['buku_id' => 'Stok buku ini sedang habis.']);
            }

            Peminjaman::create($data + ['status' => 'dipinjam']);
            $buku->decrement('stok');
        });

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function edit(Peminjaman $peminjaman)
    {
        return view('peminjaman.form', [
            'peminjaman' => $peminjaman,
            'anggotas' => Anggota::orderBy('nama')->get(),
            'bukus' => Buku::where('id', $peminjaman->buku_id)->get(), // buku tidak dapat diganti
        ]);
    }

    public function update(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        $data = $request->validate([
            'anggota_id' => ['required', 'exists:anggotas,id'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_jatuh_tempo' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
        ]);

        $peminjaman->update($data);

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil diubah.');
    }

    public function kembalikan(Peminjaman $peminjaman): RedirectResponse
    {
        if ($peminjaman->status === 'dikembalikan') {
            return back()->with('error', 'Buku ini sudah dikembalikan sebelumnya.');
        }

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->update([
                'status' => 'dikembalikan',
                'tanggal_kembali' => now()->toDateString(),
            ]);
            $peminjaman->buku()->increment('stok');
        });

        return back()->with('success', 'Buku berhasil dikembalikan.');
    }

    public function destroy(Peminjaman $peminjaman): RedirectResponse
    {
        Gate::authorize('hapus-data');

        DB::transaction(function () use ($peminjaman) {
            // Jika masih dipinjam, stok dikembalikan sebelum data dihapus
            if ($peminjaman->status === 'dipinjam') {
                $peminjaman->buku()->increment('stok');
            }
            $peminjaman->delete();
        });

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus.');
    }
}
