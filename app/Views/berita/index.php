<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- PAGE HEADER: identitas khusus halaman Berita -->
<section class="page-banner page-banner-berita">
    <div class="container">

        <span class="page-banner-label">
            <i class="bi bi-newspaper"></i>
            BERITA &amp; TIPS
        </span>

        <h1>Kabar dan Tips Seputar Perjalanan</h1>
        <p>Informasi terbaru untuk perjalananmu.</p>

    </div>
</section>

<section class="news-section">
    <div class="container">

        <div class="news-toolbar">
            <h2 class="fw-bold mb-0">Semua Berita</h2>
            <span class="news-count"><?= count($news) ?> artikel</span>
        </div>

        <?php if (!empty($news)): ?>
            <div class="row g-4">
                <?php foreach ($news as $n): ?>
                <div class="col-md-4">
                    <a href="<?= site_url('berita/' . $n['id']) ?>" class="news-card">
                        <div class="news-thumb">
                            <?php $thumb = !empty($n['image']) ? $n['image'] : 'default.svg'; ?>
                            <img src="<?= base_url('assets/images/news/' . rawurlencode($thumb)) ?>"
                                 alt="Ilustrasi: <?= esc($n['title'], 'attr') ?>" loading="lazy">
                        </div>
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
        <?php else: ?>
            <div class="empty-state text-center">
                <i class="bi bi-newspaper"></i>
                <h4>Belum Ada Berita</h4>
                <p>Berita akan muncul di sini setelah diterbitkan.</p>
            </div>
        <?php endif; ?>

    </div>
</section>

<?= $this->endSection() ?>
