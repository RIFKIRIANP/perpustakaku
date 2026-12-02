@extends('layouts.app')
@section('title', $anggota->exists ? 'Ubah Anggota' : 'Tambah Anggota')

@section('content')
<h3 class="mb-3">{{ $anggota->exists ? 'Ubah' : 'Tambah' }} Anggota</h3>

<div class="card shadow-sm"><div class="card-body">
    <form method="POST" action="{{ $anggota->exists ? route('anggota.update', $anggota) : route('anggota.store') }}">
        @csrf
        @if ($anggota->exists) @method('PUT') @endif

        <div class="row g-3">
            @php
                $fields = [
                    ['nim', 'NIM', 'text'],
                    ['nama', 'Nama Lengkap', 'text'],
                    ['email', 'Email', 'email'],
                    ['jurusan', 'Jurusan', 'text'],
                    ['angkatan', 'Angkatan', 'number'],
                    ['no_hp', 'No. HP (opsional)', 'text'],
                ];
            @endphp
            @foreach ($fields as [$name, $label, $type])
                <div class="col-md-6">
                    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
                    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
                           value="{{ old($name, $anggota->$name) }}"
                           class="form-control @error($name) is-invalid @enderror">
                    @error($name) <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div></div>
@endsection
