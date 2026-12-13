# LostNFound — Tugas Besar Pemrograman Web

Aplikasi pencarian barang hilang dan pelaporan barang temuan untuk lingkungan kampus Telkom University, dibangun menggunakan **Laravel 12 (MVC)**, **MySQL**, dan **Bootstrap 5**.

## Cara Menjalankan (XAMPP)

1. Pastikan **Apache** dan **MySQL** (port `3307`) di XAMPP Control Panel aktif.
2. Akses langsung lewat browser:
   - Via XAMPP Apache: `http://localhost/TubesWebpro/public`
   - Atau via server bawaan Laravel:
     ```powershell
     cd C:\xampp\htdocs\TubesWebpro
     C:\xampp\php\php.exe artisan serve
     ```
     Lalu buka `http://127.0.0.1:8000`.
3. Jika perlu reset database & isi ulang data contoh:
   ```powershell
   C:\xampp\php\php.exe artisan migrate:fresh --seed
   ```
4. Menjalankan pengujian otomatis (PHPUnit):
   ```powershell
   C:\xampp\php\php.exe artisan test
   ```

## Akun Contoh (Hasil Seeder)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@telkomuniversity.ac.id` | `admin12345` |
| **User** | `farees@student.telkomuniversity.ac.id` | `password123` |
| **User** | `hafidh@student.telkomuniversity.ac.id` | `password123` |
| **User** | `zahra@student.telkomuniversity.ac.id` | `password123` |
| **User** | `dinda@student.telkomuniversity.ac.id` | `password123` |

## Pemetaan Fitur, PIC, dan File MVC

| Fitur | PIC | Controller / Request / Policy | View Blade |
| :--- | :--- | :--- | :--- |
| Registrasi & Login + Seleksi Role | Zahra | `AuthController`, `RegisterRequest`, `RoleMiddleware` | `auth/login.blade.php`, `auth/register.blade.php` |
| Beranda, Pencarian & Filter | Fathahul | `BerandaController`, `Laporan::scopeFilter()` | `beranda.blade.php`, `components/item-card.blade.php` |
| Laporan Barang Hilang & Ditemukan | Farees | `LaporanController` (`create`, `store`), `LaporanRequest` | `laporan/create.blade.php`, `laporan/_form.blade.php` |
| Detail Barang & Pengelolaan Laporan | Farhan | `LaporanController` (`show`, `saya`, `edit`, `update`, `tandaiKembali`, `destroy`), `KlaimController`, `LaporanPolicy` | `laporan/show.blade.php`, `laporan/saya.blade.php`, `laporan/edit.blade.php` |
| Dashboard Admin & Desain Responsif | Hafidh | `Admin\DashboardController`, `Admin\LaporanController`, `Admin\KlaimController`, `Admin\PenggunaController` | `admin/dashboard.blade.php`, `admin/laporan.blade.php`, `admin/pengguna.blade.php`, `public/css/app.css` |

## Mengubah Desain Nanti (Karena Figma Belum Final)

Seluruh tampilan sudah dipisahkan rapi dari logika bisnis:
- **Warna, font, radius, dan badge**: cukup ubah variabel CSS di `:root` pada `public/css/app.css`.
- **Kerangka halaman & navbar**: edit `resources/views/layouts/app.blade.php` dan `resources/views/partials/navbar.blade.php`.
- **Komponen berulang** (kartu barang & badge): edit `resources/views/components/item-card.blade.php` dan `resources/views/components/badge.blade.php`.
