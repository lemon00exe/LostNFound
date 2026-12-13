@extends('layouts.app')

@section('title', 'Lapor barang')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="lnf-card p-4 p-md-5">
                <h1 class="h3 fw-bold mb-1">Lapor barang</h1>
                <p class="lnf-muted small mb-4">Ceritakan sedetail mungkin biar gampang dikenali pemiliknya.</p>

                <form method="POST" action="{{ route('laporan.store') }}" enctype="multipart/form-data" data-once novalidate>
                    @csrf
                    @include('laporan._form')

                    <button type="submit" class="btn btn-primary w-100 py-2">Kirim laporan</button>
                    <p class="text-center small lnf-muted mt-3 mb-0">
                        Laporanmu dicek admin dulu sebelum tampil di beranda.
                    </p>
                </form>
            </div>
        </div>
    </div>
@endsection
