<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Laporan extends Model
{
    use HasFactory;

    public const JENIS = ['hilang', 'ditemukan'];
    public const STATUS = ['menunggu', 'aktif', 'dikembalikan'];

    protected $table = 'laporan';

    protected $fillable = [
        'id_pengguna',
        'id_kategori',
        'jenis',
        'nama_barang',
        'deskripsi',
        'lokasi',
        'tanggal',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    protected static function booted(): void
    {
        // Hapus file foto dari storage saat laporan dihapus
        static::deleting(function (Laporan $laporan) {
            foreach ($laporan->foto as $foto) {
                Storage::disk('public')->delete($foto->nama_file);
            }
        });
    }

    /* ---------- Relasi ---------- */

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function foto(): HasMany
    {
        return $this->hasMany(Foto::class, 'id_laporan');
    }

    public function fotoUtama(): HasOne
    {
        return $this->hasOne(Foto::class, 'id_laporan')->oldestOfMany();
    }

    public function klaim(): HasMany
    {
        return $this->hasMany(Klaim::class, 'id_laporan');
    }

    /* ---------- Query scope ---------- */

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', 'aktif');
    }

    /**
     * Pencarian & filter: nama barang (q), kategori, jenis, lokasi, tanggal.
     */
    public function scopeFilter(Builder $query, array $filter): Builder
    {
        return $query
            ->when($filter['q'] ?? null, fn ($q, $kata) => $q->where(function ($q) use ($kata) {
                $q->where('nama_barang', 'like', "%{$kata}%")
                  ->orWhere('deskripsi', 'like', "%{$kata}%");
            }))
            ->when($filter['kategori'] ?? null, fn ($q, $id) => $q->where('id_kategori', $id))
            ->when($filter['jenis'] ?? null, fn ($q, $jenis) => $q->where('jenis', $jenis))
            ->when($filter['lokasi'] ?? null, fn ($q, $lokasi) => $q->where('lokasi', 'like', "%{$lokasi}%"))
            ->when($filter['dari'] ?? null, fn ($q, $tgl) => $q->whereDate('tanggal', '>=', $tgl))
            ->when($filter['sampai'] ?? null, fn ($q, $tgl) => $q->whereDate('tanggal', '<=', $tgl));
    }

    /* ---------- Helper ---------- */

    public function getFotoUrlAttribute(): ?string
    {
        return $this->fotoUtama ? Storage::url($this->fotoUtama->nama_file) : null;
    }

    public function milik(?Pengguna $pengguna): bool
    {
        return $pengguna !== null && $pengguna->id === $this->id_pengguna;
    }
}
