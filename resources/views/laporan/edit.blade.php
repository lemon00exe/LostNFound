@extends('layouts.app')

@section('title', 'Edit laporan')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <a href="{{ route('laporan.saya') }}" class="small text-decoration-none d-inline-block mb-3">
                <i class="bi bi-arrow-left"></i> Kembali ke laporan saya
            </a>
            <div class="lnf-card p-4 p-md-5">
                <h1 class="h3 fw-bold mb-1">Edit laporan</h1>
                <p class="lnf-muted small mb-4">Perubahan akan dicek ulang oleh admin sebelum tampil lagi di beranda.</p>

                <form method="POST" action="{{ route('laporan.update', $laporan) }}" enctype="multipart/form-data" data-once novalidate>
                    @csrf
                    @method('PUT')
                    @include('laporan._form')

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1 py-2">Simpan perubahan</button>
                        <a href="{{ route('laporan.saya') }}" class="btn btn-outline-secondary py-2">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
