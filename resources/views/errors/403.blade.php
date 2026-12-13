@extends('layouts.app')

@section('title', 'Akses ditolak')

@section('content')
    <div class="lnf-card p-5 text-center mx-auto" style="max-width: 520px;">
        <div class="display-5 fw-bold mb-2">403</div>
        <h1 class="h4 fw-bold mb-2">Akses ditolak</h1>
        <p class="lnf-muted small mb-4">
            {{ $exception->getMessage() ?: 'Kamu tidak memiliki hak akses untuk membuka halaman ini.' }}
        </p>
        <a href="{{ route('beranda') }}" class="btn btn-primary btn-sm">Kembali ke beranda</a>
    </div>
@endsection
