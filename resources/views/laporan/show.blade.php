@extends('layouts.app')

@section('title', $laporan->nama_barang)

@section('content')
    <a href="{{ route('beranda') }}" class="small text-decoration-none d-inline-block mb-3">
        <i class="bi bi-arrow-left"></i> Kembali ke beranda
    </a>

    <div class="row g-4">
        {{-- Foto barang --}}
        <div class="col-lg-6">
            <div class="detail-foto">
                @if ($laporan->foto_url)
                    <img src="{{ $laporan->foto_url }}" alt="Foto {{ $laporan->nama_barang }}">
                @else
                    <div class="text-center p-4">
                        <i class="bi bi-image fs-1 d-block mb-2"></i>
                        <span>Foto {{ strtolower($laporan->kategori->nama_kategori) }}</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Detail & kontak pelapor --}}
        <div class="col-lg-6">
            <div class="d-flex align-items-center gap-2 mb-2">
                <x-badge :value="$laporan->jenis" />
                <x-badge :value="$laporan->status" />
            </div>

            <h1 class="h2 fw-bold mb-3">{{ $laporan->nama_barang }}</h1>

            <dl class="row detail-meta small mb-3">
                <dt class="col-4 col-sm-3">Kategori</dt>
                <dd class="col-8 col-sm-9">{{ $laporan->kategori->nama_kategori }}</dd>

                <dt class="col-4 col-sm-3">Lokasi</dt>
                <dd class="col-8 col-sm-9">{{ $laporan->lokasi }}</dd>

                <dt class="col-4 col-sm-3">Tanggal</dt>
                <dd class="col-8 col-sm-9">{{ $laporan->tanggal->translatedFormat('j M Y') }}</dd>

                <dt class="col-4 col-sm-3">Status</dt>
                <dd class="col-8 col-sm-9">
                    @switch($laporan->status)
                        @case('menunggu') Menunggu pemeriksaan admin @break
                        @case('aktif') Aktif, menunggu pemilik / penemu @break
                        @case('dikembalikan') Sudah dikembalikan @break
                    @endswitch
                </dd>
            </dl>

            @if ($laporan->deskripsi)
                <p class="mb-4" style="white-space: pre-line;">{{ $laporan->deskripsi }}</p>
            @endif

            {{-- Kotak kontak pelapor (dilindungi: hanya terlihat setelah login) --}}
            <div class="lnf-card p-3 p-md-4 mb-3">
                <div class="small lnf-muted mb-1">
                    {{ $laporan->jenis === 'ditemukan' ? 'Ditemukan oleh' : 'Dilaporkan oleh' }}
                </div>

                @auth
                    <div class="fw-bold">{{ $laporan->pelapor->nama }}</div>
                    <div class="small lnf-muted mb-3">{{ $laporan->pelapor->no_kontak ?: 'Nomor kontak belum diisi' }}</div>

                    @if ($laporan->pelapor->no_whatsapp)
                        @php
                            $teksWa = urlencode("Halo {$laporan->pelapor->nama}, saya lihat laporan \"{$laporan->nama_barang}\" di Lost & Found Telkom University.");
                        @endphp
                        <a href="https://wa.me/{{ $laporan->pelapor->no_whatsapp }}?text={{ $teksWa }}"
                           target="_blank" rel="noopener" class="btn btn-primary btn-sm">
                            <i class="bi bi-whatsapp me-1"></i> Hubungi lewat WhatsApp
                        </a>
                    @endif
                    <div class="small lnf-muted mt-2">Kontak pelapor hanya terlihat setelah kamu masuk.</div>
                @else
                    <div class="fw-semibold mb-2">Kontak pelapor disembunyikan</div>
                    <p class="small lnf-muted mb-3">Masuk dulu untuk melihat nama, nomor kontak pelapor, dan mengajukan klaim barang.</p>
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Masuk untuk lihat kontak</a>
                @endauth
            </div>

            {{-- Pengajuan klaim barang (khusus user login, bukan pemilik, laporan aktif) --}}
            @can('klaim', $laporan)
                <div class="lnf-card p-3 p-md-4">
                    <h2 class="h6 fw-bold mb-1">
                        {{ $laporan->jenis === 'ditemukan' ? 'Ini barangmu? Ajukan klaim' : 'Kamu menemukan barang ini?' }}
                    </h2>

                    @if ($klaimSaya)
                        <p class="small lnf-muted mb-2">Kamu sudah mengajukan klaim untuk laporan ini.</p>
                        <div class="d-flex align-items-center gap-2">
                            <span class="small">Status klaim:</span>
                            <x-badge :value="$klaimSaya->status" />
                        </div>
                    @else
                        <p class="small lnf-muted mb-3">
                            Tulis ciri khusus / bukti kepemilikan agar admin bisa memverifikasi sebelum pengembalian.
                        </p>
                        <form method="POST" action="{{ route('klaim.store', $laporan) }}" data-once>
                            @csrf
                            <div class="mb-2">
                                <textarea name="pesan" rows="3" required minlength="10" maxlength="1000"
                                          class="form-control form-control-sm @error('pesan') is-invalid @enderror"
                                          placeholder="Contoh: Di dalam dompet ada KTM a.n. saya dan stiker warna biru...">{{ old('pesan') }}</textarea>
                                @error('pesan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button type="submit" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-hand-index-thumb me-1"></i> Kirim pengajuan klaim
                            </button>
                        </form>
                    @endif
                </div>
            @endcan
        </div>
    </div>
@endsection
