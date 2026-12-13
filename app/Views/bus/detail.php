<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$departure  = strtotime($schedule['departure_time']);
$arrival    = strtotime($schedule['arrival_time']);
$minutes    = (int) (($arrival - $departure) / 60);
$facilities = array_filter(array_map('trim', explode(',', (string) $schedule['facilities'])));
$image      = (string) $schedule['image'];
if ($image !== '' && !preg_match('#^https?://#i', $image)) {
    $image = base_url($image);
}
$status = $departure < time() ? 'Sudah berangkat' : ucfirst(str_replace('_', ' ', $schedule['status']));
?>
<div class="container py-5">
    <a href="<?= site_url('/') ?>#jadwal">Kembali ke daftar jadwal</a>

    <h1 class="fw-bold mt-3 mb-1"><?= esc($schedule['bus_name']) ?></h1>
    <p class="text-muted"><?= esc($schedule['operator_name']) ?>, kelas <?= esc($schedule['bus_type']) ?></p>

    <div class="row g-4">
        <div class="col-lg-8">
            <?php if ($image !== ''): ?>
                <img src="<?= esc($image, 'attr') ?>" alt="Foto <?= esc($schedule['bus_name'], 'attr') ?>"
                     class="img-fluid rounded mb-4 w-100" style="max-height: 360px; object-fit: cover">
            <?php endif; ?>

            <div class="bus-card mb-4">
                <div class="route-info">
                    <div>
                        <small>Berangkat</small>
                        <h5><?= esc($schedule['origin_city']) ?></h5>
                        <strong><?= date('d/m/Y H:i', $departure) ?></strong>
                    </div>
                    <div class="route-arrow"><i class="bi bi-arrow-right"></i></div>
                    <div class="text-end">
                        <small>Tiba</small>
                        <h5><?= esc($schedule['destination_city']) ?></h5>
                        <strong><?= date('d/m/Y H:i', $arrival) ?></strong>
                    </div>
                </div>
                <p class="text-muted text-center mb-0 mt-3">Lama perjalanan <?= intdiv($minutes, 60) ?> jam <?= $minutes % 60 ?> menit</p>
            </div>

            <h4 class="fw-bold">Fasilitas</h4>
            <?php if ($facilities): ?>
                <ul>
                    <?php foreach ($facilities as $facility): ?><li><?= esc($facility) ?></li><?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-muted">Informasi fasilitas belum tersedia.</p>
            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <div class="bus-card mb-4">
                <small class="text-muted">Harga tiket</small>
                <h3 class="price-text">Rp <?= number_format((float) $schedule['price'], 0, ',', '.') ?></h3>
                <dl class="mb-0">
                    <dt>Status</dt><dd><?= esc($status) ?></dd>
                    <dt>Jumlah kursi</dt><dd><?= esc($schedule['total_seats']) ?></dd>
                    <dt>Nomor polisi</dt><dd class="mb-0"><?= esc($schedule['plate_number'] ?: '-') ?></dd>
                </dl>
            </div>

            <?php if ($others): ?>
                <h5 class="fw-bold">Jadwal lain bus ini</h5>
                <div class="list-group">
                    <?php foreach ($others as $other): ?>
                        <a class="list-group-item list-group-item-action" href="<?= site_url('bus/detail/' . $other['id']) ?>">
                            <strong><?= esc($other['origin_city']) ?> ke <?= esc($other['destination_city']) ?></strong><br>
                            <?= date('d/m/Y H:i', strtotime($other['departure_time'])) ?>,
                            Rp <?= number_format((float) $other['price'], 0, ',', '.') ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
