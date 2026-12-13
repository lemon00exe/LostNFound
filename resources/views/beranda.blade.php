@extends('layouts.app')

@section('title', 'Cari barang')

@section('content')
    {{-- Hero + pencarian --}}
    <section class="hero mb-4">
        <div class="row align-items-end g-4">
            <div class="col-lg-7">
                <h1 class="display-6 mb-2">Barangmu hilang? Mungkin sudah ada yang nemuin.</h1>
                <p class="lnf-muted mb-3">Cari di sini, atau bantu balikin barang yang kamu temuin di kampus.</p>

                <form method="GET" action="{{ route('beranda') }}" class="search-box d-flex gap-2" role="search">
                    @foreach (['kategori', 'jenis', 'lokasi', 'dari', 'sampai'] as $f)
                        @if (!empty($filter[$f]))<input type="hidden" name="{{ $f }}" value="{{ $filter[$f] }}">@endif
                    @endforeach
                    <input type="search" name="q" class="form-control" value="{{ $filter['q'] ?? '' }}"
                           placeholder="Cari dompet, kunci, KTM, atau barang lainnya..." aria-label="Kata kunci">
                    <button class="btn btn-primary px-4">Cari</button>
                </form>
            </div>
            <div class="col-lg-5">
                <div class="row g-2 text-center">
                    <div class="col-4"><div class="lnf-card p-2"><div class="fw-bold fs-4">{{ $statistik['hilang'] }}</div><div class="small lnf-muted">Hilang</div></div></div>
                    <div class="col-4"><div class="lnf-card p-2"><div class="fw-bold fs-4">{{ $statistik['ditemukan'] }}</div><div class="small lnf-muted">Ditemukan</div></div></div>
                    <div class="col-4"><div class="lnf-card p-2"><div class="fw-bold fs-4">{{ $statistik['dikembalikan'] }}</div><div class="small lnf-muted">Kembali</div></div></div>
                </div>
            </div>
        </div>
    </section>

    {{-- Chip kategori --}}
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('beranda', \Illuminate\Support\Arr::except($filter, 'kategori')) }}"
           class="chip {{ empty($filter['kategori']) ? 'active' : '' }}">Semua</a>
        @foreach ($kategori as $k)
            <a href="{{ route('beranda', array_merge($filter, ['kategori' => $k->id])) }}"
               class="chip {{ ($filter['kategori'] ?? null) == $k->id ? 'active' : '' }}">{{ $k->nama_kategori }}</a>
        @endforeach
        <button class="chip ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#filterLanjut"
                aria-expanded="{{ $adaFilter ? 'true' : 'false' }}">
            <i class="bi bi-sliders"></i> Filter
        </button>
    </div>

    {{-- Filter lanjutan: jenis, lokasi, tanggal --}}
    <div class="collapse {{ !empty($filter['jenis']) || !empty($filter['lokasi']) || !empty($filter['dari']) || !empty($filter['sampai']) ? 'show' : '' }}" id="filterLanjut">
        <form method="GET" action="{{ route('beranda') }}" class="lnf-card p-3 mb-4">
            <input type="hidden" name="q" value="{{ $filter['q'] ?? '' }}">
            <div class="row g-2 align-items-end">
                <div class="col-6 col-md-2">
                    <label class="form-label small">Jenis</label>
                    <select name="jenis" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        <option value="hilang" @selected(($filter['jenis'] ?? '') === 'hilang')>Hilang</option>
                        <option value="ditemukan" @selected(($filter['jenis'] ?? '') === 'ditemukan')>Ditemukan</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small">Kategori</label>
                    <select name="kategori" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach ($kategori as $k)
                            <option value="{{ $k->id }}" @selected(($filter['kategori'] ?? null) == $k->id)>{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label small">Lokasi</label>
                    <input type="text" name="lokasi" class="form-control form-control-sm" value="{{ $filter['lokasi'] ?? '' }}" placeholder="mis. Perpustakaan">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small">Dari tanggal</label>
                    <input type="date" name="dari" class="form-control form-control-sm" value="{{ $filter['dari'] ?? '' }}">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small">Sampai</label>
                    <input type="date" name="sampai" class="form-control form-control-sm" value="{{ $filter['sampai'] ?? '' }}">
                </div>
                <div class="col-12 col-md-1 d-grid">
                    <button class="btn btn-primary btn-sm">Terapkan</button>
                </div>
            </div>
            @if ($adaFilter)
                <a href="{{ route('beranda') }}" class="small d-inline-block mt-2"><i class="bi bi-x-circle"></i> Reset semua filter</a>
            @endif
        </form>
    </div>

    {{-- Daftar barang --}}
    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <h2 class="h5 fw-bold mb-0">{{ $adaFilter ? 'Hasil pencarian' : 'Barang terbaru' }}</h2>
            <small class="lnf-muted">
                {{ $adaFilter ? $laporan->total() . ' laporan cocok' : 'Laporan yang sudah dicek admin dan siap dilihat.' }}
            </small>
        </div>
    </div>

    @if ($laporan->isEmpty())
        <div class="lnf-card p-5 text-center">
            <i class="bi bi-search fs-1 lnf-muted"></i>
            <p class="mt-2 mb-1 fw-semibold">Laporan tidak ditemukan.</p>
            <p class="lnf-muted small mb-3">Coba kata kunci lain, atau buat laporan supaya orang lain bisa bantu.</p>
            <a href="{{ route('laporan.create', 'hilang') }}" class="btn btn-primary btn-sm">Lapor barang hilang</a>
        </div>
    @else
        <div class="row g-3 g-md-4">
            @foreach ($laporan as $item)
                <div class="col-12 col-sm-6 col-lg-4">
                    <x-item-card :laporan="$item" :index="$loop->index" />
                </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $laporan->links() }}</div>
    @endif
@endsection
