@extends('layouts.app')

@section('title', 'Dashboard admin')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Dashboard admin</h1>
            <p class="lnf-muted small mb-0">Cek laporan yang masuk sebelum tampil di beranda, dan verifikasi pengajuan klaim.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-card-list me-1"></i> Semua laporan
            </a>
            <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-people me-1"></i> Akun pengguna ({{ $statistik['pengguna'] }})
            </a>
        </div>
    </div>

    {{-- Kartu statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="lnf-card lnf-stat p-3">
                <div class="small lnf-muted mb-1">Menunggu dicek</div>
                <div class="angka">{{ $statistik['menunggu'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="lnf-card lnf-stat p-3">
                <div class="small lnf-muted mb-1">Laporan aktif</div>
                <div class="angka">{{ $statistik['aktif'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="lnf-card lnf-stat p-3">
                <div class="small lnf-muted mb-1">Sudah dikembalikan</div>
                <div class="angka">{{ $statistik['dikembalikan'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="lnf-card lnf-stat p-3">
                <div class="small lnf-muted mb-1">Klaim menunggu</div>
                <div class="angka">{{ $statistik['klaim'] }}</div>
            </div>
        </div>
    </div>

    {{-- Laporan menunggu pemeriksaan --}}
    <h2 class="h5 fw-bold mb-2">Laporan menunggu pemeriksaan</h2>
    <div class="lnf-card overflow-hidden mb-4">
        <div class="table-responsive">
            <table class="table table-lnf">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Jenis</th>
                        <th>Kategori</th>
                        <th>Pelapor</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menunggu as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->nama_barang }}</td>
                            <td><x-badge :value="$item->jenis" /></td>
                            <td>{{ $item->kategori->nama_kategori }}</td>
                            <td>{{ $item->pelapor->nama }}</td>
                            <td class="text-nowrap">{{ $item->tanggal->translatedFormat('j M Y') }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('laporan.show', $item) }}" class="btn btn-outline-secondary btn-xs">Lihat detail</a>
                                <form method="POST" action="{{ route('admin.laporan.setujui', $item) }}" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-primary btn-xs">Setujui</button>
                                </form>
                                <form method="POST" action="{{ route('admin.laporan.destroy', $item) }}" class="d-inline"
                                      data-confirm="Hapus laporan ini?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-secondary btn-xs">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 lnf-muted">
                                Semua laporan sudah diperiksa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pengajuan klaim menunggu verifikasi --}}
    <h2 class="h5 fw-bold mb-2">Pengajuan klaim menunggu verifikasi</h2>
    <div class="lnf-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-lnf">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Pengaju</th>
                        <th>Bukti / pesan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($klaim as $k)
                        <tr>
                            <td>
                                <a href="{{ route('laporan.show', $k->laporan) }}" class="fw-semibold text-decoration-none text-reset">
                                    {{ $k->laporan->nama_barang }}
                                </a>
                                <div class="small lnf-muted">Pelapor: {{ $k->laporan->pelapor->nama }}</div>
                            </td>
                            <td>
                                <div>{{ $k->pengaju->nama }}</div>
                                <div class="small lnf-muted">{{ $k->pengaju->no_kontak }}</div>
                            </td>
                            <td class="small">{{ $k->pesan }}</td>
                            <td class="text-nowrap">
                                <form method="POST" action="{{ route('admin.klaim.setujui', $k) }}" class="d-inline"
                                      data-confirm="Setujui klaim ini dan tandai barang sudah dikembalikan?">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-primary btn-xs">Setujui</button>
                                </form>
                                <form method="POST" action="{{ route('admin.klaim.tolak', $k) }}" class="d-inline"
                                      data-confirm="Tolak pengajuan klaim ini?">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-outline-secondary btn-xs">Tolak</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 lnf-muted">
                                Belum ada pengajuan klaim yang perlu diverifikasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
