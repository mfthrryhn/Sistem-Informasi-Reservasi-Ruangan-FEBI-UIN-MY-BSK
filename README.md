# Sistem Informasi Reservasi Ruangan FEBI UIN MY BSK

Aplikasi web reservasi ruangan Fakultas Ekonomi dan Bisnis Islam (FEBI) UIN MY BSK berbasis Laravel. Pengguna dapat mencari ruangan, melihat jadwal, mengajukan reservasi, dan memantau status pengajuan. Administrator dapat menyetujui atau menolak pengajuan dengan validasi bentrok jadwal otomatis.

> Panduan penggunaan langkah demi langkah tersedia di [`PANDUAN.md`](PANDUAN.md).

## Fitur Utama

### Untuk Mahasiswa / Dosen
- Registrasi dan login akun.
- Katalog ruangan dengan pencarian nama, kapasitas, fasilitas, dan ketersediaan jadwal.
- Detail ruangan lengkap dengan foto, fasilitas, kapasitas, dan jadwal harian.
- Timeline ketersediaan seluruh ruangan per jam.
- Pengajuan reservasi: ruangan, tanggal, jam mulai, jam selesai, jumlah peserta, dan keperluan.
- Validasi otomatis terhadap bentrok jadwal, jam operasional, kapasitas, dan batas tanggal pengajuan.
- Riwayat reservasi dengan status: menunggu, disetujui, ditolak, dibatalkan, atau selesai.
- Pembatalan reservasi yang masih menunggu/disetujui dan belum melewati jadwal.
- Notifikasi dalam aplikasi (ikon lonceng) dan email saat pengajuan diterima, disetujui, atau ditolak.
- Pengaturan profil dan kata sandi.

### Untuk Administrator
- Dashboard ringkasan: pengajuan menunggu, reservasi disetujui, jadwal hari ini, dan jumlah pengguna.
- Grafik tren pengajuan enam bulan terakhir serta ruangan terpopuler.
- Daftar pengajuan dengan filter status, ruangan, tanggal, dan pencarian.
- Persetujuan atau penolakan reservasi dengan catatan admin.
- Pemeriksaan ulang bentrok jadwal secara transaksional saat menyetujui.
- CRUD ruangan: identitas, lokasi, kapasitas, fasilitas, foto, deskripsi, dan status publikasi.
- Rekap pendaftar reservasi: daftar pemohon, jumlah pengajuan per status, kontak, program studi, dan tautan riwayat reservasi.
- Manajemen pengguna: detail pendaftar, edit data, atur ulang kata sandi, aktif/nonaktif, dan hapus akun.
- Pencarian serta filter pengguna berdasarkan peran, status akun, dan program studi.

## Teknologi

- Laravel 12 (PHP 8.2+)
- Blade + Alpine.js
- Tailwind CSS v4 + Vite
- MySQL
- Desain responsif, mendukung tampilan mobile dan cetak

## Prasyarat

- PHP 8.2 atau lebih baru
- Composer
- Node.js 18+ dan npm
- MySQL (disarankan melalui XAMPP/Laragon)

## Instalasi

1. Masuk ke direktori proyek.

```bash
cd Sistem-Informasi-Reservasi-Ruangan-FEBI-UIN-MY-BSK
```

2. Pasang dependensi PHP dan JavaScript.

```bash
composer install
npm install
```

3. Salin konfigurasi lingkungan.

```bash
cp .env.example .env
php artisan key:generate
```

Di Windows PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

4. Sesuaikan koneksi database pada `.env`.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=reservasi_ruangan
DB_USERNAME=root
DB_PASSWORD=
```

5. Buat database `reservasi_ruangan` melalui phpMyAdmin atau MySQL.

```sql
CREATE DATABASE reservasi_ruangan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

6. Jalankan migrasi sekaligus data awal (ruangan dan akun administrator).

```bash
php artisan migrate:fresh --seed
```

7. Build aset frontend.

```bash
npm run build
```

8. Jalankan server.

```bash
php artisan serve
```

Aplikasi dapat diakses di `http://127.0.0.1:8000`.

