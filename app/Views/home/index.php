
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


<!-- FITUR -->
<section class="feature-section" id="fitur">
    <div class="container">

        <div class="section-heading text-center">
            <span>KENAPA BANDingBUS?</span>
            <h2>Perjalanan Lebih Mudah dan Hemat</h2>
            <p>Semua informasi perjalanan bus dalam satu tempat.</p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="feature-card">
                    <i class="bi bi-cash-stack"></i>
                    <h5>Bandingkan Harga</h5>
                    <p>Bandingkan harga tiket dari berbagai operator bus.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <i class="bi bi-clock-history"></i>
                    <h5>Lihat Jadwal</h5>
                    <p>Temukan jadwal keberangkatan sesuai kebutuhan.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <i class="bi bi-shield-check"></i>
                    <h5>Informasi Terpusat</h5>
                    <p>Informasi bus dan perjalanan lebih mudah ditemukan.</p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- JADWAL BUS -->
<section class="schedule-section" id="jadwal">
    <div class="container">

        <div class="section-heading">
            <span>REKOMENDASI PERJALANAN</span>
            <h2>Jadwal dan Harga Tiket Bus</h2>
            <p>Temukan pilihan perjalanan berdasarkan harga tiket.</p>
        </div>

        <?php if (!empty($schedules)): ?>

            <div class="row g-4">

                <?php foreach ($schedules as $bus): ?>

                    <div class="col-lg-6">

                        <div class="bus-card">

                            <div class="d-flex justify-content-between align-items-start">

                                <div>
                                    <span class="operator-name">
                                        <?= esc($bus['operator_name']) ?>
                                    </span>

                                    <h5 class="fw-bold mt-2">
                                        <?= esc($bus['bus_name']) ?>
                                    </h5>

                                    <span class="bus-type">
                                        <?= esc($bus['bus_type']) ?>
                                    </span>
                                </div>

                                <span class="badge bg-success">
                                    Tersedia
                                </span>

                            </div>

                            <hr>

                            <div class="route-info">

                                <div>
                                    <small>Kota Asal</small>
                                    <h5><?= esc($bus['origin_city']) ?></h5>
                                    <strong>
                                        <?= date('H:i', strtotime($bus['departure_time'])) ?>
                                    </strong>
                                </div>

                                <div class="route-arrow">
                                    <i class="bi bi-arrow-right"></i>
                                </div>

                                <div class="text-end">
                                    <small>Kota Tujuan</small>
                                    <h5><?= esc($bus['destination_city']) ?></h5>
                                    <strong>
                                        <?= date('H:i', strtotime($bus['arrival_time'])) ?>
                                    </strong>
                                </div>

                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4">

                                <div>
                                    <small class="text-muted">Harga mulai</small>

                                    <h4 class="price-text">
                                        Rp <?= number_format((float) $bus['price'], 0, ',', '.') ?>
                                    </h4>
                                </div>

                                <a href="<?= site_url('bus/detail/' . $bus['id']) ?>"
                                   class="btn btn-primary">
                                    Lihat Detail
                                    <i class="bi bi-arrow-right"></i>
                                </a>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="empty-state text-center">
                <i class="bi bi-calendar-x"></i>

                <h4>Belum Ada Jadwal Bus</h4>

                <p>
                    Belum ada jadwal perjalanan yang tersedia.
                    Silakan periksa kembali nanti.
                </p>
            </div>

        <?php endif; ?>

    </div>
</section>


<!-- CTA -->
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
