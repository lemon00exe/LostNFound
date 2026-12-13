<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Admin mengelola akun pengguna.
 */
class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $pengguna = Pengguna::withCount('laporan')
            ->when($request->input('q'), fn ($q, $kata) => $q->where(function ($q) use ($kata) {
                $q->where('nama', 'like', "%{$kata}%")->orWhere('email', 'like', "%{$kata}%");
            }))
            ->orderByRaw("role = 'admin' desc")
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pengguna', compact('pengguna'));
    }

    public function destroy(Request $request, Pengguna $pengguna): RedirectResponse
    {
        if ($pengguna->id === $request->user()->id || $pengguna->isAdmin()) {
            return back()->with('error', 'Akun admin tidak bisa dihapus dari sini.');
        }

        DB::transaction(function () use ($pengguna) {
            // hapus satu per satu supaya event "deleting" ikut menghapus file foto
            $pengguna->laporan()->get()->each->delete();
            $pengguna->delete();
        });

        return back()->with('success', "Akun {$pengguna->nama} beserta laporannya dihapus.");
    }
}
