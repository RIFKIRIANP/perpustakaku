<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));

        $anggotas = Anggota::withCount('peminjamans')
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                  ->orWhere('nim', 'like', "%{$cari}%");
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('anggota.index', compact('anggotas', 'cari'));
    }

    public function create()
    {
        return view('anggota.form', ['anggota' => new Anggota()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Anggota::create($this->validated($request));

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(Anggota $anggota)
    {
        return view('anggota.form', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota): RedirectResponse
    {
        $anggota->update($this->validated($request, $anggota));

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil diubah.');
    }

    public function destroy(Anggota $anggota): RedirectResponse
    {
        Gate::authorize('hapus-data');

        if ($anggota->peminjamans()->exists()) {
            return back()->with('error', 'Anggota tidak dapat dihapus karena memiliki riwayat peminjaman.');
        }

        $anggota->delete();

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil dihapus.');
    }

    private function validated(Request $request, ?Anggota $anggota = null): array
    {
        return $request->validate([
            'nim' => ['required', 'digits_between:6,10', Rule::unique('anggotas', 'nim')->ignore($anggota)],
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('anggotas', 'email')->ignore($anggota)],
            'jurusan' => ['required', 'string', 'max:100'],
            'angkatan' => ['required', 'integer', 'between:2000,' . date('Y')],
            'no_hp' => ['nullable', 'regex:/^[0-9+\-\s]{8,20}$/'],
        ]);
    }
}
