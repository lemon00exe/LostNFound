@extends('layouts.app')

@section('title', 'Laporan saya')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Laporan saya</h1>
            <p class="lnf-muted small mb-0">Pantau status laporanmu, dan tandai kalau barangnya sudah balik.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('laporan.create', 'hilang') }}" class="btn btn-primary btn-sm">+ Lapor hilang</a>
            <a href="{{ route('laporan.create', 'ditemukan') }}" class="btn btn-outline-secondary btn-sm">+ Lapor temuan</a>
        </div>
    </div>

    <div class="lnf-card overflow-hidden mb-4">
        <div class="table-responsive">
            <table class="table table-lnf">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Jenis</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporan as $item)
                        <tr>
                            <td>
                                <a href="{{ route('laporan.show', $item) }}" class="fw-semibold text-decoration-none text-reset">
                                    {{ $item->nama_barang }}
                                </a>
                                <div class="small lnf-muted">{{ $item->kategori->nama_kategori }}</div>
                            </td>
                            <td><x-badge :value="$item->jenis" /></td>
                            <td>{{ $item->lokasi }}</td>
                            <td class="text-nowrap">{{ $item->tanggal->translatedFormat('j M Y') }}</td>
                            <td><x-badge :value="$item->status" /></td>
                            <td class="text-nowrap">
                                @can('tandaiKembali', $item)
                                    <form method="POST" action="{{ route('laporan.kembali', $item) }}" class="d-inline"
                                          data-confirm="Tandai barang ini sudah dikembalikan?">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-primary btn-xs">Tandai kembali</button>
                                    </form>
                                @endcan
                                @can('update', $item)
                                    <a href="{{ route('laporan.edit', $item) }}" class="btn btn-outline-secondary btn-xs">Edit</a>
                                @endcan
                                @can('delete', $item)
                                    <form method="POST" action="{{ route('laporan.destroy', $item) }}" class="d-inline"
                                          data-confirm="Yakin hapus laporan ini?">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-outline-secondary btn-xs">Hapus</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 lnf-muted">
                                Kamu belum pernah membuat laporan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($klaim->isNotEmpty())
        <h2 class="h5 fw-bold mb-2">Pengajuan klaim saya</h2>
        <div class="lnf-card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-lnf">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Pesan klaim</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($klaim as $k)
                            <tr>
                                <td>
                                    <a href="{{ route('laporan.show', $k->laporan) }}" class="fw-semibold text-decoration-none text-reset">
                                        {{ $k->laporan->nama_barang }}
                                    </a>
                                </td>
                                <td class="small">{{ \Illuminate\Support\Str::limit($k->pesan, 80) }}</td>
                                <td><x-badge :value="$k->status" /></td>
                                <td class="text-nowrap small lnf-muted">{{ $k->created_at->translatedFormat('j M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
