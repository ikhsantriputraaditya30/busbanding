<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="news-section">
    <div class="container">
        <article class="news-article">
            <small class="news-date"><?= date('d-m-Y', strtotime($item['created_at'])) ?></small>
            <h1 class="fw-bold my-3"><?= esc($item['title']) ?></h1>
            <p class="lead text-muted"><?= esc($item['summary']) ?></p>
            <hr>
            <div><?= nl2br(esc($item['content'])) ?></div>
            <a href="<?= site_url('berita') ?>" class="btn btn-outline-primary mt-4">
                <i class="bi bi-arrow-left"></i> Kembali ke Berita
            </a>
        </article>
    </div>
</section>

<?= $this->endSection() ?>