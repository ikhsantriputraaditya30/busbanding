
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php helper('platform'); ?>

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-7">
                <?php if (session()->get('logged_in')): ?>
                    <?php
                        $namaUser = trim((string) session()->get('name'));
                        if ($namaUser === '') {
                            $namaUser = ucfirst((string) (strstr((string) session()->get('email'), '@', true) ?: 'Pengguna'));
                        }
                    ?>
                    <div class="hero-greeting">
                        <span class="hero-avatar"><?= esc(mb_strtoupper(mb_substr($namaUser, 0, 1))) ?></span>
                        <div>
                            <strong>Halo, <?= esc($namaUser) ?>!</strong>
                            <span>Selamat datang di RouteMate. Mau ke mana hari ini?</span>
                        </div>
                    </div>
                <?php endif; ?>
                <span class="hero-label">
                    PARTNER PERJALANAN ANDA
                </span>

                <h1>
                    Cari Tiket Bus,
                    <span>Bandingkan Harganya!</span>
                </h1>

                <p class="hero-description">
                    Temukan perjalanan bus terbaik dengan
                    membandingkan harga, jadwal, dan fasilitas
                    dari berbagai operator bus.
                </p>

                <a href="#pencarian" class="btn btn-warning btn-lg mt-3">
                    Cari Tiket Sekarang
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="col-lg-5 text-center mt-5 mt-lg-0">
                <div class="hero-icon">
                    <i class="bi bi-bus-front-fill"></i>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- FORM PENCARIAN -->
