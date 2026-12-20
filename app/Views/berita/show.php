<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- PAGE HEADER: identitas khusus halaman detail Berita -->
<section class="page-banner page-banner-berita page-banner-sm">
    <div class="container">

        <span class="page-banner-label">
            <i class="bi bi-newspaper"></i>
            BERITA &amp; TIPS
        </span>

        <h1><?= esc($item['title']) ?></h1>
        <p><small class="news-date"><?= date('d-m-Y', strtotime($item['created_at'])) ?></small></p>

    </div>
</section>

<section class="news-section">
    <div class="container">
        <article class="news-article">
            <?php if (!empty($item['image'])): ?>
                <div class="news-cover">
                    <img src="<?= base_url('assets/images/news/' . rawurlencode($item['image'])) ?>"
                         alt="Ilustrasi: <?= esc($item['title'], 'attr') ?>">
                </div>
            <?php endif; ?>

            <p class="lead text-muted"><?= esc($item['summary']) ?></p>
            <hr>
            <div><?= nl2br(auto_link(esc($item['content']))) ?></div>
            <a href="<?= site_url('berita') ?>" class="btn btn-outline-primary mt-4">
                <i class="bi bi-arrow-left"></i> Kembali ke Berita
            </a>
        </article>
    </div>
</section>

<?= $this->endSection() ?>
