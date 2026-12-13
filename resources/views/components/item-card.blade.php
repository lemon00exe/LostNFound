{{-- Kartu barang di beranda. Pemakaian: <x-item-card :laporan="$item" :index="$loop->index" /> --}}
@props(['laporan', 'index' => 0])

<a href="{{ route('laporan.show', $laporan) }}" class="text-decoration-none">
    <div class="lnf-card item-card">
        <div class="thumb thumb-{{ $index % 6 }}">
            @if ($laporan->foto_url)
                <img src="{{ $laporan->foto_url }}" alt="Foto {{ $laporan->nama_barang }}" loading="lazy">
            @else
                <span><i class="bi bi-image"></i> Foto {{ strtolower($laporan->kategori->nama_kategori) }}</span>
            @endif
        </div>
        <div class="p-3">
            <div class="d-flex align-items-center flex-wrap gap-2 small lnf-muted mb-1">
                <x-badge :value="$laporan->jenis" />
                <span>{{ \Illuminate\Support\Str::limit($laporan->lokasi, 22) }}</span>
                <span>&bull;</span>
                <span>{{ $laporan->tanggal->translatedFormat('j M Y') }}</span>
            </div>
            <div class="judul">{{ $laporan->nama_barang }}</div>
            <div class="desk">{{ $laporan->deskripsi }}</div>
        </div>
    </div>
</a>
