<?php

namespace App\Http\Controllers;

use App\Http\Requests\LaporanRequest;
use App\Models\Foto;
use App\Models\Kategori;
use App\Models\Laporan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * CRUD laporan barang hilang / ditemukan milik user.
 * PIC: Farees (lapor hilang & temuan), Farhan (detail & pengelolaan laporan)
 */
class LaporanController extends Controller
{
    /** Form lapor barang. $jenis = hilang | ditemukan (dibatasi di routes) */
    public function create(string $jenis): View
    {
        return view('laporan.create', [
            'laporan'  => new Laporan(['jenis' => $jenis]),
            'kategori' => Kategori::orderBy('id')->get(),
        ]);
    }

    public function store(LaporanRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $laporan = $request->user()->laporan()->create(
                $request->safe()->except('foto') + ['status' => 'menunggu']
            );

            $this->simpanFoto($request, $laporan);
        });

        return redirect()->route('laporan.saya')
            ->with('success', 'Laporan terkirim! Admin akan mengecek dulu sebelum tampil di beranda.');
    }

    /** Detail barang. Kontak pelapor hanya dikirim ke view kalau sudah login. */
    public function show(Request $request, Laporan $laporan): View
    {
        $this->authorize('view', $laporan);

        $laporan->load(['kategori', 'pelapor', 'foto']);

        return view('laporan.show', [
            'laporan'    => $laporan,
            'klaimSaya'  => $request->user()
                ? $laporan->klaim()->where('id_pengguna', $request->user()->id)->first()
                : null,
        ]);
    }

    /** Laporan saya (dashboard user) */
    public function saya(Request $request): View
    {
        $user = $request->user();

        return view('laporan.saya', [
            'laporan' => $user->laporan()->with('kategori')->latest()->get(),
            'klaim'   => $user->klaim()->with('laporan')->latest()->get(),
        ]);
    }

    public function edit(Laporan $laporan): View
    {
        $this->authorize('update', $laporan);

        return view('laporan.edit', [
            'laporan'  => $laporan->load('fotoUtama'),
            'kategori' => Kategori::orderBy('id')->get(),
        ]);
    }

    public function update(LaporanRequest $request, Laporan $laporan): RedirectResponse
    {
        $this->authorize('update', $laporan);

        DB::transaction(function () use ($request, $laporan) {
            // Setelah diedit, laporan dicek ulang admin
            $laporan->update($request->safe()->except('foto') + ['status' => 'menunggu']);

            if ($request->hasFile('foto')) {
                foreach ($laporan->foto as $lama) {
                    Storage::disk('public')->delete($lama->nama_file);
                    $lama->delete();
                }
                $this->simpanFoto($request, $laporan);
            }
        });

        return redirect()->route('laporan.saya')
            ->with('success', 'Laporan diperbarui dan akan dicek ulang oleh admin.');
    }

    /** Pengelolaan status: tandai barang sudah kembali */
    public function tandaiKembali(Laporan $laporan): RedirectResponse
    {
        $this->authorize('tandaiKembali', $laporan);

        $laporan->update(['status' => 'dikembalikan']);

        return back()->with('success', 'Mantap! Laporan ditandai sudah dikembalikan.');
    }

    public function destroy(Laporan $laporan): RedirectResponse
    {
        $this->authorize('delete', $laporan);

        $laporan->delete();

        return back()->with('success', 'Laporan dihapus.');
    }

    private function simpanFoto(Request $request, Laporan $laporan): void
    {
        if (! $request->hasFile('foto')) {
            return;
        }

        // Nama file di-random oleh Laravel (hashName) -> aman dari nama berbahaya
        $path = $request->file('foto')->store('laporan', 'public');

        Foto::create(['id_laporan' => $laporan->id, 'nama_file' => $path]);
    }
}