## Akun Administrator

| Peran | Email | Kata Sandi |
| --- | --- | --- |
| Administrator | `admin@febi.uinmybsk.ac.id` | `FebiAdmin2026` |

Data awal hanya mencakup 8 ruangan dan 1 akun administrator. Tidak ada akun pendaftar maupun reservasi contoh, sehingga daftar pendaftar kosong saat pertama kali digunakan. Segera ubah kata sandi administrator melalui menu **Profil** setelah masuk pertama kali.

## Notifikasi

Setiap perubahan status reservasi mengirim dua jenis notifikasi kepada pemohon:

- **Dalam aplikasi**: ikon lonceng di topbar menampilkan jumlah notifikasi belum dibaca. Klik notifikasi untuk membuka detail reservasi, atau buka halaman **Notifikasi** untuk melihat semuanya dan menandai sudah dibaca.
- **Email**: dikirim ke alamat email akun pemohon saat pengajuan diterima, disetujui, atau ditolak.

### Konfigurasi email

Secara bawaan `.env` memakai `MAIL_MAILER=log`, sehingga email ditulis ke `storage/logs/laravel.log` (berguna untuk pengembangan tanpa kredensial SMTP).

Untuk mengirim email sungguhan, gunakan SMTP. Contoh Gmail:

```env
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=alamat@gmail.com
MAIL_PASSWORD=app-password-16-karakter
MAIL_FROM_ADDRESS=alamat@gmail.com
MAIL_FROM_NAME="Reservasi Ruangan FEBI"
```

> Gmail memerlukan **Verifikasi 2 Langkah** dan **App Password** (bukan kata sandi akun biasa). Setelah mengubah `.env`, jalankan `php artisan config:clear`.

## Aturan Validasi Jadwal

- Jam operasional reservasi: **07.00–22.00 WITA**.
- Reservasi maksimal **90 hari** ke depan.
- Reservasi yang **menunggu** dan **disetujui** sama-sama menempati slot jadwal.
- Dua reservasi dianggap bentrok jika berada pada ruangan dan tanggal yang sama serta rentang waktunya beririsan.
- Jumlah peserta tidak boleh melebihi kapasitas ruangan.
- Saat admin menyetujui pengajuan, sistem memeriksa ulang bentrok jadwal di dalam transaksi database.
- Reservasi yang sudah lewat dan berstatus disetujui ditampilkan sebagai **Selesai**.

## Struktur Penting

```text
app/
├── Http/Controllers/
│   ├── Admin/                 # Dashboard, reservasi, ruangan, pengguna
│   ├── Auth/                  # Login dan registrasi
│   ├── ReservationController.php
│   ├── RoomController.php
│   └── ScheduleController.php
├── Models/
│   ├── Reservation.php
│   ├── Room.php
│   └── User.php
├── Notifications/
│   └── ReservationStatusChanged.php # Notifikasi in-app & email
├── Services/
│   ├── ReservationNotifier.php      # Pengiriman notifikasi status
│   └── ReservationService.php       # Validasi bentrok, create, approve, reject, cancel
config/ruangan.php            # Jam operasional, fasilitas, prodi, foto contoh
database/seeders/             # Data awal (akun admin & ruangan)
resources/views/              # Seluruh halaman Blade (termasuk emails/)
resources/css/app.css         # Tema dan komponen Tailwind
routes/web.php                # Definisi rute
```

## Perintah Berguna

```bash
php artisan migrate:fresh --seed   # Reset database + data awal
php artisan route:list             # Melihat seluruh rute
npm run dev                        # Mode pengembangan Vite
npm run build                      # Build aset produksi
php artisan optimize:clear         # Bersihkan cache konfigurasi/view
```

## Catatan

- Foto ruangan menggunakan URL Unsplash. Jika gambar gagal dimuat, tampilan akan memakai latar gradien sebagai fallback.
- Zona waktu aplikasi disetel ke `Asia/Makassar` (WITA) pada `.env`.
- Antarmuka menggunakan Bahasa Indonesia.
