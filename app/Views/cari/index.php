<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php helper('platform'); ?>

<style>
    .cr-hero { background: linear-gradient(135deg, #102b50, #1d4ed8); color: #fff; padding: 44px 0 36px; }
    .cr-hero h1 { font-weight: 800; margin: 8px 0 6px; }
    .cr-chip { display: inline-flex; gap: 6px; align-items: center; font-size: .8rem; font-weight: 700; letter-spacing: .06em; padding: 6px 12px; border-radius: 999px; background: rgba(255,255,255,.14); border: 1px solid rgba(255,255,255,.3); }
    .cr-wrap { padding: 32px 0 56px; background: #f4f7fb; }
    .cr-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; }
    .cr-card { background: #fff; border-radius: 14px; padding: 24px; box-shadow: 0 2px 10px rgba(16,43,80,.06); display: flex; flex-direction: column; gap: 10px; }
    .cr-card h2 { font-size: 1.3rem; font-weight: 800; margin: 0; color: #102b50; }
    .cr-card p { margin: 0; color: #55657d; font-size: .92rem; flex: 1; }
    .cr-btn { display: flex; align-items: center; justify-content: center; gap: 6px; min-height: 48px; text-align: center; color: #fff; font-weight: 700; padding: 8px 12px; border-radius: 10px; text-decoration: none; }
    .cr-btn:hover { filter: brightness(1.12); color: #fff; }
    .cr-btn .platform-logo-chip img { height: 22px; }
    .cr-redbus { background: #d9272e; } .cr-traveloka { background: #1677d2; } .cr-tiket { background: #0064d2; }
    .cr-lock { background: #fff3cd; color: #7a5b00; border: 1px dashed #f59e0b; }
    .cr-lock:hover { background: #ffecb5; color: #5c4400; filter: none; }
    .cr-ours { margin-top: 20px; background: #fff3cd; border-radius: 14px; padding: 20px; display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; }
    .cr-note { font-size: .82rem; color: #55657d; margin-top: 18px; line-height: 1.6; }
</style>

<section class="cr-hero">
    <div class="container">
        <span class="cr-chip"><i class="bi bi-search"></i> HASIL PENCARIAN</span>
        <h1><?= esc($origin) ?> &rarr; <?= esc($dest) ?></h1>
        <?php if ($dateLabel !== ''): ?>
            <p class="mb-0"><i class="bi bi-calendar-event"></i> <?= esc($dateLabel) ?></p>
        <?php endif; ?>
    </div>
</section>

<section class="cr-wrap">
    <div class="container">

        <h2 class="h4 fw-bold mb-3" style="color:#102b50;">Lanjut pesan di platform</h2>

        <div class="cr-grid">
            <div class="cr-card">
                <h2>redBus</h2>
                <p>Lihat semua bus <?= esc($origin) ?> ke <?= esc($dest) ?> di redBus.</p>
                <?php if ($loggedIn): ?><a class="cr-btn cr-redbus" href="<?= esc($links['redbus'], 'attr') ?>" target="_blank" rel="noopener noreferrer" aria-label="Buka redBus" title="Buka redBus"><?= platform_logo('redbus', 'redBus') ?></a><?php else: ?><a class="cr-btn cr-lock" href="<?= esc(site_url('login'), 'attr') ?>"><i class="bi bi-lock-fill"></i> Masuk untuk membuka</a><?php endif; ?>
            </div>
            <div class="cr-card">
                <h2>Traveloka</h2>
                <p>Lihat bus dan shuttle <?= esc($origin) ?> ke <?= esc($dest) ?> di Traveloka.</p>
                <?php if ($loggedIn): ?><a class="cr-btn cr-traveloka" href="<?= esc($links['traveloka'], 'attr') ?>" target="_blank" rel="noopener noreferrer" aria-label="Buka Traveloka" title="Buka Traveloka"><?= platform_logo('traveloka', 'Traveloka') ?></a><?php else: ?><a class="cr-btn cr-lock" href="<?= esc(site_url('login'), 'attr') ?>"><i class="bi bi-lock-fill"></i> Masuk untuk membuka</a><?php endif; ?>
            </div>
            <div class="cr-card">
                <h2>tiket.com</h2>
                <p>Lihat tiket bus <?= esc($origin) ?> ke <?= esc($dest) ?> di tiket.com.</p>
                <?php if ($loggedIn): ?><a class="cr-btn cr-tiket" href="<?= esc($links['tiket'], 'attr') ?>" target="_blank" rel="noopener noreferrer" aria-label="Buka tiket.com" title="Buka tiket.com"><?= platform_logo('tiket', 'tiket.com') ?></a><?php else: ?><a class="cr-btn cr-lock" href="<?= esc(site_url('login'), 'attr') ?>"><i class="bi bi-lock-fill"></i> Masuk untuk membuka</a><?php endif; ?>
            </div>
        </div>

        <div class="cr-ours">
            <div>
                <strong>Bandingkan dulu di RouteMate</strong><br>
                <span class="text-muted">Jadwal, harga per operator, peta, dan ulasan pengguna.</span>
            </div>
            <a class="btn btn-warning fw-bold" href="<?= esc($ours, 'attr') ?>">Lihat di RouteMate</a>
        </div>

        <p class="cr-note">
            <?php if ($dateLabel !== ''): ?>
                Pilih tanggal <?= esc($dateLabel) ?> lagi di halaman platform, karena tanggal tidak bisa diisikan otomatis.
            <?php endif; ?>
            <?php if (! $known): ?>
                Tautan untuk rute ini memakai pola standar platform; kalau halamannya tidak ditemukan, cari rutenya langsung di platform.
            <?php endif; ?>
        </p>
    </div>
</section>

<?= $this->endSection() ?>