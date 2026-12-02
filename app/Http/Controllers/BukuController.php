<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        // Pencarian lewat query string (setara metode GET pada materi Form)
        $cari = trim((string) $request->query('cari', ''));

        $bukus = Buku::with('kategori')
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                  ->orWhere('penulis', 'like', "%{$cari}%")
                  ->orWhere('isbn', 'like', "%{$cari}%");
            })
            ->orderBy('judul')
            ->paginate(10)
            ->withQueryString();

        return view('buku.index', compact('bukus', 'cari'));
    }

    public function create()
    {
        return view('buku.form', [
            'buku' => new Buku(),
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Buku::create($this->validated($request));

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        return view('buku.form', [
            'buku' => $buku,
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Buku $buku): RedirectResponse
    {
        $buku->update($this->validated($request, $buku));

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diubah.');
    }

    public function destroy(Buku $buku): RedirectResponse
    {
        Gate::authorize('hapus-data');

        if ($buku->peminjamans()->exists()) {
            return back()->with('error', 'Buku tidak dapat dihapus karena memiliki riwayat peminjaman.');
        }

        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }

    private function validated(Request $request, ?Buku $buku = null): array
    {
        return $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'isbn' => ['required', 'string', 'max:20', Rule::unique('bukus', 'isbn')->ignore($buku)],
            'judul' => ['required', 'string', 'max:150'],
            'penulis' => ['required', 'string', 'max:100'],
            'penerbit' => ['required', 'string', 'max:100'],
            'tahun_terbit' => ['required', 'integer', 'between:1900,' . date('Y')],
            'stok' => ['required', 'integer', 'min:0'],
        ]);
    }
}
