<?php helper('platform') ?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perbandingan Tiket Bus - RouteMate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #0f131a; color: #e6edf3; }
        .filter-card { background-color: #181e29; border: 1px solid #2a3344; border-radius: 16px; }
        .filter-card .form-label { color: #9fb0c7; font-size: 0.85rem; }
        .filter-card .form-select, .filter-card .form-control { background-color: #10151d; color: #e6edf3; border-color: #2d3748; }
        .bus-card { background-color: #181e29; border: 1px solid #262f3f; border-radius: 18px; padding: 18px; height: 100%; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.15s ease, border-color 0.15s ease; }
        .bus-card:hover { transform: translateY(-2px); border-color: #3b82f6; }
        .operator-badge { background-color: #ffffff; color: #111827; font-weight: 700; font-size: 0.85rem; padding: 5px 10px; border-radius: 8px; display: inline-flex; align-items: center; gap: 6px; }
        .price-text { font-size: 1.35rem; font-weight: 800; color: #ffffff; }
        .timeline-row { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin: 14px 0 10px; }
        .timeline-line { flex: 1; border-top: 1px dashed #475569; position: relative; text-align: center; }
        .timeline-duration { display: inline-block; background-color: #181e29; color: #94a3b8; font-size: 0.75rem; padding: 0 6px; transform: translateY(-55%); }
        .rating-box { background-color: #12261e; border: 1px solid #1f4d3a; border-radius: 8px; overflow: hidden; text-align: center; min-width: 52px; }
        .rating-score { background-color: #16a34a; color: #ffffff; font-size: 0.78rem; font-weight: 700; padding: 2px 6px; }
        .rating-count { color: #86efac; font-size: 0.72rem; font-weight: 600; padding: 2px 6px; }
        .facility-row { display: flex; flex-wrap: wrap; gap: 6px; color: #cbd5e1; font-size: 0.76rem; margin: 10px 0; }
        .facility-pill { background-color: #222b3a; border-radius: 8px; padding: 4px 8px; }
        .tag-pill { background-color: #1e293b; color: #93c5fd; border: 1px solid #2b3a55; border-radius: 8px; padding: 4px 10px; font-size: 0.76rem; font-weight: 600; }
        .photo-strip { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-top: 12px; margin-bottom: 14px; }
        .photo-box { position: relative; height: 66px; border-radius: 10px; overflow: hidden; border: 1px solid #2e3a4e; background-color: #10151d; }
        .photo-box img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .photo-more-overlay { position: absolute; inset: 0; background: rgba(15, 23, 42, 0.78); color: #f8fafc; font-weight: 700; font-size: 0.76rem; display: flex; align-items: center; justify-content: center; text-align: center; padding: 4px; }
        .btn-book-platform { background-color: #2563eb; color: #ffffff; font-weight: 600; border: none; border-radius: 10px; padding: 10px 14px; width: 100%; text-decoration: none; display: inline-block; text-align: center; }
        .btn-book-platform:hover { background-color: #1d4ed8; color: #ffffff; }

        .platform-actions { display: grid; grid-template-columns: repeat(auto-fit, minmax(96px, 1fr)); gap: 7px; margin-top: 12px; }
        .platform-actions a { color: #fff; font-size: .82rem; font-weight: 700; border-radius: 9px; padding: 6px; text-align: center; text-decoration: none; display: flex; align-items: center; justify-content: center; min-height: 42px; }
        .platform-logo-chip { display: inline-flex; align-items: center; justify-content: center; max-width: 100%; padding: 3px 6px; border-radius: 6px; background: #fff; box-sizing: border-box; line-height: 0; }
        .platform-logo-chip img { display: block; width: auto; max-width: 100%; height: 16px; object-fit: contain; }
        .btn-redbus { background: #d9272e; }
        .btn-traveloka { background: #1677d2; }
        .btn-tiket { background: #0064d2; }
        .platform-actions a:hover { filter: brightness(1.12); color: #fff; }
        .demo-note { color: #fbbf24; font-size: .75rem; margin-top: 8px; }
        .lock-box { margin-top: 12px; padding: 14px; border-radius: 12px; border: 2px dashed #f59e0b; background: rgba(245, 158, 11, 0.08); text-align: center; }
        .lock-box p { margin: 0 0 10px; color: #fcd34d; font-size: .85rem; }
        .lock-actions { display: flex; justify-content: center; gap: 8px; }
        .lock-actions a { font-size: .82rem; font-weight: 700; border-radius: 8px; padding: 8px 16px; text-decoration: none; }
        .lock-login { background: #2563eb; color: #fff; }
        .lock-register { border: 1px solid #93c5fd; color: #bfdbfe; }
        .lock-login:hover { background: #1d4ed8; color: #fff; }
        .lock-register:hover { background: rgba(147, 197, 253, 0.12); color: #fff; }
        .guest-banner { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; background: #1e293b; border: 1px solid #f59e0b; color: #fde68a; border-radius: 14px; padding: 14px 18px; margin-bottom: 18px; font-size: .9rem; }

    </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="mb-0 fw-bold text-white">Perbandingan Tiket Bus</h2>
            <div class="text-secondary small">Pilih jadwal &amp; langsung buka aplikasi/situs pemesanan tujuan</div>
        </div>
        <div class="btn-group">
            <a href="?origin_city_id=<?= esc((string) ($originId ?? ''), 'url') ?>&amp;destination_city_id=<?= esc((string) ($destinationId ?? ''), 'url') ?>&amp;departure_date=<?= esc((string) ($departureDate ?? ''), 'url') ?>&amp;sort=price_asc" class="btn btn-outline-light btn-sm <?= ($sortBy ?? '') === 'price_asc' ? 'active' : '' ?>">Termurah</a>
            <a href="?origin_city_id=<?= esc((string) ($originId ?? ''), 'url') ?>&amp;destination_city_id=<?= esc((string) ($destinationId ?? ''), 'url') ?>&amp;departure_date=<?= esc((string) ($departureDate ?? ''), 'url') ?>&amp;sort=departure_asc" class="btn btn-outline-light btn-sm <?= ($sortBy ?? '') === 'departure_asc' ? 'active' : '' ?>">Jam Berangkat</a>
        </div>
    </div>

    <?php if (empty($loggedIn)): ?>
        <div class="guest-banner">
            <span>🔒 Masuk atau daftar akun terlebih dahulu untuk memesan tiket di redBus, Traveloka, dan tiket.com.</span>
            <span class="lock-actions">
                <a class="lock-login" href="<?= esc(site_url('login'), 'attr') ?>">Masuk</a>
                <a class="lock-register" href="<?= esc(site_url('register'), 'attr') ?>">Daftar</a>
            </span>
        </div>
    <?php endif; ?>

    <form method="get" class="filter-card p-3 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Kota Asal</label>
                <select name="origin_city_id" class="form-select">
                    <option value="">Semua Kota Asal</option>
                    <?php foreach (($cities ?? []) as $city): ?>
                        <option value="<?= esc((string) $city['id']) ?>" <?= (string) ($originId ?? '') === (string) $city['id'] ? 'selected' : '' ?>>
                            <?= esc($city['city_label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Kota Tujuan</label>
                <select name="destination_city_id" class="form-select">
                    <option value="">Semua Kota Tujuan</option>
                    <?php foreach (($cities ?? []) as $city): ?>
                        <option value="<?= esc((string) $city['id']) ?>" <?= (string) ($destinationId ?? '') === (string) $city['id'] ? 'selected' : '' ?>>
                            <?= esc($city['city_label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Berangkat</label>
                <input type="date" name="departure_date" class="form-control" value="<?= esc((string) ($departureDate ?? '')) ?>">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <input type="hidden" name="sort" value="<?= esc((string) ($sortBy ?? 'price_asc')) ?>">
                <button type="submit" class="btn btn-primary w-100 fw-semibold">Bandingkan Jadwal</button>
                <a href="?" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <?php if (empty($schedules)): ?>
        <div class="alert alert-dark border-secondary text-light">Belum ada jadwal bus yang tersedia untuk filter ini.</div>
    <?php else: ?>
        <?php
            $defaultExtPhotos = [
                'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=600&q=75',
                'https://images.unsplash.com/photo-1570125909232-eb263c1880e7?auto=format&fit=crop&w=600&q=75',
            ];
            $defaultIntPhotos = [
                'https://images.unsplash.com/photo-1509749837427-661823a16aa2?auto=format&fit=crop&w=600&q=75',
                'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=600&q=75',
            ];
        ?>
        <div class="row g-3">
            <?php foreach ($schedules as $i => $item): ?>
                <?php
                    $targetUrl    = trim((string) ($item['target_url'] ?? ''));
                    $platformName = trim((string) ($item['platform_name'] ?? 'Aplikasi Tiket'));
                    $operatorName = trim((string) ($item['operator_name'] ?? 'Operator Bus'));
                    $busName      = trim((string) ($item['bus_name'] ?? ''));
                    $busType      = trim((string) ($item['bus_type'] ?? ''));
                    $busTitle     = $operatorName . ($busType !== '' ? ', ' . $busType : ($busName !== '' ? ', ' . $busName : ''));

                    $originPoint  = trim((string) ($item['origin_terminal'] ?? '')) ?: trim((string) ($item['origin_city'] ?? 'Titik Asal'));
                    $destPoint    = trim((string) ($item['destination_terminal'] ?? '')) ?: trim((string) ($item['destination_city'] ?? 'Titik Tujuan'));

                    $depTs        = ! empty($item['departure_time']) ? strtotime((string) $item['departure_time']) : false;
                    $arrTs        = ! empty($item['arrival_time']) ? strtotime((string) $item['arrival_time']) : false;
                    $depJam       = $depTs ? date('H:i', $depTs) : esc((string) ($item['departure_time'] ?? '-'));
                    $arrJam       = $arrTs ? date('H:i', $arrTs) : esc((string) ($item['arrival_time'] ?? '-'));
                    $durMin       = ! empty($item['duration_minutes']) ? (int) $item['duration_minutes'] : (($depTs && $arrTs && $arrTs > $depTs) ? (int) round(($arrTs - $depTs) / 60) : 0);
                    $durText      = $durMin > 0 ? floor($durMin / 60) . 'j ' . str_pad((string) ($durMin % 60), 2, '0', STR_PAD_LEFT) . 'm' : 'Langsung';

                    $availSeats   = isset($item['available_seats']) && $item['available_seats'] !== null ? (int) $item['available_seats'] : 15;
                    $totalSeats   = isset($item['total_seats']) && $item['total_seats'] !== null && (int) $item['total_seats'] >= $availSeats ? (int) $item['total_seats'] : ($availSeats + 10);
                    $ratingVal    = isset($item['rating']) && $item['rating'] !== null ? number_format((float) $item['rating'], 1) : '4.7';
                    $reviewCount  = isset($item['review_count']) && $item['review_count'] !== null ? str_pad((string) (int) $item['review_count'], 2, '0', STR_PAD_LEFT) : '24';

                    $facRaw       = trim((string) ($item['facilities'] ?? ''));
                    $facList      = $facRaw !== '' ? array_values(array_filter(array_map('trim', explode(',', $facRaw)))) : ['AC', 'USB/Port', 'Selimut', 'Snack'];
                    $extraFacCnt  = max(0, count($facList) - 4);
                    $shownFacs    = array_slice($facList, 0, 4);

                    $badgeRaw     = trim((string) ($item['badges'] ?? ''));
                    $badgeList    = $badgeRaw !== '' ? array_values(array_filter(array_map('trim', explode(',', $badgeRaw)))) : ['Via Tol', 'Dapat dijadwal ulang'];

                    $extPhoto     = trim((string) ($item['photo_exterior'] ?? '')) ?: $defaultExtPhotos[$i % count($defaultExtPhotos)];
                    $intPhoto     = trim((string) ($item['photo_interior'] ?? '')) ?: $defaultIntPhotos[$i % count($defaultIntPhotos)];
                    $morePhotos   = isset($item['extra_photos_count']) && $item['extra_photos_count'] !== null ? (int) $item['extra_photos_count'] : 15;

                    $isValidUrl   = $targetUrl !== '' && preg_match('/^(https?:\/\/|[a-zA-Z][a-zA-Z0-9+.-]*:\/\/)/', $targetUrl);
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="bus-card">
                        <div>
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <span class="operator-badge">
                                    <span>🚌</span>
                                    <span><?= esc($operatorName) ?></span>
                                </span>
                                <div class="text-end">
                                    <div class="price-text">Rp <?= number_format((float) $item['price'], 0, ',', '.') ?></div>
                                    <div class="text-secondary" style="font-size: 0.72rem;">via <?= esc($platformName) ?></div>
                                </div>
                            </div>

                            <div class="timeline-row">
                                <div style="max-width: 38%;">
                                    <div class="fw-bold fs-5 text-white"><?= esc($depJam) ?></div>
                                    <div class="text-secondary small text-truncate" title="<?= esc($originPoint) ?>"><?= esc($originPoint) ?></div>
                                </div>
                                <div class="timeline-line">
                                    <span class="timeline-duration"><?= esc($durText) ?></span>
                                </div>
                                <div class="text-end" style="max-width: 38%;">
                                    <div class="fw-bold fs-5 text-white"><?= esc($arrJam) ?></div>
                                    <div class="text-secondary small text-truncate" title="<?= esc($destPoint) ?>"><?= esc($destPoint) ?></div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-start gap-2 mt-2">
                                <div>
                                    <div class="fw-bold text-white"><?= esc($busTitle) ?></div>
                                    <div class="text-secondary small"><?= esc((string) $availSeats) ?> dari <?= esc((string) $totalSeats) ?> kursi tersedia</div>
                                </div>
                                <div class="rating-box">
                                    <div class="rating-score">★ <?= esc($ratingVal) ?></div>
                                    <div class="rating-count"><?= esc($reviewCount) ?></div>
                                </div>
                            </div>

                            <div class="facility-row">
                                <?php foreach ($shownFacs as $fac): ?>
                                    <span class="facility-pill"><?= esc($fac) ?></span>
                                <?php endforeach; ?>
                                <?php if ($extraFacCnt > 0): ?>
                                    <span class="facility-pill">+<?= esc((string) $extraFacCnt) ?> Lainnya</span>
                                <?php endif; ?>
                            </div>

                            <?php if (! empty($badgeList)): ?>
                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    <?php foreach ($badgeList as $bdg): ?>
                                        <span class="tag-pill"><?= esc($bdg) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <div class="photo-strip">
                                <div class="photo-box">
                                    <img src="<?= esc($extPhoto, 'attr') ?>" alt="Eksterior <?= esc($operatorName, 'attr') ?>" loading="lazy">
                                </div>
                                <div class="photo-box">
                                    <img src="<?= esc($intPhoto, 'attr') ?>" alt="Interior <?= esc($operatorName, 'attr') ?>" loading="lazy">
                                </div>
                                <div class="photo-box">
                                    <img src="<?= esc($extPhoto, 'attr') ?>" alt="Foto armada lainnya" loading="lazy">
                                    <div class="photo-more-overlay">+<?= esc((string) $morePhotos) ?> Lebih<br>banyak</div>
                                </div>
                            </div>
                        </div>

<div>
                            <?php if (! empty($loggedIn)): ?>
                                <div class="platform-actions">
                                    <?php foreach (($item['platform_links'] ?? []) as $code => $platform): ?>
                                        <a class="<?= esc($platform['class'], 'attr') ?>"
                                           href="<?= esc(platform_url_for($platform, $item), 'attr') ?>" target="_blank" rel="noopener noreferrer"
                                           aria-label="Pesan lewat <?= esc($platform['label'], 'attr') ?>"
                                           title="Pesan lewat <?= esc($platform['label'], 'attr') ?>">
                                            <?= platform_logo($code, $platform['label']) ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="lock-box">
                                    <p>🔒 Masuk atau daftar akun untuk memesan tiket ini.</p>
                                    <div class="lock-actions">
                                        <a class="lock-login" href="<?= esc(site_url('login'), 'attr') ?>">Masuk</a>
                                        <a class="lock-register" href="<?= esc(site_url('register'), 'attr') ?>">Daftar</a>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="demo-note">Tautan membuka halaman pemesanan platform untuk rute dan tanggal tersebut. Harga, operator, jadwal, dan ketersediaan wajib dicek kembali di platform tujuan.</div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>