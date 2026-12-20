<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .page-header {
        background: var(--navy);
        color: white;
        padding: 50px 0 90px;
    }

    .page-header h1 {
        font-size: 32px;
        font-weight: 800;
    }

    .page-header p {
        color: #c5d3ea;
        margin: 8px 0 0;
    }

    .result-section {
        margin-top: -50px;
        padding-bottom: 80px;
        position: relative;
        z-index: 2;
    }

    .stat-card {
        background: white;
        border: 1px solid #e5eaf2;
        border-radius: 14px;
        padding: 18px 20px;
        height: 100%;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }

    .stat-card small {
        color: #718096;
        display: block;
        margin-bottom: 6px;
    }

    .stat-card h4 {
        color: var(--navy);
        font-weight: 800;
        margin: 0;
        font-size: 20px;
    }

    .stat-card.best {
        border-color: #2e9d5b;
    }

    .stat-card.best h4 {
        color: #1f7a43;
    }

    .bus-card.cheapest {
        border: 2px solid #2e9d5b;
    }

    .bus-card:hover {
        transform: none;
    }

    .facility-text {
        color: #718096;
        font-size: 13px;
    }

    .duration-text {
        color: #718096;
        font-size: 12px;
        text-align: center;
    }
</style>

<!-- HEADER -->
<section class="page-header">
    <div class="container">
        <h1>
            <?php if (!empty($originName) && !empty($destName)): ?>
                <?= esc($originName) ?>
                <i class="bi bi-arrow-right"></i>
                <?= esc($destName) ?>
            <?php else: ?>
                Cari Tiket Bus
            <?php endif; ?>
        </h1>
        <p>
            <?php if (!empty($originName) && !empty($destName) && !empty($date)): ?>
                Keberangkatan <?= esc(date('d/m/Y', strtotime($date))) ?>
            <?php else: ?>
                Pilih kota asal, kota tujuan, dan tanggal keberangkatan.
            <?php endif; ?>
        </p>
    </div>
</section>

<section class="result-section">
    <div class="container">

        <!-- FORM PENCARIAN -->
        <div class="search-card mb-4">
            <form action="<?= site_url('bus/search') ?>" method="get">
                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label">Kota Asal</label>
                        <select name="origin" class="form-select" required>
                            <option value="">Pilih kota asal</option>
                            <?php foreach ($cities as $city): ?>
                                <option value="<?= esc($city['id']) ?>"
                                    <?= ((int) $city['id'] === (int) $origin) ? 'selected' : '' ?>>
                                    <?= esc($city['city_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Kota Tujuan</label>
                        <select name="destination" class="form-select" required>
                            <option value="">Pilih kota tujuan</option>
                            <?php foreach ($cities as $city): ?>
                                <option value="<?= esc($city['id']) ?>"
                                    <?= ((int) $city['id'] === (int) $destination) ? 'selected' : '' ?>>
                                    <?= esc($city['city_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tanggal Berangkat</label>
                        <input type="date"
                            name="date"
                            class="form-control"
                            min="<?= date('Y-m-d') ?>"
                            value="<?= esc($date) ?>"
                            required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Urutkan</label>
                        <select name="sort" class="form-select">
                            <?php foreach ($sortOptions as $value => $label): ?>
                                <option value="<?= esc($value) ?>"
                                    <?= ($sort === $value) ? 'selected' : '' ?>>
                                    <?= esc($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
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

        <?php if (!empty($errors)): ?>

            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

        <?php elseif ($searched && empty($schedules)): ?>

            <div class="empty-state text-center">
                <i class="bi bi-calendar-x"></i>
                <h4>Jadwal Tidak Ditemukan</h4>
                <p>
                    Belum ada jadwal bus untuk rute dan tanggal ini.
                    Coba ganti tanggal atau pilih rute lain.
                </p>
            </div>

        <?php elseif ($searched): ?>

            <!-- RINGKASAN PERBANDINGAN HARGA -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="stat-card best">
                        <small>Harga termurah</small>
                        <h4>Rp <?= number_format($stats['min'], 0, ',', '.') ?></h4>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <small>Harga termahal</small>
                        <h4>Rp <?= number_format($stats['max'], 0, ',', '.') ?></h4>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <small>Rata-rata harga</small>
                        <h4>Rp <?= number_format($stats['avg'], 0, ',', '.') ?></h4>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <small>Selisih termurah dan termahal</small>
                        <h4>Rp <?= number_format($stats['range'], 0, ',', '.') ?></h4>
                    </div>
                </div>
            </div>

            <p class="text-muted mb-3">
                Ditemukan <strong><?= esc($stats['count']) ?></strong> jadwal bus.
            </p>

            <!-- HASIL PENCARIAN -->
            <div class="row g-4">
                <?php foreach ($schedules as $bus): ?>

                    <?php
                        $departure = strtotime($bus['departure_time']);
                        $arrival   = strtotime($bus['arrival_time']);
                        $minutes   = max(0, (int) round(($arrival - $departure) / 60));
                        $duration  = floor($minutes / 60) . 'j ' . ($minutes % 60) . 'm';
                    ?>

                    <div class="col-12">
                        <div class="bus-card <?= $bus['is_cheapest'] ? 'cheapest' : '' ?>">

                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                <div>
                                    <span class="operator-name"><?= esc($bus['operator_name']) ?></span>
                                    <h5 class="fw-bold mt-2 mb-2"><?= esc($bus['bus_name']) ?></h5>
                                    <span class="bus-type"><?= esc($bus['bus_type']) ?></span>
                                </div>

                                <?php if ($bus['is_cheapest'] && $stats['count'] > 1): ?>
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i> Termurah
                                    </span>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($bus['facilities'])): ?>
                                <div class="facility-text mt-3">
                                    <i class="bi bi-stars"></i>
                                    <?= esc($bus['facilities']) ?>
                                </div>
                            <?php endif; ?>

                            <hr>

                            <div class="route-info">
                                <div>
                                    <small><?= esc($bus['origin_city']) ?></small>
                                    <h5><?= esc(date('H:i', $departure)) ?></h5>
                                </div>

                                <div>
                                    <div class="route-arrow text-center">
                                        <i class="bi bi-arrow-right"></i>
                                    </div>
                                    <div class="duration-text"><?= esc($duration) ?></div>
                                </div>

                                <div class="text-end">
                                    <small><?= esc($bus['destination_city']) ?></small>
                                    <h5><?= esc(date('H:i', $arrival)) ?></h5>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-end mt-4 flex-wrap gap-2">
                                <div>
                                    <small class="text-muted">Harga tiket</small>
                                    <h4 class="price-text mb-0">
                                        Rp <?= number_format((float) $bus['price'], 0, ',', '.') ?>
                                    </h4>

                                    <?php if (!$bus['is_cheapest']): ?>
                                        <small class="text-danger">
                                            +Rp <?= number_format($bus['diff'], 0, ',', '.') ?> dari harga termurah
                                        </small>
                                    <?php endif; ?>
                                </div>

                                <small class="text-muted">
                                    <i class="bi bi-people"></i>
                                    <?= esc($bus['total_seats']) ?> kursi
                                </small>
                            </div>

                        </div>
                    </div>

                <?php endforeach; ?>
            </div>

        <?php endif; ?>

    </div>
</section>

<?= $this->endSection() ?>
