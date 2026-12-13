<?php

namespace App\Policies;

use App\Models\Laporan;
use App\Models\Pengguna;

/**
 * Aturan hak akses laporan. Dipanggil lewat $this->authorize() / @can di Blade.
 */
class LaporanPolicy
{
    /** Guest boleh lihat laporan yang sudah aktif/dikembalikan. Laporan "menunggu" hanya untuk pemilik & admin. */
    public function view(?Pengguna $user, Laporan $laporan): bool
    {
        if ($laporan->status !== 'menunggu') {
            return true;
        }

        return $user !== null && ($user->isAdmin() || $laporan->milik($user));
    }

    public function update(Pengguna $user, Laporan $laporan): bool
    {
        return $laporan->milik($user) && $laporan->status !== 'dikembalikan';
    }

    public function tandaiKembali(Pengguna $user, Laporan $laporan): bool
    {
        return $laporan->milik($user) && $laporan->status === 'aktif';
    }

    public function delete(Pengguna $user, Laporan $laporan): bool
    {
        return $user->isAdmin() || $laporan->milik($user);
    }

    /** Klaim hanya untuk laporan aktif milik orang lain, dan bukan admin. */
    public function klaim(Pengguna $user, Laporan $laporan): bool
    {
        return ! $user->isAdmin() && ! $laporan->milik($user) && $laporan->status === 'aktif';
    }
}
