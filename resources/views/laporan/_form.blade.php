{{-- Form partial dipakai bersama oleh create & edit --}}
@php
    $jenisAktif = old('jenis', $laporan->jenis ?? 'hilang');
@endphp

<div class="mb-3">
    <label class="form-label d-block">Jenis laporan</label>
    <div class="jenis-toggle" role="group" aria-label="Pilih jenis laporan">
        <input type="radio" class="btn-check" name="jenis" id="jenis_hilang" value="hilang"
               @checked($jenisAktif === 'hilang')>
        <label class="btn btn-sm" for="jenis_hilang">Barang hilang</label>

        <input type="radio" class="btn-check" name="jenis" id="jenis_ditemukan" value="ditemukan"
               @checked($jenisAktif === 'ditemukan')>
        <label class="btn btn-sm" for="jenis_ditemukan">Barang ditemukan</label>
    </div>
    @error('jenis')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="nama_barang" class="form-label">Nama barang</label>
    <input type="text" id="nama_barang" name="nama_barang" required maxlength="100"
           value="{{ old('nama_barang', $laporan->nama_barang) }}"
           class="form-control @error('nama_barang') is-invalid @enderror"
           placeholder="Contoh: Dompet kulit cokelat">
    @error('nama_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="id_kategori" class="form-label">Kategori</label>
    <select id="id_kategori" name="id_kategori" required
            class="form-select @error('id_kategori') is-invalid @enderror">
        <option value="">Pilih kategori</option>
        @foreach ($kategori as $k)
            <option value="{{ $k->id }}" @selected(old('id_kategori', $laporan->id_kategori) == $k->id)>
                {{ $k->nama_kategori }}
            </option>
        @endforeach
    </select>
    @error('id_kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-md-7">
        <label for="lokasi" class="form-label">Lokasi terakhir terlihat / ditemukan</label>
        <input type="text" id="lokasi" name="lokasi" required maxlength="150"
               value="{{ old('lokasi', $laporan->lokasi) }}"
               class="form-control @error('lokasi') is-invalid @enderror"
               placeholder="Contoh: Kantin Gedung Fakultas">
        @error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-5">
        <label for="tanggal" class="form-label">Tanggal</label>
        <input type="date" id="tanggal" name="tanggal" required max="{{ date('Y-m-d') }}"
               value="{{ old('tanggal', optional($laporan->tanggal)->format('Y-m-d')) }}"
               class="form-control @error('tanggal') is-invalid @enderror">
        @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="2000"
              class="form-control @error('deskripsi') is-invalid @enderror"
              placeholder="Ciri-ciri khusus, isi di dalamnya, stiker, dan lain-lain.">{{ old('deskripsi', $laporan->deskripsi) }}</textarea>
    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
    <label class="form-label">Foto barang (opsional)</label>
    <div class="dropzone" data-max-mb="2">
        <input type="file" name="foto" accept="image/jpeg,image/png">
        <img class="dz-preview mb-2 {{ $laporan->foto_url ? '' : 'd-none' }}"
             src="{{ $laporan->foto_url ?? '' }}" alt="Preview foto">
        <div class="dz-label fw-semibold small">
            {{ $laporan->foto_url ? 'Klik atau tarik foto baru untuk mengganti' : 'Tarik foto ke sini atau klik untuk memilih' }}
        </div>
        <div class="small lnf-muted">JPG atau PNG, maksimal 2 MB</div>
    </div>
    @error('foto')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
</div>
