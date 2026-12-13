<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_USER = 'user';
    public const ROLE_ADMIN = 'admin';

    protected $table = 'pengguna';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_kontak',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'id_pengguna');
    }

    public function klaim(): HasMany
    {
        return $this->hasMany(Klaim::class, 'id_pengguna');
    }

    /** Nomor WhatsApp format internasional (08xx -> 628xx) untuk link wa.me */
    public function getNoWhatsappAttribute(): ?string
    {
        if (! $this->no_kontak) {
            return null;
        }

        $nomor = preg_replace('/\D/', '', $this->no_kontak);

        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }

        return $nomor;
    }
}
