<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Laporan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Admin: memeriksa, memvalidasi, memperbarui status, dan menghapus laporan.
 */
class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->only(['q', 'kategori', 'jenis', 'lokasi', 'dari', 'sampai']);
        $status = $request->input('status');

        $laporan = Laporan::with(['pelapor', 'kategori'])
            ->filter($filter)
            ->when(in_array($status, Laporan::STATUS, true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.laporan', [
            'laporan'  => $laporan,
            'kategori' => Kategori::orderBy('id')->get(),
        ]);
    }

    /** Validasi laporan oleh admin -> status aktif (tampil di beranda) */
    public function setujui(Laporan $laporan): RedirectResponse
    {
        if ($laporan->status !== 'menunggu') {
            return back()->with('error', 'Laporan ini sudah tidak berstatus menunggu.');
        }

        $laporan->update(['status' => 'aktif']);

        return back()->with('success', "Laporan \"{$laporan->nama_barang}\" disetujui dan tampil di beranda.");
    }

    public function updateStatus(Request $request, Laporan $laporan): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', Laporan::STATUS)],
        ]);

        $laporan->update($data);

        return back()->with('success', 'Status laporan diperbarui.');
    }

    /** Hapus laporan tidak sesuai */
    public function destroy(Laporan $laporan): RedirectResponse
    {
        $laporan->delete();

        return back()->with('success', 'Laporan dihapus.');
    }
}
