<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="page-banner page-banner-rute page-banner-sm">
    <div class="container">

        <span class="page-banner-label">
            <i class="bi bi-signpost-split"></i>
            SEMUA RUTE
        </span>

        <h1>Jelajahi Rute Bus Populer</h1>
        <p>Pilih rute untuk melihat jadwal, harga tiket, dan operator bus yang tersedia.</p>

        <form action="<?= site_url('rute') ?>" method="get" class="route-filter mt-4">
            <div class="input-group">
                <input type="search" name="q" class="form-control"
                       placeholder="Cari kota asal atau tujuan, misal: Jakarta"
                       value="<?= esc($keyword) ?>" aria-label="Cari rute">
                <button class="btn btn-warning" type="submit">
                    <i class="bi bi-search"></i> Cari
                </button>
            </div>
        </form>

    </div>
</section>

<section class="route-list-section">
    <div class="container">

        <div class="news-toolbar">
            <h2 class="fw-bold mb-0">Daftar Rute</h2>
            <span class="news-count"><?= (int) $total ?> rute ditemukan</span>
        </div>

        <?php if (!empty($routes)): ?>
            <div class="row g-4">
                <?php foreach ($routes as $route): ?>
                    <div class="col-md-6 col-lg-4">
                        <a href="<?= esc($route['url'], 'attr') ?>" class="route-card">
                            <div class="route-cities">
                                <span><?= esc($route['origin']) ?></span>
                                <i class="bi bi-arrow-right"></i>
                                <span><?= esc($route['destination']) ?></span>
                            </div>
                            <small class="route-meta">
                                <?= esc($route['price_label']) ?>
                                &middot;
                                <?= (int) $route['total_schedules'] > 0
                                    ? (int) $route['total_schedules'] . ' jadwal'
                                    : 'Jadwal belum tersedia' ?>
                            </small>
                            <?php if (!empty($route['estimated_duration'])): ?>
                                <small class="route-meta d-block mt-1">
                                    <i class="bi bi-clock"></i>
                                    <?= esc($route['estimated_duration']) ?>
                                </small>
                            <?php endif; ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($pager !== ''): ?>
                <div class="route-pagination mt-4"><?= $pager ?></div>
            <?php endif; ?>

        <?php else: ?>
            <div class="empty-state text-center">
                <i class="bi bi-signpost"></i>
                <h4>Rute Belum Tersedia</h4>
                <p>
                    <?= $keyword !== ''
                        ? 'Tidak ada rute yang cocok dengan "' . esc($keyword) . '".'
                        : 'Rute akan muncul setelah data jadwal ditambahkan.' ?>
                </p>
                <a href="<?= site_url('rute') ?>" class="btn btn-outline-primary mt-2">Lihat semua rute</a>
            </div>
        <?php endif; ?>

    </div>
</section>

<?= $this->endSection() ?>
