<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Klaim;
use App\Models\Laporan;
use App\Models\Pengguna;
use Illuminate\View\View;

/**
 * Dashboard admin: ringkasan + laporan menunggu pemeriksaan + klaim masuk.
 * PIC: Hafidh
 */
class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'statistik' => [
                'menunggu'     => Laporan::where('status', 'menunggu')->count(),
                'aktif'        => Laporan::where('status', 'aktif')->count(),
                'dikembalikan' => Laporan::where('status', 'dikembalikan')->count(),
                'klaim'        => Klaim::where('status', 'menunggu')->count(),
                'pengguna'     => Pengguna::where('role', 'user')->count(),
            ],
            'menunggu' => Laporan::with(['pelapor', 'kategori'])
                ->where('status', 'menunggu')
                ->oldest()
                ->get(),
            'klaim' => Klaim::with(['laporan.pelapor', 'pengaju'])
                ->where('status', 'menunggu')
                ->oldest()
                ->get(),
        ]);
    }
}
