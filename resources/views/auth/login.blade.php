@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <h1 class="h3 fw-bold mb-1">Masuk dulu, yuk</h1>
    <p class="lnf-muted small mb-3">Biar bisa lapor dan lihat kontak pelapor.</p>

    <form method="POST" action="{{ route('login.store') }}" data-once novalidate>
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autofocus required
                   class="form-control @error('email') is-invalid @enderror" placeholder="nama@student.telkomuniversity.ac.id">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" required
                   class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password kamu">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="ingat" id="ingat" value="1">
            <label class="form-check-label small" for="ingat">Ingat saya</label>
        </div>
        <button type="submit" class="btn btn-primary w-100">Masuk</button>
    </form>

    <p class="text-center small lnf-muted mt-3 mb-0">
        Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
    </p>
@endsection
