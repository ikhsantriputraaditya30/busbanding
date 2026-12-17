# Pipeline Scraping Rute & Jadwal

Alur yang dipakai:

```
file JSON/JSONL/CSV (hasil scraping)
        ↓
scrape_raw        → data mentah + status valid / invalid / processed / failed
        ↓
normalisasi       → alias kota, operator, bus, rute
        ↓
tabel produksi    → cities, bus_operators, buses, routes, schedules,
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

## 2. Siapkan file input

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

## 3. Uji dulu dengan dry-run

```bash
php spark scrape:routes writable/scrape/routes.json --source partner-a --dry-run
```

Dry-run hanya memvalidasi dan menghitung berapa entitas yang akan dibuat atau
diubah. Tidak ada data yang ditulis ke tabel produksi (hanya catatan di
`scrape_runs`).

## 4. Import sebenarnya

```bash
php spark scrape:routes writable/scrape/routes.json --source partner-a
php spark scrape:routes writable/scrape/routes.csv --source partner-b --limit 500
```

Hasil eksekusi tercatat di `scrape_runs`; baris yang gagal tetap tersimpan di
`scrape_raw` dengan `status = invalid` atau `failed` beserta `error_message`.

## 5. Kunci idempoten

| Entitas | Kunci |
|---|---|
| Kota | `LOWER(city_name)` (alias dipetakan dulu) |
| Operator | `operator_name` |
| Bus | `operator_id + bus_name` |
| Rute | `origin_city_id + destination_city_id` |
| Jadwal | `bus_id + route_id + departure_time` |
| Link booking | `schedule_id + platform_code` |

## 6. Menambah alias kota

Edit `app/Config/Scrape.php`, tambahkan ke `$aliases`:

```php
'solo' => ['name' => 'Surakarta', 'province' => 'Jawa Tengah'],
```

Kunci alias adalah nama kota yang sudah di-lowercase dan dibersihkan dari
awalan `Terminal`, `Kota`, `Kabupaten`, serta tanda baca. Jadi `Terminal Depok`
akan cocok dengan alias `depok`.

## 7. Penjadwalan (cron)

 Jalankan scraper Anda sendiri untuk menghasilkan file, lalu panggil perintah
 ini. Contoh setiap 6 jam:

```cron
0 */6 * * * cd /path/bandingbus && php spark scrape:routes writable/scrape/routes.json --source partner-a >> /path/bandingbus/writable/logs/cron-scrape.log 2>&1
```

## 8. Catatan penting

- Hormati `robots.txt` dan ToS situs sumber; batasi frekuensi request.
- Simpan `source_url` dan kredit sumber bila diperlukan.
- Jangan menaruh file hasil scraping di folder yang bisa diakses publik.
- `writable/logs/` dan `writable/cache/` harus bisa ditulis oleh user web,
  tetapi **jangan** bisa diakses dari browser.

Setiap rute baru otomatis dapat halaman statis `/rute/...` dan masuk ke
`/sitemap.xml`. Lihat `docs/SEO_ROUTES.md`.
