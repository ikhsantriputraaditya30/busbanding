# Pipeline Scraping Rute & Jadwal

Ada dua cara mengisi database:

1. **Scraper web bawaan** (`php spark scrape:web`) — mengambil rute, jadwal,
   harga, dan operator langsung dari halaman publik situs sumber, menyimpan
   hasil mentah ke `writable/scrape/`, lalu mengimpor otomatis.
2. **Import file manual** (`php spark scrape:routes`) — mengimpor file
   JSON/JSONL/CSV yang sudah Anda siapkan sendiri.

Alur yang dipakai:

```
scrape:web  → halaman publik (robots.txt dicek, request diberi jeda)
            → writable/scrape/traveloka-<waktu>.json
            → ScrapeImporter  → scrape_raw → normalisasi → tabel produksi

file JSON/JSONL/CSV (hasil scraping lain)
            → scrape:routes   → scrape_raw → normalisasi → tabel produksi

tabel produksi → cities, bus_operators, buses, routes, schedules,
                 schedule_platform_links
```

Semua penulisan memakai **upsert dengan kunci alami**, sehingga perintah boleh
dijalankan ulang tanpa menduplikat data.

## 1. Jalankan migrasi

```bash
php spark migrate
```

Migration `2026-12-17-010000_CreateScrapePipeline.php` membuat tabel
`scrape_runs`, `scrape_raw`, menambah kolom sumber di `schedules`, serta index:

- `routes`: `uq_routes_pair (origin_city_id, destination_city_id)`
- `bus_operators`: `uq_operator_name (operator_name)`
- `schedules`: `uq_schedule_natural (bus_id, route_id, departure_time)`
- `schedules`: `idx_schedules_date (departure_time)`
- `schedules`: `idx_schedules_source (source_code, scraped_at)`

## 2. Scrape langsung dari web

Sumber web yang didukung saat ini: **Traveloka** (`--source=traveloka`, default)
pada halaman rute publik `/id-id/bus-and-shuttle/route/<asal>.<tujuan>`.
Scraper mengambil daftar rute dari halaman indeks, mengecek `robots.txt`,
memberi jeda antar-request, lalu mem-parse tabel jadwal (operator, jam
berangkat/tiba termasuk penanda `+1 hari`, titik naik/turun, harga) serta daftar
provider di halaman.

```bash
# Uji ambil 3 rute dari indeks tanpa menulis ke tabel produksi
php spark scrape:web --max-routes=3 --dry-run

# Scrape rute tertentu
php spark scrape:web --routes=jakarta.bandung,jakarta.yogyakarta,bandung.jakarta

# Scrape 30 rute teratas dari halaman indeks lalu impor
php spark scrape:web --max-routes=30 --delay=2

# Semua rute yang ditemukan di indeks (gunakan jeda cukup, mis. 2-3 detik)
php spark scrape:web --max-routes=0 --delay=2
```

Opsi `scrape:web`:

| Opsi | Keterangan |
|---|---|
| `--source=traveloka` | Sumber web yang didukung (saat ini hanya `traveloka`). |
| `--routes=slug1,slug2` | Daftar slug rute atau URL halaman rute, dipisah koma. Jika diisi, halaman indeks tidak diambil. |
| `--max-routes=N` | Batas jumlah rute dari halaman indeks. `0` = semua. Default `Config\Scrape::$webMaxRoutes` (20). |
| `--delay=detik` | Jeda antar-request HTTP. Default `Config\Scrape::$webRequestDelay` (2.0 detik). |
| `--dry-run` | Ambil dan validasi tanpa menulis ke tabel produksi (tetap mencatat `scrape_runs`). |
| `--no-operators` | Jangan impor katalog operator dari daftar provider, hanya jadwal. |
| `--output=path` | Lokasi file JSON hasil scraping. Default `writable/scrape/traveloka-<waktu>.json`. |

Hasil scraping disimpan sebagai JSON berisi `meta`, `operators`, `routes`, dan
`rows`. Format `rows` sama dengan format input manual di bagian berikut,
sehingga file tersebut juga bisa diimpor ulang dengan
`php spark scrape:routes <file> --source traveloka`.

Daftar provider di halaman sumber diimpor sebagai katalog operator (nama saja,
tanpa jadwal) lewat `ScrapeImporter::importOperators()`, termasuk operator yang
belum punya jadwal di database. Nama operator dinormalisasi dengan
`Config\Scrape::$operatorAliases` agar tidak membuat duplikat.

Pengaturan scraper web ada di `app/Config/Scrape.php`:

- `$webUserAgent`: User-Agent yang dikirim ke situs sumber (ganti dengan
  identitas/kontak Anda sebelum dipakai di produksi).
- `$webRequestDelay`: jeda default antar-request (detik).
- `$webMaxRoutes`: batas default rute per eksekusi (`0` = semua).
- `$webTimeout`: timeout request (detik).
- `$travelokaBaseUrl` / `$travelokaIndexPath`: base URL dan path indeks sumber.

Jika `robots.txt` melarang suatu path, request ke path tersebut dilewati dan
dicatat sebagai error rute. Kegagalan satu rute tidak menghentikan rute lain.

## 3. Siapkan file input manual

Letakkan hasil scraping di `writable/scrape/`. Format yang diterima: `.json`,
`.jsonl`, `.csv`. Contoh si pakai: `writable/scrape/contoh-routes.json` dan
`writable/scrape/contoh-routes.csv` (file contoh, bukan data produksi).

Contoh `writable/scrape/routes.json`:

