<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * User mengajukan klaim atas laporan yang aktif ("ini barang saya" /
 * "saya yang menemukan"). Verifikasi dilakukan admin.
 */
class KlaimController extends Controller
{
    public function store(Request $request, Laporan $laporan): RedirectResponse
    {
        $this->authorize('klaim', $laporan);

        $data = $request->validate([
            'pesan' => ['required', 'string', 'min:10', 'max:1000'],
        ], [], ['pesan' => 'bukti / keterangan']);

        $sudahAda = $laporan->klaim()->where('id_pengguna', $request->user()->id)->exists();
        if ($sudahAda) {
            return back()->with('error', 'Kamu sudah pernah mengajukan klaim untuk barang ini.');
        }

        $laporan->klaim()->create([
            'id_pengguna' => $request->user()->id,
            'pesan'       => $data['pesan'],
        ]);

        return back()->with('success', 'Pengajuan klaim terkirim. Admin akan menghubungi pelapor untuk verifikasi.');
    }
}
