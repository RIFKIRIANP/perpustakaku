# PustakaKu - Aplikasi Perpustakaan Digital (Laravel)

Tugas Pengganti UTS - Mata Kuliah Aplikasi Teknologi Online
Program Studi Teknik Informatika, Universitas Komputer Indonesia

## Deskripsi Aplikasi
PustakaKu adalah aplikasi web untuk membantu petugas perpustakaan kampus mengelola
koleksi buku, data anggota, dan transaksi peminjaman. Aplikasi ini menggantikan
pencatatan manual (buku tulis/spreadsheet) yang rawan salah hitung stok dan sulit
dilacak keterlambatannya.

## Fitur Utama
- **Authentication**: login, registrasi, logout, dan "ingat saya" (remember cookie).
- **CRUD 4 tabel**: Kategori, Buku, Anggota, Peminjaman (terhubung ke database MySQL).
- **Relasi Eloquent**: Kategori 1-N Buku, Anggota 1-N Peminjaman, Buku 1-N Peminjaman.
- **Peminjaman & pengembalian**: stok buku berkurang/bertambah otomatis (DB transaction).
- **Validasi form** di server + pesan error per field (data wajib, unik, format email, rentang angka, dsb).
- **Pencarian** buku dan anggota (method GET) serta pagination.
- **Dashboard** ringkasan data dan peringatan peminjaman terlambat.
- **Keamanan dasar**: CSRF token (`@csrf`), password di-hash, output di-escape otomatis oleh Blade,
  middleware `auth`/`guest`, dan **authorization (Gate)**: hanya role `admin` yang dapat menghapus data.

## Teknologi
Laravel 11/12, PHP 8.2+, MySQL, Blade, Bootstrap 5 (CDN), Eloquent ORM.

## Cara Menjalankan
Repository ini berisi file aplikasi yang ditimpakan ke proyek Laravel baru.

```bash
# 1. Buat proyek Laravel baru
composer create-project laravel/laravel pustakaku
cd pustakaku

# 2. Salin isi repository ini (folder app, database, resources, routes)
#    ke dalam proyek tersebut dan timpa file yang sudah ada.

# 3. Siapkan environment
cp .env.example .env
php artisan key:generate
#    Edit .env : DB_CONNECTION=mysql, DB_DATABASE=db_perpustakaan,
#                DB_USERNAME=root, DB_PASSWORD=(sesuai MySQL Anda)
#    Buat database kosong bernama db_perpustakaan lewat phpMyAdmin/MySQL client.

# 4. Migrasi tabel + data awal
php artisan migrate --seed

# 5. Jalankan
php artisan serve
```
Buka http://127.0.0.1:8000

### Akun Demo (dari seeder)
| Role    | Email               | Password    |
|---------|---------------------|-------------|
| Admin   | admin@perpus.test   | password123 |
| Petugas | petugas@perpus.test | password123 |

> File `.env` **tidak** diunggah ke GitHub (sudah masuk `.gitignore` bawaan Laravel).

## Struktur Database
| Tabel       | Kolom Utama                                                            |
|-------------|------------------------------------------------------------------------|
| users       | id, name, email, password, role (admin/petugas)                        |
| kategoris   | id, nama (unik), deskripsi                                             |
| bukus       | id, kategori_id (FK), isbn (unik), judul, penulis, penerbit, tahun_terbit, stok |
| anggotas    | id, nim (unik), nama, email (unik), jurusan, angkatan, no_hp           |
| peminjamans | id, anggota_id (FK), buku_id (FK), tanggal_pinjam, tanggal_jatuh_tempo, tanggal_kembali, status |

## Kaitan dengan Materi Perkuliahan (PHP Native -> Laravel)
| Materi PPT                 | Penerapan di aplikasi                                                   |
|----------------------------|-------------------------------------------------------------------------|
| Form (GET/POST)            | Form POST untuk simpan data, form GET untuk pencarian                   |
| Validasi data form         | `$request->validate()` di setiap controller                             |
| Sanitasi (htmlspecialchars)| `{{ }}` pada Blade otomatis meng-escape output (pencegah XSS)           |
| Session                    | Login memakai session, flash message `session('success')`, regenerate saat login, invalidate saat logout |
| Cookies                    | Checkbox "Ingat saya" (remember cookie)                                 |
| Array                      | Seeder memakai array + foreach, dashboard & form memakai foreach pada array |
| MySQL PDO & prepared stmt  | Eloquent/Query Builder memakai prepared statement (anti SQL Injection), `DB::transaction` |
| CRUD (INSERT/SELECT/UPDATE/DELETE) | `create()`, `paginate()/get()`, `update()`, `delete()`            |
| File konfigurasi koneksi   | Konfigurasi database terpusat di `.env` + `config/database.php`         |

## Anggota Kelompok
| Nama | NIM |
|------|-----|
| RIFKI RIAN PRATAMA | 10124133 |
| DZAKI ANDRA RAMADHAN | 10124121 |
