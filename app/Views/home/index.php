
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-7">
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

            <form action="<?= site_url('compare') ?>" method="get">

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


<!-- BERITA -->
<section class="news-section" id="berita">
    <div class="container">

        <div class="section-heading text-center">
            <span>BERITA BUS</span>
            <h2>Kabar dan Tips Seputar Perjalanan Bus</h2>
            <p>Informasi terbaru untuk perjalananmu.</p>
        </div>

        <?php if (!empty($news)): ?>
            <div class="row g-4">
                <?php foreach ($news as $n): ?>
                <div class="col-md-4">
                    <a href="<?= site_url('berita/' . $n['id']) ?>" class="news-card">
                        <div class="news-thumb"><i class="bi bi-newspaper"></i></div>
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
            Gunakan BandingBus untuk membandingkan pilihan
            perjalanan bus dengan lebih mudah.
        </p>

        <a href="#pencarian" class="btn btn-warning btn-lg">
            Mulai Cari Tiket
        </a>

    </div>
</section>

<?= $this->endSection() ?>
