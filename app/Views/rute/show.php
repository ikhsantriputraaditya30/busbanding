<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
$origin      = $route['origin'];
$destination = $route['destination'];
$total       = (int) $route['total_schedules'];
?>

<section class="page-banner page-banner-rute page-banner-sm">
    <div class="container">

        <nav aria-label="breadcrumb" class="route-breadcrumb">
            <ol class="breadcrumb mb-3">
                <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url('rute') ?>">Rute</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($origin) ?> - <?= esc($destination) ?></li>
            </ol>
        </nav>

        <span class="page-banner-label">
            <i class="bi bi-bus-front"></i>
            RUTE BUS
        </span>

        <h1><?= esc($origin) ?> <span class="route-title-arrow">&rarr;</span> <?= esc($destination) ?></h1>
        <p>Jadwal keberangkatan, perkiraan harga tiket, dan operator bus untuk rute ini.</p>

    </div>
</section>

<section class="route-detail-section">
    <div class="container">

        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="route-stat-card">
                    <i class="bi bi-calendar2-check"></i>
                    <strong><?= $total ?></strong>
                    <span>Jadwal tercatat</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="route-stat-card">
                    <i class="bi bi-cash-coin"></i>
                    <strong class="fs-6"><?= esc($priceText) ?></strong>
                    <span>Kisaran harga</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="route-stat-card">
                    <i class="bi bi-clock-history"></i>
                    <strong class="fs-6"><?= esc($route['estimated_duration'] ?: 'Variatif') ?></strong>
                    <span>Estimasi perjalanan</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="route-stat-card">
                    <i class="bi bi-buildings"></i>
                    <strong><?= count($operators) ?><?= count($operators) >= 8 ? '+' : '' ?></strong>
                    <span>Operator tercatat</span>
                </div>
            </div>
        </div>

        <?php if (!empty($route['distance_km'])): ?>
            <p class="route-distance text-muted mb-4">
                <i class="bi bi-signpost-2"></i>
                Jarak rute sekitar <?= number_format((float) $route['distance_km'], 0, ',', '.') ?> km.
            </p>
        <?php endif; ?>

        <?= view('partials/route_map', ['route' => $route]) ?>

        <div class="route-search-card">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Dari</label>
                    <input class="form-control" value="<?= esc($origin) ?>" disabled>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Ke</label>
                    <input class="form-control" value="<?= esc($destination) ?>" disabled>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Tanggal berangkat</label>
                    <input type="date" class="form-control" id="route-search-date"
                           value="<?= esc(substr($schedules[0]['departure_time'] ?? date('Y-m-d', strtotime('+1 day')), 0, 10)) ?>"
                           min="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-7">
                    <a href="<?= esc($searchUrl, 'attr') ?>" id="route-search-button" class="btn btn-warning w-100 btn-lg">
                        <i class="bi bi-search"></i>
                        Bandingkan Tiket <?= esc($origin) ?> - <?= esc($destination) ?>
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-lg-8">

                <div class="route-content-card">
                    <div class="news-toolbar">
                        <h2 class="fw-bold mb-0">Jadwal Terdekat</h2>
                        <span class="news-count"><?= count($schedules) ?>/<?= $total ?> ditampilkan</span>
                    </div>

                    <?php if (!empty($schedules)): ?>
                        <div class="table-responsive route-schedule-card">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Berangkat</th>
                                        <th>Tiba</th>
                                        <th>Operator / Armada</th>
                                        <th>Harga</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($schedules as $schedule): ?>
                                        <?php
                                        $departure = strtotime($schedule['departure_time']);
                                        $arrival   = !empty($schedule['arrival_time']) ? strtotime($schedule['arrival_time']) : false;
                                        $dayUrl    = site_url('compare') . '?' . http_build_query([
                                            'origin_city_id'      => $route['origin_city_id'],
                                            'destination_city_id' => $route['destination_city_id'],
                                            'departure_date'      => date('Y-m-d', $departure),
                                        ]);
                                        ?>
                                        <tr>
                                            <td>
                                                <strong><?= $departure ? date('H:i', $departure) : '-' ?></strong>
                                                <div class="small text-muted"><?= $departure ? date('d-m-Y', $departure) : '-' ?></div>
                                            </td>
                                            <td>
                                                <?= $arrival ? date('H:i', $arrival) : '-' ?>
                                                <?php if ($arrival && date('Y-m-d', $arrival) !== date('Y-m-d', $departure)): ?>
                                                    <div class="small text-muted">+<?= ceil(($arrival - $departure) / 86400) ?> hari</div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <strong><?= esc($schedule['operator_name']) ?></strong>
                                                <div class="small text-muted">
                                                    <?= esc($schedule['bus_name']) ?>
                                                    <?php if (!empty($schedule['bus_type'])): ?>
                                                        &middot; <?= esc($schedule['bus_type']) ?>
                                                    <?php endif; ?>
                                                </div>
                                                <?php if ((int) $schedule['platform_count'] > 0): ?>
                                                    <span class="badge bg-success-subtle text-success mt-1">
                                                        <i class="bi bi-link-45deg"></i>
                                                        <?= (int) $schedule['platform_count'] ?> tautan pemesanan
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <strong>Rp <?= number_format((float) $schedule['price'], 0, ',', '.') ?></strong>
                                                <?php if (!empty($schedule['price_max']) && (float) $schedule['price_max'] > (float) $schedule['price']): ?>
                                                    <div class="small text-muted">s.d. Rp <?= number_format((float) $schedule['price_max'], 0, ',', '.') ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <a href="<?= esc($dayUrl, 'attr') ?>" class="btn btn-sm btn-outline-primary">
                                                    Lihat
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state text-center">
                            <i class="bi bi-calendar-x"></i>
                            <h4>Belum Ada Jadwal Mendatang</h4>
                            <p>Coba pilih tanggal lain pada form di atas.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="route-content-card mt-4">
                    <h2 class="fw-bold mb-3">Pertanyaan Umum</h2>
                    <div class="accordion" id="routeFaq">
                        <?php foreach ($faq as $index => $item): ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq-heading-<?= $index ?>">
                                    <button class="accordion-button<?= $index > 0 ? ' collapsed' : '' ?>" type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#faq-collapse-<?= $index ?>"
                                            aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>"
                                            aria-controls="faq-collapse-<?= $index ?>">
                                        <?= esc($item['question']) ?>
                                    </button>
                                </h2>
                                <div id="faq-collapse-<?= $index ?>"
                                     class="accordion-collapse collapse<?= $index === 0 ? ' show' : '' ?>"
                                     aria-labelledby="faq-heading-<?= $index ?>"
                                     data-bs-parent="#routeFaq">
                                    <div class="accordion-body"><?= esc($item['answer']) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>

            <div class="col-lg-4">

                <div class="route-content-card">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-buildings text-primary"></i>
                        Operator di Rute Ini
                    </h5>

                    <?php if (!empty($operators)): ?>
                        <ul class="list-unstyled mb-0 route-operator-list">
                            <?php foreach ($operators as $operator): ?>
                                <li>
                                    <div>
                                        <strong><?= esc($operator['operator_name']) ?></strong>
                                        <small><?= (int) $operator['total_schedules'] ?> jadwal</small>
                                    </div>
                                    <span>
                                        Rp <?= number_format((float) $operator['min_price'], 0, ',', '.') ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted mb-0">Belum ada operator terverifikasi.</p>
                    <?php endif; ?>
                </div>

                <?php if (!empty($related)): ?>
                    <div class="route-content-card mt-4">
                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-diagram-3 text-primary"></i>
                            Rute Terkait
                        </h5>
                        <div class="d-grid gap-2">
                            <?php foreach ($related as $item): ?>
                                <a href="<?= esc($item['url'], 'attr') ?>" class="route-related-link">
                                    <span><?= esc($item['origin']) ?> &rarr; <?= esc($item['destination']) ?></span>
                                    <small>
                                        <?= $item['min_price'] === null
                                            ? 'Jadwal belum tersedia'
                                            : 'Rp ' . number_format((float) $item['min_price'], 0, ',', '.') ?>
                                    </small>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="route-content-card mt-4">
                    <h5 class="fw-bold mb-2">
                        <i class="bi bi-shield-check text-primary"></i>
                        Catatan
                    </h5>
                    <p class="small text-muted mb-0">
                        Harga dan jadwal bersifat indikatif dan dapat berubah. Cek kembali
                        ke platform pemesanan resmi sebelum membeli tiket.
                    </p>
                    <?php if (!empty($route['scraped_at'])): ?>
                        <p class="small text-muted mt-2 mb-0">
                            Data terakhir diperbarui: <?= date('d-m-Y H:i', strtotime($route['scraped_at'])) ?> WIB.
                        </p>
                    <?php endif; ?>
                </div>

            </div>
        </div>

    </div>
</section>

<script>
(function () {
    var input = document.getElementById('route-search-date');
    var link  = document.getElementById('route-search-button');
    if (!input || !link) { return; }

    input.addEventListener('change', function () {
        var url = new URL(link.href, window.location.origin);
        url.searchParams.set('departure_date', input.value);
        link.href = url.toString();
    });
})();
</script>

<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => site_url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Rute', 'item' => site_url('rute')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $origin . ' - ' . $destination, 'item' => site_url('rute/' . $canonical)],
            ],
        ],
        [
            '@type'      => 'FAQPage',
            'mainEntity' => array_map(static fn ($item) => [
                '@type'          => 'Question',
                'name'           => $item['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['answer']],
            ], $faq),
        ],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
</script>

<?= $this->endSection() ?>
