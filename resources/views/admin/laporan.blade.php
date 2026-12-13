@extends('layouts.app')

@section('title', 'Kelola laporan · Admin')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="small text-decoration-none d-inline-block mb-1">
                <i class="bi bi-arrow-left"></i> Dashboard admin
            </a>
            <h1 class="h3 fw-bold mb-0">Semua laporan</h1>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.laporan.index') }}" class="lnf-card p-3 mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small">Cari barang</label>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Nama barang...">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small">Jenis</label>
                <select name="jenis" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="hilang" @selected(request('jenis') === 'hilang')>Hilang</option>
                    <option value="ditemukan" @selected(request('jenis') === 'ditemukan')>Ditemukan</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach (\App\Models\Laporan::STATUS as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small">Kategori</label>
                <select name="kategori" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2 d-flex gap-1">
                <button class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </div>
    </form>

    <div class="lnf-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-lnf">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Jenis</th>
                        <th>Pelapor</th>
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
                                <div class="small lnf-muted">{{ $item->kategori->nama_kategori }} &bull; {{ $item->lokasi }}</div>
                            </td>
                            <td><x-badge :value="$item->jenis" /></td>
                            <td>{{ $item->pelapor->nama }}</td>
                            <td class="text-nowrap">{{ $item->tanggal->translatedFormat('j M Y') }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.laporan.status', $item) }}" class="d-flex gap-1 align-items-center">
                                    @csrf @method('PATCH')
                                    <select name="status" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                                        @foreach (\App\Models\Laporan::STATUS as $st)
                                            <option value="{{ $st }}" @selected($item->status === $st)>{{ ucfirst($st) }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('laporan.show', $item) }}" class="btn btn-outline-secondary btn-xs">Detail</a>
                                <form method="POST" action="{{ route('admin.laporan.destroy', $item) }}" class="d-inline"
                                      data-confirm="Yakin hapus laporan ini?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-secondary btn-xs">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 lnf-muted">Tidak ada laporan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $laporan->links() }}</div>
@endsection
