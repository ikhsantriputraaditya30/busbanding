<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="news-section">
    <div class="container">

        <div class="section-heading text-center">
            <span>BERITA &amp; TIPS</span>
            <h2>Kabar dan Tips Seputar Perjalanan</h2>
            <p>Informasi terbaru untuk perjalananmu.</p>
        </div>

        <?php if (!empty($news)): ?>
            <div class="row g-4">
                <?php foreach ($news as $n): ?>
                <div class="col-md-4">
                    <a href="<?= site_url('berita/' . $n['id']) ?>" class="news-card">
                        <div class="news-thumb"><i class="bi bi-newspaper"></i></div>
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