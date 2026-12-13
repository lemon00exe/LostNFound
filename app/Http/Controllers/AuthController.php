<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Registrasi, login (dengan seleksi role), dan logout.
 * PIC: Zahra
 */
class AuthController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        // role selalu "user" saat registrasi; admin hanya dibuat lewat seeder/DB
        Pengguna::create($request->validated());

        return redirect()->route('login')
            ->with('success', 'Akun berhasil dibuat. Silakan masuk.');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $kredensial = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($kredensial, $request->boolean('ingat'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        // Seleksi role: admin -> dashboard admin, user -> laporan saya (dashboard user)
        $tujuan = $request->user()->isAdmin()
            ? route('admin.dashboard')
            : route('laporan.saya');

        return redirect()->intended($tujuan)
            ->with('success', 'Halo, ' . $request->user()->nama . '!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')->with('success', 'Kamu sudah keluar.');
    }
}
