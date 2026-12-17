# BandingBus

Aplikasi web untuk **membandingkan harga tiket bus antarkota**. Pengguna bisa mencari perjalanan, melihat jadwal, harga, dan fasilitas bus dari berbagai operator, lalu membandingkannya di satu tempat.

Dibuat sebagai project UAS menggunakan **CodeIgniter 4**, **PHP**, dan **MySQL**.

## Fitur

- Registrasi dan login dengan akun asli (password disimpan ter-hash)
- Pencarian perjalanan berdasarkan kota asal, kota tujuan, dan tanggal
- Perbandingan harga tiket antaroperator
- Halaman detail bus (operator, kelas, fasilitas, jadwal, harga)
- Berita dan tips perjalanan (daftar dan halaman detail)
- Halaman fitur
- Panel admin untuk mengelola data: bus, operator, jadwal, kota, rute, dan berita

## Teknologi

- PHP 8.1 atau lebih baru
- CodeIgniter 4
- MySQL / MariaDB
- Bootstrap 5 dan Bootstrap Icons

## Cara Menjalankan

1. Clone repo dan masuk ke foldernya:

   ```
   git clone https://github.com/ikhsantriputraaditya30/busbanding.git
   cd busbanding
   ```

2. Pasang dependensi:

   ```
   composer install
   ```

3. Buat database `db_bandingbus`, lalu import file `schema_db_bandingbus.sql` (lewat HeidiSQL atau phpMyAdmin).

4. Salin file `env` menjadi `.env`, lalu sesuaikan koneksi database:

   ```
   database.default.hostname = localhost
   database.default.database = db_bandingbus
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   ```

5. Buat tabel berita dan isi data awal:

   ```
   php spark migrate
   php spark db:seed NewsSeeder
   php spark db:seed NewsMoreSeeder
   php spark db:seed NewsTravelSeeder
   php spark db:seed RuteJakartaSeeder
   ```

6. Jalankan server, lalu buka http://localhost:8080:

   ```
   php spark serve
   ```

## Data Awal (Seeder)

Data awal diisi lewat seeder agar bisa diulang di komputer lain:

| Seeder | Mengisi tabel | Isi |
|---|---|---|
| `NewsSeeder`, `NewsMoreSeeder`, `NewsTravelSeeder` | `news` | Contoh berita dan tips perjalanan |
| `RuteJakartaSeeder` | `cities`, `routes` | Kota dan rute dari Jakarta ke Malang, Surabaya, Denpasar, Wonosobo, Padang, dan Medan |

Berita contoh bersifat umum dan dapat diganti lewat panel admin. Data operator, bus, dan jadwal dikelola admin melalui panel `/admin`.

## Akun Admin

Panel admin ada di `/admin` dan hanya bisa dibuka oleh pengguna dengan `role = admin`. Jika belum ada akun admin, daftar akun lewat halaman registrasi, lalu ubah kolom `role` akun itu menjadi `admin` di tabel `users`.

## Halaman Penting

| Alamat | Keterangan |
|---|---|
| `/` | Beranda dan pencarian perjalanan |
| `/fitur` | Halaman fitur |
| `/berita` | Daftar berita dan tips |
| `/admin` | Dashboard admin |
| `/admin/berita` | Kelola berita |
| `/admin/routes` | Kelola rute |