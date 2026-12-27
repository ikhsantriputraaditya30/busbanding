<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="page-banner page-banner-rute page-banner-sm">
    <div class="container">
        <h1>Peta Rute Bus AKAP</h1>
        <p>Pilih kota asal dan tujuan untuk melihat jalur, jarak, dan perkiraan lama perjalanan.</p>
    </div>
</section>
<div class="container py-4"><div id="akap-peta"></div></div>

<?= $this->endSection() ?>
