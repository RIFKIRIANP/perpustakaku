<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Struktur kolom mengikuti tabel `mahasiswa` pada materi PDO
        // (nim, nama, email, jurusan, angkatan), ditambah no_hp.
        Schema::create('anggotas', function (Blueprint $table) {
            $table->id();
            $table->string('nim', 10)->unique();
            $table->string('nama', 100);
            $table->string('email', 100)->unique();
            $table->string('jurusan', 100);
            $table->year('angkatan');
            $table->string('no_hp', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggotas');
    }
};