<section class="search-section" id="pencarian">
    <div class="container">

        <div class="search-card">

            <h3 class="fw-bold mb-4">
                <i class="bi bi-search text-primary"></i>
                Cari Perjalanan Bus
            </h3>

            <form action="<?= site_url('cari') ?>" method="get">

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Kota Asal</label>

                        <select name="origin_city_id" class="form-select" required>
                            <option value="">Pilih kota asal</option>

                            <?php foreach ($cities as $city): ?>
                                <option value="<?= esc($city['id']) ?>">
                                    <?= esc($city['city_name']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Kota Tujuan</label>

                        <select name="destination_city_id" class="form-select" required>
                            <option value="">Pilih kota tujuan</option>

                            <?php foreach ($cities as $city): ?>
                                <option value="<?= esc($city['id']) ?>">
                                    <?= esc($city['city_name']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tanggal Berangkat</label>

                        <input type="date"
                            name="departure_date"
                            class="form-control"
                            min="<?= date('Y-m-d') ?>"
                            required>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary w-100 btn-search">
                            <i class="bi bi-search"></i>
                            Cari Tiket Bus
                        </button>
                    </div>

                </div>

            </form>
        </div>
    </div>
</section>


<!-- RUTE PILIHAN -->
<?php if (!empty($popularRoutes)): ?>
<section class="route-section" id="rute">
    <div class="container">

        <div class="section-heading text-center">
            <span>RUTE PALING RAMAI &amp; SERING DICARI</span>
            <h2>Mau ke Mana Hari Ini?</h2>
            <p>Pilih rute, lalu tinggal tentukan tanggal berangkat.</p>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($popularRoutes as $r): ?>
                <div class="col">
                    <a href="<?= esc($r['url'], 'attr') ?>" class="route-card">
                        <div class="route-cities">
                            <span><?= esc($r['origin']) ?></span>
                            <i class="bi bi-arrow-right"></i>
                            <span><?= esc($r['destination']) ?></span>
                        </div>
                        <small class="route-meta">
                            <?= (int) $r['total_jadwal'] > 0 ? (int) $r['total_jadwal'] . ' jadwal tersedia' : 'Pilih tanggal untuk melihat tiket' ?>
                        </small>
                        <?php if (!empty($r['buses'])): ?>
                            <ul class="route-buses">
                                <?php foreach (array_slice($r['buses'], 0, session()->get('logged_in') ? 4 : 2) as $b): ?>
                                    <li>
                                        <span><?= esc($b['operator']) ?></span>
                                        <strong>Rp<?= number_format((float) $b['min_price'], 0, ',', '.') ?></strong>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <span class="route-more"><?= session()->get('logged_in') ? 'Lihat semua bus' : 'Lihat bus teratas' ?> &rarr;</span>
                        <?php endif; ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
<?php endif; ?>

<!-- CARA KERJA -->
<section class="how-section" id="cara-kerja">
    <div class="container">

        <div class="section-heading text-center">
            <span>CARA KERJA</span>
            <h2>Cari Tiket Bus dalam 3 Langkah</h2>
            <p>Mudah, cepat, dan semua dalam satu tempat.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <i class="bi bi-search"></i>
                    <h5>Cari Rute</h5>
                    <p>Pilih kota asal, kota tujuan, dan tanggal berangkat.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-number">2</div>
                    <i class="bi bi-bar-chart-line"></i>
                    <h5>Bandingkan Harga</h5>
                    <p>Lihat harga, jadwal, dan fasilitas dari berbagai operator.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-number">3</div>
                    <i class="bi bi-check2-circle"></i>
                    <h5>Pilih Bus Terbaik</h5>
                    <p>Tentukan pilihan yang paling cocok, lalu buka detail bus.</p>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- STATISTIK -->
<section class="stats-section">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3">
                <div class="stat-number"><?= (int) $stats['routes'] ?></div>
                <div class="stat-label">Rute</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-number"><?= (int) $stats['operators'] ?></div>
                <div class="stat-label">Operator Bus</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-number"><?= (int) $stats['buses'] ?></div>
                <div class="stat-label">Armada Bus</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-number"><?= (int) $stats['schedules'] ?></div>
                <div class="stat-label">Jadwal Perjalanan</div>
            </div>
        </div>
    </div>
</section>

<script>
// Isi form pencarian otomatis saat kartu rute diklik
(function () {
    var q = new URLSearchParams(window.location.search);
    var o = q.get('origin_city_id');
    var d = q.get('destination_city_id');
    if (!o && !d) { return; }

    var so = document.querySelector('select[name="origin_city_id"]');
    var sd = document.querySelector('select[name="destination_city_id"]');
    var dt = document.querySelector('input[name="departure_date"]');

    if (so && o) { so.value = o; }
    if (sd && d) { sd.value = d; }
    if (dt) { dt.focus({ preventScroll: true }); }
})();
</script>

<!-- BERITA -->
<section class="news-section" id="berita">
    <div class="container">

        <div class="section-heading text-center">
            <span>BERITA &amp; TIPS</span>
            <h2>Kabar dan Tips Seputar Perjalanan</h2>
            <p>Informasi terbaru untuk perjalananmu.</p>
        </div>

        <?php if (!empty($news)): ?>
            <div class="row g-4">
                <?php foreach ($news as $n): ?>
                <div class="col-md-4">
                    <a href="<?= site_url('berita/' . $n['id']) ?>" class="news-card">
                        <div class="news-thumb">
                            <?php $thumb = !empty($n['image']) ? $n['image'] : 'default.svg'; ?>
                            <img src="<?= base_url('assets/images/news/' . rawurlencode($thumb)) ?>"
                                 alt="Ilustrasi: <?= esc($n['title'], 'attr') ?>" loading="lazy">
                        </div>
                        <div class="news-body">
                            <small class="news-date"><?= date('d-m-Y', strtotime($n['created_at'])) ?></small>
                            <h5><?= esc($n['title']) ?></h5>
                            <p><?= esc($n['summary']) ?></p>
                            <span class="news-more">Baca selengkapnya <i class="bi bi-arrow-right"></i></span>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-4">
                <a href="<?= site_url('berita') ?>" class="btn btn-primary">Lihat Semua Berita</a>
            </div>
        <?php else: ?>
            <div class="empty-state text-center">
                <i class="bi bi-newspaper"></i>
                <h4>Belum Ada Berita</h4>
                <p>Berita akan muncul di sini setelah diterbitkan.</p>
            </div>
        <?php endif; ?>

    </div>
</section><!-- CTA -->
<section class="cta-section">
    <div class="container text-center">

        <h2>Siap Menemukan Perjalanan Terbaik?</h2>

        <p>
            Gunakan RouteMate untuk membandingkan pilihan
            perjalanan bus dengan lebih mudah.
        </p>

        <?php if (session()->get('logged_in')): ?>
            <div class="d-flex justify-content-center flex-wrap gap-3">
                <a class="btn btn-lg platform-logo-btn btn-redbus brand-cta" href="https://www.redbus.id/" target="_blank" rel="noopener" aria-label="Cari di redBus" title="Cari di redBus"><?= platform_logo('redbus', 'redBus') ?></a>
                <a class="btn btn-lg platform-logo-btn btn-traveloka brand-cta" href="https://www.traveloka.com/id-id/bus-and-shuttle" target="_blank" rel="noopener" aria-label="Cari di Traveloka" title="Cari di Traveloka"><?= platform_logo('traveloka', 'Traveloka') ?></a>
                <a class="btn btn-lg platform-logo-btn btn-tiket brand-cta" href="https://www.tiket.com/bus-travel" target="_blank" rel="noopener" aria-label="Cari di tiket.com" title="Cari di tiket.com"><?= platform_logo('tiket', 'tiket.com') ?></a>
            </div>
        <?php else: ?>
            <p class="text-white-50 small mb-3">Masuk atau daftar akun untuk membuka tautan pemesanan di redBus, Traveloka, dan tiket.com.</p>
            <div class="d-flex justify-content-center flex-wrap gap-2">
                <a class="btn btn-warning btn-lg" href="<?= esc(site_url('login'), 'attr') ?>">Masuk</a>
                <a class="btn btn-outline-light btn-lg" href="<?= esc(site_url('register'), 'attr') ?>">Daftar</a>
            </div>
        <?php endif; ?>

    </div>
</section>

<?= $this->endSection() ?>
