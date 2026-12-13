<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Klaim;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

/**
 * Admin memverifikasi pengajuan klaim.
 * Disetujui -> laporan jadi "dikembalikan", klaim lain untuk barang yang sama otomatis ditolak.
 */
class KlaimController extends Controller
{
    public function setujui(Klaim $klaim): RedirectResponse
    {
        if ($klaim->status !== 'menunggu') {
            return back()->with('error', 'Klaim ini sudah diproses.');
        }

        DB::transaction(function () use ($klaim) {
            $klaim->update(['status' => 'disetujui']);
            $klaim->laporan->update(['status' => 'dikembalikan']);

            Klaim::where('id_laporan', $klaim->id_laporan)
                ->where('id', '!=', $klaim->id)
                ->where('status', 'menunggu')
                ->update(['status' => 'ditolak']);
        });

        return back()->with('success', 'Klaim disetujui. Barang ditandai sudah dikembalikan.');
    }

    public function tolak(Klaim $klaim): RedirectResponse
    {
        if ($klaim->status !== 'menunggu') {
            return back()->with('error', 'Klaim ini sudah diproses.');
        }

        $klaim->update(['status' => 'ditolak']);

        return back()->with('success', 'Klaim ditolak.');
    }
}
