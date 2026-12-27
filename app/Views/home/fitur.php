<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .feature-card-link { display: block; height: 100%; color: inherit; text-decoration: none; }
    .feature-card-link .feature-card { cursor: pointer; }
    .feature-more { display: inline-block; margin-top: 16px; font-weight: 700; color: var(--primary); }
    .fd-table { width: 100%; font-size: .92rem; }
    .fd-table th { color: #55657d; font-weight: 600; border-bottom: 1px solid #e3e9f3; padding: 8px 6px; }
    .fd-table td { padding: 9px 6px; border-bottom: 1px solid #f0f3f9; vertical-align: top; }
    .fd-price { font-weight: 800; color: #102b50; white-space: nowrap; }
    .fd-news a { display: block; padding: 10px 0; border-bottom: 1px solid #f0f3f9; text-decoration: none; color: #102b50; font-weight: 600; }
    .fd-news small { display: block; color: #667; font-weight: 400; }
</style>

<?php
    $mons = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $rp   = static fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');
    $tgl  = static function (string $dt) use ($mons): string {
        $t = strtotime($dt);

        return (int) date('j', $t) . ' ' . $mons[(int) date('n', $t) - 1] . ', ' . date('H:i', $t);
    };
?>

<!-- PAGE HEADER: identitas khusus halaman Fitur -->
<section class="page-banner page-banner-fitur">
    <div class="container">

        <span class="page-banner-label">
            <i class="bi bi-stars"></i>
            KENAPA ROUTEMATE?
        </span>

        <h1>Perjalanan Lebih Mudah dan Hemat</h1>
        <p>Semua informasi perjalanan bus dalam satu tempat.</p>

    </div>
</section>

<section class="feature-section">
    <div class="container">

        <div class="row g-4">
            <div class="col-md-4">
                <a href="#modalHarga" class="feature-card-link" data-bs-toggle="modal" role="button">
                    <div class="feature-card">
                        <i class="bi bi-cash-stack"></i>
                        <h5>Bandingkan Harga</h5>
                        <p>Bandingkan harga tiket dari berbagai operator bus.</p>
                        <span class="feature-more">Lihat isinya &rarr;</span>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="#modalJadwal" class="feature-card-link" data-bs-toggle="modal" role="button">
                    <div class="feature-card">
                        <i class="bi bi-clock-history"></i>
                        <h5>Lihat Jadwal</h5>
                        <p>Temukan jadwal keberangkatan sesuai kebutuhan.</p>
                        <span class="feature-more">Lihat isinya &rarr;</span>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="#modalInfo" class="feature-card-link" data-bs-toggle="modal" role="button">
                    <div class="feature-card">
                        <i class="bi bi-shield-check"></i>
                        <h5>Informasi Terpusat</h5>
                        <p>Informasi bus dan perjalanan lebih mudah ditemukan.</p>
                        <span class="feature-more">Lihat isinya &rarr;</span>
                    </div>
                </a>
            </div>
        </div>

    </div>
</section>

<!-- MODAL: Bandingkan Harga -->
<div class="modal fade" id="modalHarga" tabindex="-1" aria-labelledby="modalHargaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalHargaLabel">Bandingkan Harga per Rute</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <?php if (! empty($guest)): ?>
                    <div class="alert alert-warning py-2 small"><i class="bi bi-lock-fill"></i> Tampilan terbatas. <a href="<?= esc(site_url('login'), 'attr') ?>">Masuk</a> untuk melihat semua data.</div>
                <?php endif; ?>
                <?php if (empty($prices)): ?>
                    <p class="text-muted mb-0">Belum ada data harga. Jalankan seeder rute terlebih dahulu.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="fd-table">
                            <thead>
                                <tr><th>Rute</th><th>Operator</th><th>Termurah</th><th>Tertinggi</th><th></th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($prices as $p): ?>
                                    <tr>
                                        <td><strong><?= esc($p['origin']) ?> &rarr; <?= esc($p['destination']) ?></strong></td>
                                        <td><?= (int) $p['operators'] ?> operator</td>
                                        <td>
                                            <span class="fd-price"><?= esc($rp($p['min_price'])) ?></span><br>
                                            <small class="text-muted"><?= esc($p['cheapest_operator']) ?></small>
                                        </td>
                                        <td><span class="fd-price"><?= esc($rp($p['max_price'])) ?></span></td>
                                        <td><a href="<?= esc($p['url'], 'attr') ?>">Lihat bus</a></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <p class="small text-muted mt-3 mb-0">Harga adalah perkiraan dari sumber publik. Cek ulang di platform sebelum membeli.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: Lihat Jadwal -->
<div class="modal fade" id="modalJadwal" tabindex="-1" aria-labelledby="modalJadwalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalJadwalLabel">Keberangkatan Terdekat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <?php if (! empty($guest)): ?>
                    <div class="alert alert-warning py-2 small"><i class="bi bi-lock-fill"></i> Tampilan terbatas. <a href="<?= esc(site_url('login'), 'attr') ?>">Masuk</a> untuk melihat semua data.</div>
                <?php endif; ?>
                <?php if (empty($departures)): ?>
                    <p class="text-muted mb-0">Belum ada jadwal. Jalankan seeder rute terlebih dahulu.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="fd-table">
                            <thead>
                                <tr><th>Berangkat</th><th>Rute</th><th>Operator</th><th>Harga</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($departures as $d): ?>
                                    <tr>
                                        <td><strong><?= esc($tgl($d['departure_time'])) ?></strong></td>
                                        <td><a href="<?= esc($d['url'], 'attr') ?>"><?= esc($d['origin']) ?> &rarr; <?= esc($d['destination']) ?></a></td>
                                        <td><?= esc($d['operator']) ?></td>
                                        <td><span class="fd-price"><?= esc($rp($d['price'])) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <p class="small text-muted mt-3 mb-0">Klik rutenya untuk melihat semua jadwal, peta, dan tombol pemesanan.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: Informasi Terpusat -->
<div class="modal fade" id="modalInfo" tabindex="-1" aria-labelledby="modalInfoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalInfoLabel">Informasi Bus dan Perjalanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <?php if (! empty($guest)): ?>
                    <div class="alert alert-warning py-2 small"><i class="bi bi-lock-fill"></i> Tampilan terbatas. <a href="<?= esc(site_url('login'), 'attr') ?>">Masuk</a> untuk melihat semua data.</div>
                <?php endif; ?>
                <h6 class="fw-bold">Rute tersedia</h6>
                <div class="mb-4">
                    <?php foreach ($prices as $p): ?>
                        <a class="btn btn-outline-primary btn-sm me-1 mb-1" href="<?= esc($p['url'], 'attr') ?>">
                            <?= esc($p['origin']) ?> &rarr; <?= esc($p['destination']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <h6 class="fw-bold">Berita terbaru</h6>
                <?php if (empty($news)): ?>
                    <p class="text-muted mb-0">Belum ada berita.</p>
                <?php else: ?>
                    <div class="fd-news">
                        <?php foreach ($news as $n): ?>
                            <a href="<?= esc(base_url('berita/' . (int) $n['id']), 'attr') ?>">
                                <?= esc($n['title']) ?>
                                <?php if (! empty($n['summary'])): ?><small><?= esc($n['summary']) ?></small><?php endif; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                    <a class="btn btn-primary btn-sm mt-3" href="<?= esc(base_url('berita'), 'attr') ?>">Semua berita</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>