@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
    <h1 class="h3 fw-bold mb-1">Bikin akun baru</h1>
    <p class="lnf-muted small mb-3">Cuma sebentar, nggak sampai satu menit.</p>

    <form method="POST" action="{{ route('register.store') }}" data-once novalidate>
        @csrf
        <div class="mb-3">
            <label for="nama" class="form-label">Nama lengkap</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required autofocus
                   class="form-control @error('nama') is-invalid @enderror" placeholder="Nama kamu">
            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                   class="form-control @error('email') is-invalid @enderror" placeholder="nama@student.telkomuniversity.ac.id">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="no_kontak" class="form-label">No. kontak</label>
            <input type="tel" id="no_kontak" name="no_kontak" value="{{ old('no_kontak') }}" required
                   class="form-control @error('no_kontak') is-invalid @enderror" placeholder="Nomor WhatsApp yang bisa dihubungi">
            @error('no_kontak')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" required
                   class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Ulangi password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required
                   class="form-control" placeholder="Ketik ulang password">
        </div>
        <button type="submit" class="btn btn-primary w-100">Daftar</button>
    </form>

    <p class="text-center small lnf-muted mt-3 mb-0">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
    </p>
@endsection
