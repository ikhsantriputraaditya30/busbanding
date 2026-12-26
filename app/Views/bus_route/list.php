<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .rl-hero { background: linear-gradient(135deg, #102b50, #1d4ed8); color: #fff; padding: 44px 0 36px; }
    .rl-hero h1 { font-weight: 800; margin: 0 0 6px; }
    .rl-wrap { padding: 32px 0 56px; background: #f4f7fb; }
    .rl-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; }
    .rl-card { display: block; background: #fff; border-radius: 14px; padding: 22px; text-decoration: none; color: #102b50; box-shadow: 0 2px 10px rgba(16,43,80,.06); border: 2px solid transparent; }
    .rl-card:hover { border-color: #ffca28; color: #102b50; }
    .rl-card h2 { font-size: 1.2rem; font-weight: 800; margin: 0 0 6px; }
    .rl-card p { margin: 0; color: #55657d; font-size: .9rem; }
</style>

<section class="rl-hero">
    <div class="container">
        <h1>Rute Bus</h1>
        <p class="mb-0">Pilih rute untuk melihat operator, jam, peta, dan tombol pemesanan di platform.</p>
    </div>
</section>

<section class="rl-wrap">
    <div class="container">
        <div class="rl-grid">
            <?php foreach ($cards as $c): ?>
                <a class="rl-card" href="<?= esc(base_url($c['url']), 'attr') ?>">
                    <h2><i class="bi bi-bus-front"></i> <?= esc($c['title']) ?></h2>
                    <p><?= esc($c['note']) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>