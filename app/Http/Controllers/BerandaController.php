<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Beranda + pencarian & filter barang.
 * PIC: Fathahul
 */
class BerandaController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'q'        => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'integer'],
            'jenis'    => ['nullable', 'in:hilang,ditemukan'],
            'lokasi'   => ['nullable', 'string', 'max:150'],
            'dari'     => ['nullable', 'date'],
            'sampai'   => ['nullable', 'date'],
        ]);

        $laporan = Laporan::with(['kategori', 'fotoUtama'])
            ->aktif()
            ->filter($filter)
            ->latest('tanggal')
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        return view('beranda', [
            'laporan'    => $laporan,
            'kategori'   => Kategori::orderBy('id')->get(),
            'filter'     => $filter,
            'adaFilter'  => collect($filter)->filter()->isNotEmpty(),
            'statistik'  => [
                'hilang'       => Laporan::aktif()->where('jenis', 'hilang')->count(),
                'ditemukan'    => Laporan::aktif()->where('jenis', 'ditemukan')->count(),
                'dikembalikan' => Laporan::where('status', 'dikembalikan')->count(),
            ],
        ]);
    }
}
