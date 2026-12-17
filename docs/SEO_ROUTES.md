# Halaman Rute Statis & Sitemap

## Halaman rute

Setiap rute di tabel `routes` otomatis punya halaman statis:

```
/rute                         → daftar semua rute (paginasi + pencarian)
/rute/{kota-asal}-{kota-tujuan}-{id}
```

Contoh: `/rute/jakarta-yogyakarta-2`.

Slug dibuat oleh `App\Services\RouteSlug` dari nama kota asal, nama kota
tujuan, dan ID rute. ID dipakai supaya slug tetap unik walaupun ada dua kota
bernama sama di provinsi berbeda. Bila slug lama dibuka, halaman akan
mengalihkan (301) ke slug kanonik.

Isi halaman detail:

- judul dan deskripsi SEO yang dibuat dari nama kota, jumlah jadwal, dan harga
- canonical URL + Open Graph di layout utama
- statistik: jumlah jadwal, kisaran harga, estimasi durasi, jumlah operator
- 10 jadwal terdekat beserta operator, armada, dan tautan ke halaman bandingkan
- daftar operator, rute terkait, FAQ, dan JSON-LD `BreadcrumbList` + `FAQPage`

`pageClass` halaman ini adalah `page-rute`, jadi menu **Rute** aktif dan gaya
visualnya berbeda dari beranda/fitur/berita.

## Sitemap & robots

```
/sitemap.xml  → XML dinamis dari tabel routes + news
/robots.txt   → teks dinamis, Sitemap memakai domain dari baseURL
```

Sitemap dibuat langsung oleh `App\Controllers\Sitemap`, jadi tidak perlu
generate file manual setelah import data. `lastmod` memakai waktu update rute
atau waktu scraping terakhir (mana yang lebih baru).

Untuk Apache, `public/.htaccess` meneruskan `/robots.txt` ke controller agar
tautan sitemap selalu absolut. File `public/robots.txt` tetap ada sebagai
fallback bila `mod_rewrite` tidak aktif.

## Menambah rute

Rute baru muncul otomatis di `/rute` dan `/sitemap.xml` setelah masuk ke tabel
`routes`, baik lewat admin (`/admin/routes`) maupun pipeline scraping
(`php spark scrape:routes ...`). Tidak ada langkah rebuild sitemap.

## Deploy

- Pastikan `App::$baseURL` di `app/Config/App.php` sudah memakai domain produksi.
- Pastikan document root mengarah ke folder `public/`.
- Setelah deploy, cek `/sitemap.xml` dan `/robots.txt` lewat browser.
- Daftarkan `{domain}/sitemap.xml` di Google Search Console.
