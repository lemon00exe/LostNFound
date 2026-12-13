<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- Kategori ----------
        foreach (['Dompet', 'Kartu Mahasiswa', 'Kunci', 'HP', 'Lainnya'] as $nama) {
            Kategori::firstOrCreate(['nama_kategori' => $nama]);
        }
        $kat = Kategori::pluck('id', 'nama_kategori');

        // ---------- Akun ----------
        $admin = Pengguna::factory()->admin()->create([
            'nama'      => 'Admin Kampus',
            'email'     => 'admin@telkomuniversity.ac.id',
            'password'  => 'admin12345',
            'no_kontak' => '081200000000',
        ]);

        $farees = Pengguna::factory()->create([
            'nama' => 'Farees Eijaz', 'email' => 'farees@student.telkomuniversity.ac.id',
            'password' => 'password123', 'no_kontak' => '081234567801',
        ]);
        $hafidh = Pengguna::factory()->create([
            'nama' => 'Hafidh Rayhan', 'email' => 'hafidh@student.telkomuniversity.ac.id',
            'password' => 'password123', 'no_kontak' => '081234567802',
        ]);
        $zahra = Pengguna::factory()->create([
            'nama' => 'Zahra F.', 'email' => 'zahra@student.telkomuniversity.ac.id',
            'password' => 'password123', 'no_kontak' => '081234567803',
        ]);
        $dinda = Pengguna::factory()->create([
            'nama' => 'Dinda Pratama', 'email' => 'dinda@student.telkomuniversity.ac.id',
            'password' => 'password123', 'no_kontak' => '081234567890',
        ]);

        // ---------- Laporan contoh (sesuai mockup Figma) ----------
        $data = [
            [$farees, 'Dompet', 'hilang', 'Dompet kulit cokelat', 'Ada KTM dan SIM di dalamnya, tolong kabari ya.', 'Kantin', '2026-11-06', 'menunggu'],
            [$hafidh, 'Lainnya', 'ditemukan', 'Payung hitam lipat', 'Tertinggal di kursi depan ruang kelas.', 'Gedung Fakultas', '2026-11-07', 'menunggu'],
            [$zahra, 'Lainnya', 'hilang', 'Jaket hoodie abu-abu', 'Hoodie polos ukuran L, ada noda kecil di lengan kiri.', 'Masjid', '2026-11-07', 'menunggu'],
            [$dinda, 'Kartu Mahasiswa', 'ditemukan', 'Kartu Mahasiswa a.n. R. Putra', 'Ketemu di meja lantai 2 setelah jam makan siang. Kartunya sekarang dititip di resepsionis perpustakaan, jadi pemilik bisa langsung ambil dengan membawa KTP.', 'Perpustakaan, meja lantai 2', '2026-11-07', 'aktif'],
            [$hafidh, 'Kunci', 'ditemukan', 'Kunci motor gantungan kuning', 'Kunci Honda dengan gantungan karet warna kuning.', 'Parkiran Motor', '2026-11-05', 'aktif'],
            [$farees, 'HP', 'hilang', 'HP Samsung hitam', 'Samsung A54 casing bening, wallpaper kucing oranye.', 'Masjid', '2026-11-04', 'aktif'],
            [$farees, 'Lainnya', 'ditemukan', 'Botol minum biru', 'Tumbler biru 500ml dengan stiker kampus.', 'Gedung Fakultas', '2026-11-03', 'aktif'],
            [$farees, 'Kunci', 'hilang', 'Kunci kamar kost gantungan kucing', 'Dua kunci dengan gantungan kucing putih.', 'Lobi', '2026-11-02', 'dikembalikan'],
        ];

        foreach ($data as [$pelapor, $kategori, $jenis, $nama, $desk, $lokasi, $tgl, $status]) {
            Laporan::create([
                'id_pengguna' => $pelapor->id,
                'id_kategori' => $kat[$kategori],
                'jenis'       => $jenis,
                'nama_barang' => $nama,
                'deskripsi'   => $desk,
                'lokasi'      => $lokasi,
                'tanggal'     => $tgl,
                'status'      => $status,
            ]);
        }
    }
}
