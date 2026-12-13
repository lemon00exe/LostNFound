@extends('layouts.app')

@section('title', 'Akun pengguna · Admin')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="small text-decoration-none d-inline-block mb-1">
                <i class="bi bi-arrow-left"></i> Dashboard admin
            </a>
            <h1 class="h3 fw-bold mb-0">Akun pengguna</h1>
        </div>
        <form method="GET" action="{{ route('admin.pengguna.index') }}" class="d-flex gap-2">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama / email...">
            <button class="btn btn-primary btn-sm">Cari</button>
        </form>
    </div>

    <div class="lnf-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-lnf">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. kontak</th>
                        <th>Role</th>
                        <th>Laporan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengguna as $u)
                        <tr>
                            <td class="fw-semibold">{{ $u->nama }}</td>
                            <td>{{ $u->email }}</td>
                            <td>{{ $u->no_kontak ?: '-' }}</td>
                            <td><x-badge :value="$u->role" /></td>
                            <td>{{ $u->laporan_count }}</td>
                            <td>
                                @if (! $u->isAdmin())
                                    <form method="POST" action="{{ route('admin.pengguna.destroy', $u) }}"
                                          data-confirm="Hapus akun {{ $u->nama }} beserta semua laporannya?">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-outline-secondary btn-xs">Hapus akun</button>
                                    </form>
                                @else
                                    <span class="lnf-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 lnf-muted">Tidak ada akun.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $pengguna->links() }}</div>
@endsection
