<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ----- Akun login (password di-hash otomatis oleh cast 'hashed') -----
        User::create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@perpus.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);
        User::create([
            'name' => 'Petugas Perpustakaan',
            'email' => 'petugas@perpus.test',
            'password' => 'password123',
            'role' => 'petugas',
        ]);

        // ----- Data awal memakai array (materi Array) -----
        $daftarKategori = ['Pemrograman', 'Jaringan', 'Basis Data', 'Kecerdasan Buatan'];

        $kategoriId = [];
        foreach ($daftarKategori as $nama) {
            $kategoriId[$nama] = Kategori::create([
                'nama' => $nama,
                'deskripsi' => "Koleksi buku bertema {$nama}.",
            ])->id;
        }

        $daftarBuku = [
            ['Pemrograman', '9786020000011', 'Belajar PHP dan MySQL', 'Budi Raharjo', 'Informatika', 2022, 5],
            ['Pemrograman', '9786020000028', 'Dasar-dasar Laravel', 'Andi Wijaya', 'Informatika', 2023, 4],
            ['Jaringan', '9786020000035', 'Jaringan Komputer', 'Rina Marlina', 'Andi Offset', 2020, 3],
            ['Basis Data', '9786020000042', 'Sistem Basis Data', 'Sari Dewi', 'Graha Ilmu', 2021, 6],
            ['Kecerdasan Buatan', '9786020000059', 'Pengantar Kecerdasan Buatan', 'Donny Pratama', 'Erlangga', 2024, 2],
        ];

        foreach ($daftarBuku as [$kategori, $isbn, $judul, $penulis, $penerbit, $tahun, $stok]) {
            Buku::create([
                'kategori_id' => $kategoriId[$kategori],
                'isbn' => $isbn,
                'judul' => $judul,
                'penulis' => $penulis,
                'penerbit' => $penerbit,
                'tahun_terbit' => $tahun,
                'stok' => $stok,
            ]);
        }

        $daftarAnggota = [
            ['10123001', 'Budi Santoso', 'budi@email.com', 'Teknik Informatika', 2023],
            ['10123002', 'Sari Dewi', 'sari@email.com', 'Teknik Informatika', 2023],
            ['10123003', 'Andi Pratama', 'andi@email.com', 'Sistem Informasi', 2022],
        ];

        foreach ($daftarAnggota as [$nim, $nama, $email, $jurusan, $angkatan]) {
            Anggota::create(compact('nim', 'nama', 'email', 'jurusan', 'angkatan'));
        }
    }
}
