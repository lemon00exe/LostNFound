<?php

namespace App\Http\Requests;

use App\Models\Laporan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi form laporan (dipakai untuk tambah & edit).
 */
class LaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'jenis'       => ['required', Rule::in(Laporan::JENIS)],
            'nama_barang' => ['required', 'string', 'max:100'],
            'id_kategori' => ['required', 'integer', 'exists:kategori,id'],
            'lokasi'      => ['required', 'string', 'max:150'],
            'tanggal'     => ['required', 'date', 'before_or_equal:today'],
            'deskripsi'   => ['nullable', 'string', 'max:2000'],
            // Validasi upload: hanya gambar JPG/PNG, maksimal 2 MB
            'foto'        => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'jenis'       => 'jenis laporan',
            'nama_barang' => 'nama barang',
            'id_kategori' => 'kategori',
            'lokasi'      => 'lokasi',
            'tanggal'     => 'tanggal',
            'deskripsi'   => 'deskripsi',
            'foto'        => 'foto',
        ];
    }
}
