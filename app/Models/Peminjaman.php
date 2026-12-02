<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';

    protected $fillable = [
        'anggota_id', 'buku_id', 'tanggal_pinjam',
        'tanggal_jatuh_tempo', 'tanggal_kembali', 'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pinjam' => 'date',
            'tanggal_jatuh_tempo' => 'date',
            'tanggal_kembali' => 'date',
        ];
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }

    public function terlambat(): bool
    {
        return $this->status === 'dipinjam' && $this->tanggal_jatuh_tempo->isPast()
            && ! $this->tanggal_jatuh_tempo->isToday();
    }
}
