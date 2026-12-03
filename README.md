# PPDB Online — SD Islam Terpadu Hidayah Klaten

Aplikasi web Penerimaan Peserta Didik Baru (PPDB/PSB) Online untuk **SD Islam Terpadu Hidayah Klaten**. Sistem ini mengelola alur pendaftaran calon siswa baru mulai dari registrasi akun, pengisian formulir, pembayaran biaya pendaftaran, penilaian seleksi, pengumuman kelulusan, hingga proses daftar ulang dan pelaporan.

## Fitur Utama

### 1. Calon Siswa
- Registrasi akun dan login (dilengkapi verifikasi captcha).
- Pengisian dan pengelolaan formulir data calon siswa serta data orang tua.
- Melihat informasi pembayaran, unggah/konfirmasi pembayaran pendaftaran, dan pelunasan.
- Melihat dan mengunduh pengumuman hasil seleksi.
- Melakukan daftar ulang online (pilihan metode pembayaran **DP 50%** atau **Lunas** berdasarkan komponen biaya tahun ajaran aktif) serta mencetak bukti daftar ulang.

### 2. Panitia
- Input, edit, dan hapus nilai seleksi calon siswa.
- Verifikasi dan pembaruan status pembayaran daftar ulang calon siswa.
- Melihat dan mencetak/mengunduh laporan (data calon siswa, pendaftaran, pembayaran, hasil seleksi, siswa lulus/tidak lulus, serta laporan daftar ulang).

### 3. Admin
- Manajemen data pengguna, calon siswa, orang tua, dan panitia.
- Manajemen data pendaftaran dan tagihan/pembayaran.
- Pengaturan tahun ajaran, gambar/banner informasi halaman utama, serta pembaruan status pengumuman seleksi.
- Pengaturan komponen biaya daftar ulang berdasarkan tahun ajaran dan jenis kelamin.
- Akses laporan pendaftaran dan pembayaran.

## Teknologi yang Digunakan
- **Backend:** PHP (`^8.0.2`), Laravel (`^9.19`), Laravel Sanctum (`^3.0`)
- **PDF & Laporan:** `barryvdh/laravel-dompdf` (`^2.2`)
- **Frontend:** Blade Templates, Bootstrap, AdminLTE, Vite (`^4.0.0`)
- **Database:** MySQL

## Instalasi Lokal

1. Clone repository ini:
   ```bash
   git clone https://github.com/J4LO/PPDB-Online-SD-Islam-Terpadu-Hidayah-Klaten.git
   cd PPDB-Online-SD-Islam-Terpadu-Hidayah-Klaten
   ```

2. Install dependensi PHP dan JavaScript:
   ```bash
   composer install
   npm install
   ```

3. Salin file environment dan generate application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Konfigurasi koneksi database MySQL pada file `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), lalu buat database dan impor skema database aplikasi ke MySQL.

5. Buat symbolic link storage untuk file unggahan:
   ```bash
   php artisan storage:link
   ```

6. Jalankan server lokal:
   ```bash
   php artisan serve
   ```

## Informasi Sekolah
- **Nama Sekolah:** SD Islam Terpadu Hidayah Klaten
- **Alamat:** Jl. Singosari, Jetis, Belang Wetan, Kec. Klaten Utara, Kab. Klaten, Jawa Tengah 57438
- **Email:** SDislamhidayahKlaten@gmail.com
- **Telepon:** +62 813 8477-3838
