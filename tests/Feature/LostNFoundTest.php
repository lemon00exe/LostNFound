<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Klaim;
use App\Models\Laporan;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LostNFoundTest extends TestCase
{
    use RefreshDatabase;

    private Kategori $katDompet;
    private Kategori $katKunci;

    protected function setUp(): void
    {
        parent::setUp();
        $this->katDompet = Kategori::create(['nama_kategori' => 'Dompet']);
        $this->katKunci = Kategori::create(['nama_kategori' => 'Kunci']);
    }

    public function test_guest_bisa_lihat_beranda_dan_filter_tanpa_lihat_kontak(): void
    {
        $pelapor = Pengguna::factory()->create(['no_kontak' => '081299998888']);
        $aktif = Laporan::factory()->aktif()->create([
            'id_pengguna' => $pelapor->id,
            'id_kategori' => $this->katDompet->id,
            'nama_barang' => 'Dompet Kulit Cokelat',
            'lokasi'      => 'Kantin',
        ]);
        $menunggu = Laporan::factory()->create([
            'id_pengguna' => $pelapor->id,
            'id_kategori' => $this->katKunci->id,
            'nama_barang' => 'Kunci Rahasia Menunggu',
            'status'      => 'menunggu',
        ]);

        // Beranda hanya menampilkan laporan aktif
        $this->get('/')
            ->assertOk()
            ->assertSee('Dompet Kulit Cokelat')
            ->assertDontSee('Kunci Rahasia Menunggu');

        // Filter berdasarkan nama & kategori
        $this->get('/?q=Dompet&kategori=' . $this->katDompet->id)
            ->assertOk()
            ->assertSee('Dompet Kulit Cokelat');

        // Detail laporan aktif boleh dibuka guest, tapi nomor kontak dilindungi
        $this->get(route('laporan.show', $aktif))
            ->assertOk()
            ->assertSee('Dompet Kulit Cokelat')
            ->assertDontSee('081299998888')
            ->assertSee('Kontak pelapor disembunyikan');

        // Laporan menunggu tidak boleh dibuka guest
        $this->get(route('laporan.show', $menunggu))->assertForbidden();

        // Guest tidak bisa akses halaman user / admin
        $this->get(route('laporan.saya'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_registrasi_dan_login_seleksi_role(): void
    {
        // Registrasi selalu membuat role "user"
        $this->post(route('register.store'), [
            'nama'                  => 'Mahasiswa Baru',
            'email'                 => 'maba@student.telkomuniversity.ac.id',
            'no_kontak'             => '081234567890',
            'password'              => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('pengguna', [
            'email' => 'maba@student.telkomuniversity.ac.id',
            'role'  => 'user',
        ]);

        // Login user diarahkan ke laporan saya
        $this->post(route('login.store'), [
            'email'    => 'maba@student.telkomuniversity.ac.id',
            'password' => 'rahasia123',
        ])->assertRedirect(route('laporan.saya'));

        // User biasa ditolak di dashboard admin
        $this->get(route('admin.dashboard'))->assertForbidden();

        // Logout & login sebagai admin -> diarahkan ke dashboard admin
        $this->post(route('logout'))->assertRedirect(route('beranda'));

        $admin = Pengguna::factory()->admin()->create(['password' => 'admin12345']);
        $this->post(route('login.store'), [
            'email'    => $admin->email,
            'password' => 'admin12345',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_user_buat_laporan_dengan_foto_lalu_disetujui_admin_dan_ditandai_kembali(): void
    {
        Storage::fake('public');

        $user = Pengguna::factory()->create();
        $admin = Pengguna::factory()->admin()->create();

        // Buat gambar PNG 1x1 valid tanpa butuh ekstensi GD
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $file = UploadedFile::fake()->createWithContent('dompet.png', $png);

        $this->actingAs($user)->post(route('laporan.store'), [
            'jenis'       => 'hilang',
            'nama_barang' => 'Dompet Hitam',
            'id_kategori' => $this->katDompet->id,
            'lokasi'      => 'Perpustakaan',
            'tanggal'     => now()->format('Y-m-d'),
            'deskripsi'   => 'Ada kartu mahasiswa.',
            'foto'        => $file,
        ])->assertRedirect(route('laporan.saya'));

        $laporan = Laporan::first();
        $this->assertEquals('menunggu', $laporan->status);
        $this->assertCount(1, $laporan->foto);
        Storage::disk('public')->assertExists($laporan->foto->first()->nama_file);

        // User yang login boleh lihat kontak pelapor di detail
        $this->actingAs($user)->get(route('laporan.show', $laporan))
            ->assertOk()
            ->assertSee($user->no_kontak);

        // Admin menyetujui laporan
        $this->actingAs($admin)->patch(route('admin.laporan.setujui', $laporan))
            ->assertRedirect();
        $this->assertEquals('aktif', $laporan->fresh()->status);

        // Pemilik menandai sudah dikembalikan
        $this->actingAs($user)->patch(route('laporan.kembali', $laporan))
            ->assertRedirect();
        $this->assertEquals('dikembalikan', $laporan->fresh()->status);
    }

    public function test_alur_pengajuan_klaim_dan_verifikasi_admin(): void
    {
        $pelapor = Pengguna::factory()->create();
        $pengaju = Pengguna::factory()->create();
        $admin = Pengguna::factory()->admin()->create();

        $laporan = Laporan::factory()->aktif()->create([
            'id_pengguna' => $pelapor->id,
            'id_kategori' => $this->katKunci->id,
            'jenis'       => 'ditemukan',
        ]);

        // Pemilik tidak boleh klaim laporannya sendiri
        $this->actingAs($pelapor)->post(route('klaim.store', $laporan), [
            'pesan' => 'Ini barang saya sendiri padahal.',
        ])->assertForbidden();

        // User lain mengajukan klaim
        $this->actingAs($pengaju)->post(route('klaim.store', $laporan), [
            'pesan' => 'Ada gantungan kunci kuning berbentuk bintang.',
        ])->assertRedirect();

        $klaim = Klaim::first();
        $this->assertEquals('menunggu', $klaim->status);

        // Admin menyetujui klaim -> laporan menjadi dikembalikan
        $this->actingAs($admin)->patch(route('admin.klaim.setujui', $klaim))
            ->assertRedirect();

        $this->assertEquals('disetujui', $klaim->fresh()->status);
        $this->assertEquals('dikembalikan', $laporan->fresh()->status);
    }

    public function test_admin_hapus_pengguna_ikut_menghapus_laporannya(): void
    {
        $user = Pengguna::factory()->create();
        $admin = Pengguna::factory()->admin()->create();
        Laporan::factory()->create(['id_pengguna' => $user->id, 'id_kategori' => $this->katDompet->id]);

        $this->actingAs($admin)->delete(route('admin.pengguna.destroy', $user))
            ->assertRedirect();

        $this->assertDatabaseMissing('pengguna', ['id' => $user->id]);
        $this->assertDatabaseCount('laporan', 0);
    }
}
