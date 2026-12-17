# BANDingBUS — 80 layanan demo + booking multi-platform

Paket ini dibuat dari ZIP proyek BANDingBUS yang diberikan sebelumnya.

## Fitur dalam paket
- Data demonstrasi 80 layanan bus: 20 layanan untuk masing-masing rute Jakarta–Malang,
  Jakarta–Yogyakarta, Jakarta–Surabaya, dan Jakarta–Denpasar.
- Setiap kartu layanan menampilkan tombol redBus, Traveloka, dan tiket.com.
- Tombol mengarah ke halaman resmi kategori bus masing-masing platform.
- Tabel `schedule_platform_links` disiapkan untuk menyimpan URL per jadwal pada integrasi lanjutan.

## Cara memasang dengan aman
1. Backup folder proyek aktif dan export database `db_bandingbus` terlebih dahulu.
2. Ekstrak ZIP ini ke folder baru, jangan langsung menimpa proyek aktif.
3. Salin `.env` dari proyek aktif ke folder hasil ekstrak (jangan bagikan file `.env`).
4. Pastikan konfigurasi database pada `.env` menunjuk ke `db_bandingbus`.
5. Jalankan dari terminal di folder proyek:
   `php spark migrate`
6. Jalankan seeder demo:
   `php spark db:seed BusDemo80Seeder`
7. Jalankan:
   `php spark serve`
8. Buka `http://localhost:8080/compare`.

## Catatan penting
- Harga pada 80 layanan adalah HARGA SIMULASI untuk demonstrasi UAS, bukan harga aktual/live.
- Nama operator dan armada pada seeder dipakai sebagai data contoh; keberadaan layanan pada rute/tanggal tertentu
  harus diverifikasi langsung di platform.
- Tombol booking membuka halaman resmi pencarian bus (bukan halaman checkout untuk kursi tertentu).
  Pengguna tetap perlu mengisi rute/tanggal dan memilih layanan yang benar di platform.
- Android/iOS dapat membuka aplikasi jika platform memasang App Links/Universal Links untuk URL tersebut
  dan aplikasi terpasang. Jika tidak, browser akan membuka situs.
- Tidak ada API resmi atau sinkronisasi harga/ketersediaan otomatis dalam paket ini.