```json
[
  {
    "operator_name": "Rosalia Indah",
    "origin": "Jakarta",
    "destination": "Yogyakarta",
    "departure_at": "2026-12-20 17:30:00",
    "arrival_at": "2026-12-21 05:00:00",
    "price": "Rp 385.000",
    "price_max": "Rp 450.000",
    "platform_code": "traveloka",
    "booking_url": "https://example.com/booking/123",
    "bus_name": "Rosalia Indah Executive",
    "bus_type": "Eksekutif",
    "total_seats": 38,
    "facilities": ["AC", "Reclining seat", "Toilet"],
    "duration": "11 jam 30 menit",
    "source_url": "https://sumber-berita.example/rute"
  }
]
```

Contoh CSV (header di baris pertama):

```csv
operator_name,origin,destination,departure_at,price,platform_code,booking_url
DAMRI,Jakarta,Bandung,2026-12-21 08:00:00,Rp 150.000,tiketcom,https://example.com/b
```

### Kolom yang dikenali

| Kolom | Alias yang diterima | Wajib |
|---|---|---|
| `operator_name` | `operator`, `bus_operator`, `po` | ya |
| `origin` | `origin_city`, `from`, `kota_asal` | ya |
| `destination` | `destination_city`, `to`, `kota_tujuan` | ya |
| `departure_at` | `departure`, `departure_time`, `berangkat` | ya |
| `price` | `price_raw`, `harga`, `tarif` | ya |
| `arrival_at` | `arrival`, `arrival_time`, `tiba` | tidak |
| `price_max` | `harga_max` | tidak |
| `platform_code` | `platform` | tidak (default `manual`) |
| `booking_url` | `booking_link`, `checkout_url` | tidak |
| `bus_name` | `bus`, `armada` | tidak |
| `bus_type` | `tipe_bus` | tidak |
| `total_seats` | `kursi` | tidak (default 40) |
| `facilities` | `fasilitas` | tidak |
| `duration` | `estimated_duration`, `durasi` | tidak |
| `distance_km` | `jarak` | tidak |
| `source_url` | `url`, `link` | tidak |
| `status` | — | tidak (`tersedia`/`penuh`/`dibatalkan`) |

Tanggal yang dikenali: `2026-12-20 17:30:00`, `20/12/2026 17.30`,
`20 Des 2026 17:30`. Harga `Rp 385.000`, `385000`, `385.000` semuanya
dinormalisasi ke angka.

## 4. Uji dulu dengan dry-run

```bash
php spark scrape:routes writable/scrape/routes.json --source partner-a --dry-run
```

Dry-run hanya memvalidasi dan menghitung berapa entitas yang akan dibuat atau
diubah. Tidak ada data yang ditulis ke tabel produksi (hanya catatan di
`scrape_runs`).

## 5. Import sebenarnya

```bash
php spark scrape:routes writable/scrape/routes.json --source partner-a
php spark scrape:routes writable/scrape/routes.csv --source partner-b --limit 500
```

Hasil eksekusi tercatat di `scrape_runs`; baris yang gagal tetap tersimpan di
`scrape_raw` dengan `status = invalid` atau `failed` beserta `error_message`.

## 6. Kunci idempoten

| Entitas | Kunci |
|---|---|
| Kota | `LOWER(city_name)` (alias dipetakan dulu) |
| Operator | `operator_name` |
| Bus | `operator_id + bus_name` |
| Rute | `origin_city_id + destination_city_id` |
| Jadwal | `bus_id + route_id + departure_time` |
| Link booking | `schedule_id + platform_code` |

## 7. Menambah alias kota dan operator

Edit `app/Config/Scrape.php`, tambahkan ke `$aliases`:

```php
'solo' => ['name' => 'Surakarta', 'province' => 'Jawa Tengah'],
```

Kunci alias adalah nama kota yang sudah di-lowercase dan dibersihkan dari
awalan `Terminal`, `Kota`, `Kabupaten`, serta tanda baca. Jadi `Terminal Depok`
akan cocok dengan alias `depok`. Nama operator yang berbeda penulisan dapat
dipetakan lewat `$operatorAliases`, misalnya:

```php
'harapan jaya' => 'PO Harapan Jaya',
```

## 8. Penjadwalan (cron)

Jalankan scraper web langsung (atau scraper Anda sendiri yang menghasilkan
file), lalu panggil perintah impor. Contoh setiap 6 jam:

```cron
0 */6 * * * cd /path/bandingbus && php spark scrape:web --max-routes=30 --delay=3 >> /path/bandingbus/writable/logs/cron-scrape.log 2>&1
```

Atau jika memakai file manual:

```cron
0 */6 * * * cd /path/bandingbus && php spark scrape:routes writable/scrape/routes.json --source partner-a >> /path/bandingbus/writable/logs/cron-scrape.log 2>&1
```

## 9. Catatan penting

- Hormati `robots.txt` dan ToS situs sumber; batasi frekuensi request.
- Scraper web bawaan sudah mengecek `robots.txt` dan memberi jeda antar-request;
  jangan menurunkan `--delay` menjadi 0 untuk scraping massal.
- Simpan `source_url` dan kredit sumber bila diperlukan.
- Jangan menaruh file hasil scraping di folder yang bisa diakses publik.
- `writable/logs/` dan `writable/cache/` harus bisa ditulis oleh user web,
  tetapi **jangan** bisa diakses dari browser.

Setiap rute baru otomatis dapat halaman statis `/rute/...` dan masuk ke
`/sitemap.xml`. Lihat `docs/SEO_ROUTES.md`.
