<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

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
                <div class="feature-card">
                    <i class="bi bi-cash-stack"></i>
                    <h5>Bandingkan Harga</h5>
                    <p>Bandingkan harga tiket dari berbagai operator bus.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <i class="bi bi-clock-history"></i>
                    <h5>Lihat Jadwal</h5>
                    <p>Temukan jadwal keberangkatan sesuai kebutuhan.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <i class="bi bi-shield-check"></i>
                    <h5>Informasi Terpusat</h5>
                    <p>Informasi bus dan perjalanan lebih mudah ditemukan.</p>
                </div>
            </div>
        </div>

    </div>
</section>

<?= $this->endSection() ?>
