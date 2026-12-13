{{-- Pemakaian: <x-badge :value="$laporan->jenis" /> atau <x-badge :value="$laporan->status" /> --}}
@props(['value'])

@php
    $label = [
        'hilang'       => 'Hilang',
        'ditemukan'    => 'Ditemukan',
        'menunggu'     => 'Menunggu',
        'aktif'        => 'Aktif',
        'dikembalikan' => 'Dikembalikan',
        'disetujui'    => 'Disetujui',
        'ditolak'      => 'Ditolak',
        'user'         => 'user',
        'admin'        => 'admin',
    ][$value] ?? ucfirst($value);
@endphp

<span {{ $attributes->merge(['class' => "badge badge-lnf badge-{$value}"]) }}>{{ $label }}</span>
