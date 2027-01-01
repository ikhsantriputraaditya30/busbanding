<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">
<style>
    .jm-hero { background: linear-gradient(135deg, #102b50, #1d4ed8); color: #fff; padding: 44px 0 36px; }
    .jm-hero h1 { font-weight: 800; margin: 8px 0 6px; }
    .jm-hero p { margin: 0; opacity: .9; }
    .jm-chip { display: inline-flex; gap: 6px; align-items: center; font-size: .8rem; font-weight: 700; letter-spacing: .06em; padding: 6px 12px; border-radius: 999px; background: rgba(255,255,255,.14); border: 1px solid rgba(255,255,255,.3); }
    .route-breadcrumb .breadcrumb { margin-bottom: 12px; }
    .jm-wrap { padding: 28px 0 56px; background: #f4f7fb; }
    .jm-dates { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; }
    .jm-dates a { padding: 8px 14px; border-radius: 999px; background: #fff; border: 1px solid #d5dde9; color: #102b50; text-decoration: none; font-weight: 600; font-size: .9rem; }
    .jm-dates a.active { background: #102b50; color: #fff; border-color: #102b50; }
    #routeMap { height: 380px; border-radius: 14px; border: 1px solid #d5dde9; margin-bottom: 20px; z-index: 1; }
    .jm-count { color: #55657d; font-size: .85rem; background: #fff; border: 1px solid #d5dde9; border-radius: 999px; padding: 5px 12px; }
    .jm-list { display: grid; gap: 14px; }
    .jm-card { background: #fff; border: 2px solid transparent; border-radius: 14px; padding: 16px; display: grid; grid-template-columns: 1.4fr 1fr; gap: 16px; box-shadow: 0 2px 10px rgba(16,43,80,.06); }
    .jm-card.active { border-color: #ffca28; }
    .jm-time { display: flex; align-items: center; gap: 10px; font-size: 1.5rem; font-weight: 800; color: #102b50; }
    .jm-time small { font-size: .75rem; font-weight: 600; color: #667; }
    .jm-line { flex: 1; height: 2px; background: #cfd8e6; min-width: 40px; }
    .jm-dur { text-align: center; font-size: .78rem; color: #667; }
    .jm-op { font-weight: 700; color: #102b50; margin-top: 6px; }
    .jm-class { color: #55657d; font-size: .9rem; }
    .jm-points { color: #55657d; font-size: .82rem; margin-top: 4px; }
    .jm-price { font-size: 1.35rem; font-weight: 800; color: #102b50; }
    .jm-badge { display: inline-block; font-size: .72rem; font-weight: 700; padding: 3px 9px; border-radius: 999px; margin-left: 6px; vertical-align: middle; }
    .jm-badge.cheap { background: #dcfce7; color: #166534; }
    .jm-actions { display: grid; grid-template-columns: repeat(auto-fit, minmax(96px, 1fr)); gap: 7px; margin-top: 10px; }
    .jm-actions a { color: #fff; font-size: .82rem; font-weight: 700; border-radius: 9px; padding: 7px 4px; text-align: center; text-decoration: none; display: flex; align-items: center; justify-content: center; min-height: 42px; }
    .jm-actions a:hover { filter: brightness(1.12); color: #fff; }
    .jm-redbus { background: #d9272e; } .jm-traveloka { background: #1677d2; } .jm-tiket { background: #0064d2; }
    .jm-note-op { color: #55657d; font-size: .8rem; margin-top: 6px; }
    .jm-bus { display: flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 50%; background: #f59e0b; color: #102b50; border: 3px solid #ffffff; font-size: 17px; box-shadow: 0 3px 10px rgba(16,43,80,.35); }
    .jm-lock { margin-top: 10px; padding: 10px 12px; border-radius: 9px; background: #fff3cd; color: #7a5b00; font-size: .85rem; }
    .jm-lockbox { margin-top: 14px; padding: 22px; border-radius: 14px; background: #fff; border: 2px dashed #f59e0b; text-align: center; }
    .jm-showmap { background: none; border: 0; padding: 0; margin-top: 8px; color: #1d4ed8; font-weight: 600; font-size: .85rem; cursor: pointer; }
    .jm-note { font-size: .82rem; color: #55657d; margin-top: 22px; line-height: 1.6; }
    @media (max-width: 767px) {
        .jm-card { grid-template-columns: 1fr; }
        #routeMap { height: 320px; }
        .jm-dates { flex-wrap: nowrap; overflow-x: auto; padding-bottom: 8px; -webkit-overflow-scrolling: touch; }
        .jm-dates a { flex: 0 0 auto; }
    }
</style>

<?php
$origin      = $route['origin'];
$destination = $route['destination'];
$total       = (int) $route['total_schedules'];
$days        = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
$mons        = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
?>

<section class="jm-hero">
    <div class="container">

        <nav aria-label="breadcrumb" class="route-breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url('rute') ?>">Rute</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($origin) ?> - <?= esc($destination) ?></li>
            </ol>
        </nav>

        <span class="jm-chip"><i class="bi bi-geo-alt-fill"></i> <?= esc(strtoupper($origin)) ?> &rarr; <?= esc(strtoupper($destination)) ?></span>
        <h1>Bus <?= esc($origin) ?> ke <?= esc($destination) ?></h1>
        <p>Bandingkan jam, titik naik, dan harga, lalu lanjut pesan di redBus, Traveloka, atau tiket.com.</p>

    </div>
</section>

<section class="jm-wrap">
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
            <p class="route-distance text-muted mb-3">
                <i class="bi bi-signpost-2"></i>
                Jarak rute sekitar <?= number_format((float) $route['distance_km'], 0, ',', '.') ?> km.
            </p>
        <?php endif; ?>

        <?php if (!empty($dates)): ?>
            <div class="jm-dates">
                <?php foreach ($dates as $d): $ts = strtotime($d); ?>
                    <a href="?date=<?= esc($d, 'url') ?>" class="<?= $d === $selectedDate ? 'active' : '' ?>">
                        <?= $days[(int) date('w', $ts)] ?>, <?= (int) date('j', $ts) ?> <?= $mons[(int) date('n', $ts) - 1] ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($pastFallback)): ?>
            <div class="alert alert-info py-2 px-3 small mb-3">
                <i class="bi bi-info-circle"></i>
                Belum ada jadwal mendatang untuk rute ini. Menampilkan jadwal terakhir yang tersedia.
            </div>
        <?php endif; ?>

        <?php if (!empty($mapData)): ?>
            <div id="routeMap" aria-label="Peta rute <?= esc($origin, 'attr') ?> ke <?= esc($destination, 'attr') ?>"></div>
        <?php endif; ?>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <h2 class="fw-bold mb-0" style="color:#102b50;font-size:1.5rem;">Jadwal Terdekat</h2>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="jm-count"><?= count($schedules) ?>/<?= $total ?> ditampilkan</span>
                <a class="btn btn-sm btn-warning fw-bold" href="<?= esc($searchUrl, 'attr') ?>">
                    <i class="bi bi-search"></i>
                    Bandingkan Tiket
                </a>
            </div>
        </div>

        <?php if (!empty($schedules)): ?>
            <div class="jm-list">
                <?php foreach ($schedules as $schedule): ?>
                    <?php
                    $dep    = (int) $schedule['dep_ts'];
                    $arr    = $schedule['arr_ts'];
                    $dayUrl = site_url('compare') . '?' . http_build_query([
                        'origin_city_id'      => $route['origin_city_id'],
                        'destination_city_id' => $route['destination_city_id'],
                        'departure_date'      => date('Y-m-d', $dep),
                    ]);
                    ?>
                    <article class="jm-card" data-id="<?= (int) $schedule['id'] ?>">
                        <div>
                            <div class="jm-time">
                                <div><?= $dep ? date('H:i', $dep) : '-' ?></div>
                                <div class="jm-line"></div>
                                <div>
                                    <?= $arr ? date('H:i', $arr) : '-' ?>
                                    <?php if ((int) $schedule['day_diff'] > 0): ?><small>+<?= (int) $schedule['day_diff'] ?> hari</small><?php endif; ?>
                                </div>
                            </div>
                            <div class="jm-dur"><?= esc($schedule['duration_text'] ?: 'Estimasi variatif') ?></div>
                            <div class="jm-op">
                                <?= esc($schedule['operator_name']) ?>
                                <?php if (!empty($schedule['cheapest'])): ?><span class="jm-badge cheap">Termurah</span><?php endif; ?>
                            </div>
                            <div class="jm-class">
                                <?= esc($schedule['bus_name']) ?>
                                <?php if (!empty($schedule['bus_type'])): ?>
                                    &middot; <?= esc($schedule['bus_type']) ?>
                                <?php endif; ?>
                                <?php if (!empty($schedule['total_seats'])): ?>
                                    &middot; <?= (int) $schedule['total_seats'] ?> kursi
                                <?php endif; ?>
                            </div>
                            <div class="jm-points">
                                <i class="bi bi-geo-alt"></i> <?= esc($origin) ?> &rarr; <?= esc($destination) ?>
                            </div>
                            <?php if ((int) $schedule['platform_count'] > 0): ?>
                                <div class="jm-note-op">
                                    <i class="bi bi-link-45deg"></i> <?= (int) $schedule['platform_count'] ?> tautan pemesanan tersedia
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($mapData)): ?>
                                <button type="button" class="jm-showmap" data-id="<?= (int) $schedule['id'] ?>">
                                    <i class="bi bi-map"></i> Lihat di peta
                                </button>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div class="jm-price">
                                Rp <?= number_format((float) $schedule['price'], 0, ',', '.') ?>
                                <small class="text-muted fs-6">/ kursi</small>
                            </div>
                            <?php if (!empty($schedule['price_max']) && (float) $schedule['price_max'] > (float) $schedule['price']): ?>
                                <div class="small text-muted">s.d. Rp <?= number_format((float) $schedule['price_max'], 0, ',', '.') ?></div>
                            <?php endif; ?>

                            <?php if (!empty($loggedIn)): ?>
                                <?php if (!empty($schedule['platform_links'])): ?>
                                    <div class="jm-actions">
                                        <?php foreach ($schedule['platform_links'] as $code => $platform): ?>
                                            <a class="platform-logo-btn <?= esc($platform['class'], 'attr') ?>"
                                               href="<?= esc(platform_url_for($platform, $schedule), 'attr') ?>"
                                               target="_blank" rel="noopener noreferrer"
                                               aria-label="Pesan lewat <?= esc($platform['label'], 'attr') ?>"
                                               title="Pesan lewat <?= esc($platform['label'], 'attr') ?>">
                                                <?= platform_logo($code, $platform['label']) ?>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <a href="<?= esc($dayUrl, 'attr') ?>" class="btn btn-sm btn-outline-primary mt-2">
                                        Lihat jadwal
                                    </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="jm-lock">
                                    <i class="bi bi-lock-fill"></i>
                                    <a href="<?= esc(site_url('login'), 'attr') ?>">Masuk</a> untuk membuka tombol pemesanan di redBus, Traveloka, dan tiket.com.
                                </div>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if (empty($loggedIn)): ?>
                <div class="jm-lockbox">
                    <i class="bi bi-lock-fill fs-3" style="color:#f59e0b;"></i>
                    <h3 class="h5 fw-bold mt-2">
                        <?= ($hiddenCount ?? 0) > 0
                            ? 'Masih ada ' . (int) $hiddenCount . ' jadwal lainnya'
                            : 'Ingin memesan tiket?' ?>
                    </h3>
                    <p class="text-muted mb-3">
                        Masuk atau daftar akun untuk melihat semua jadwal dan membuka tombol pemesanan
                        di redBus, Traveloka, dan tiket.com.
                    </p>
                    <a class="btn btn-primary btn-sm" href="<?= esc(site_url('login'), 'attr') ?>">Masuk</a>
                    <a class="btn btn-outline-primary btn-sm" href="<?= esc(site_url('register'), 'attr') ?>">Daftar</a>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="empty-state text-center">
                <i class="bi bi-calendar-x"></i>
                <h4>Belum Ada Jadwal Mendatang</h4>
                <p>Coba pilih tanggal lain pada pilihan tanggal di atas.</p>
            </div>
        <?php endif; ?>

        <p class="jm-note">
            Harga dan jadwal bersifat indikatif dan dapat berubah. Tombol membuka halaman pemesanan
            di platform; kursi, harga akhir, dan ketersediaan dipilih di sana. Lokasi di peta adalah
            perkiraan, dan garis putus-putus hanya ilustrasi jalur perjalanan.
        </p>

    </div>
</section>

<?= $this->include('bus_route/feedback', ['routeKey' => $routeKey]) ?>

<?php if (!empty($mapData)): ?>
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
var RM = <?= json_encode($mapData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;

(function () {
    var el = document.getElementById('routeMap');
    if (!el || typeof L === 'undefined') { return; }

    var map = L.map('routeMap', { scrollWheelZoom: false }).setView([-7.1, 109.7], 6);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    var layer = L.layerGroup().addTo(map);

    function pin(point, color, label) {
        L.circleMarker([point.lat, point.lng], {
            radius: 9, color: '#ffffff', weight: 2, fillColor: color, fillOpacity: 1
        }).bindPopup('<strong>' + label + '</strong><br>' + point.name).addTo(layer);
    }

    var busTimer = null;
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function stopBus() {
        if (busTimer) { cancelAnimationFrame(busTimer); busTimer = null; }
    }

    function runBus(pts) {
        var segs = [], total = 0, i;
        for (i = 0; i < pts.length - 1; i++) {
            var d = map.distance(pts[i], pts[i + 1]);
            segs.push(d);
            total += d;
        }
        var icon = L.divIcon({
            className: 'jm-bus',
            html: '<i class="bi bi-bus-front-fill"></i>',
            iconSize: [34, 34],
            iconAnchor: [17, 17]
        });
        var bus = L.marker(pts[0], { icon: icon, zIndexOffset: 1000, interactive: false }).addTo(layer);
        if (reduceMotion || total === 0) { return; }

        var travel = 16000, pause = 1500, start = null;
        function step(ts) {
            if (start === null) { start = ts; }
            var t = Math.min(1, ((ts - start) % (travel + pause)) / travel);
            var dist = t * total, acc = 0, idx = 0;
            while (idx < segs.length - 1 && acc + segs[idx] < dist) { acc += segs[idx]; idx++; }
            var f = segs[idx] ? Math.min(1, (dist - acc) / segs[idx]) : 0;
            var p = pts[idx], q = pts[idx + 1];
            bus.setLatLng([p[0] + (q[0] - p[0]) * f, p[1] + (q[1] - p[1]) * f]);
            busTimer = requestAnimationFrame(step);
        }
        busTimer = requestAnimationFrame(step);
    }

    function show(id) {
        var s = RM.schedules && RM.schedules[id];
        var a = RM.terminals[s ? s.from : 'origin'];
        var b = RM.terminals[s ? s.to : 'destination'];
        if (!a || !b) { return; }

        stopBus();
        layer.clearLayers();
        var pts = [[a.lat, a.lng]].concat(RM.waypoints || []).concat([[b.lat, b.lng]]);
        L.polyline(pts, { color: '#1d4ed8', weight: 4, opacity: 0.8, dashArray: '8 8' }).addTo(layer);
        pin(a, '#102b50', 'Naik');
        L.circleMarker([b.lat, b.lng], { radius: 8, color: '#102b50', weight: 3, fillColor: '#ffffff', fillOpacity: 1 })
            .bindPopup('<strong>Turun</strong><br>' + b.name).addTo(layer);
        runBus(pts);
        map.fitBounds(pts, { padding: [30, 30] });

        var cards = document.querySelectorAll('.jm-card');
        for (var i = 0; i < cards.length; i++) {
            cards[i].classList.toggle('active', cards[i].getAttribute('data-id') === String(id));
        }
    }

    var buttons = document.querySelectorAll('.jm-showmap');
    for (var i = 0; i < buttons.length; i++) {
        buttons[i].addEventListener('click', function () {
            show(this.getAttribute('data-id'));
            document.getElementById('routeMap').scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    }

    var first = document.querySelector('.jm-card');
    if (first) { show(first.getAttribute('data-id')); } else { show(null); }
})();
</script>
<?php endif; ?>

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
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
</script>

<?= $this->endSection() ?>
