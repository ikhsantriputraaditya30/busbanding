
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container py-5">

    <!-- Header -->
    <div class="mb-4">
        <h2 class="fw-bold">Dashboard Admin</h2>
        <p class="text-muted">
            Selamat datang, <?= esc(session()->get('name')) ?>.
            Berikut ringkasan data BandingBus.
        </p>
    </div>

    <!-- Statistik -->
    <div class="row g-4">

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">
                                Total Pengguna
                            </p>
                            <h2 class="fw-bold">
                                <?= esc($total_users) ?>
                            </h2>
                        </div>
                        <i class="bi bi-people-fill fs-1 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">
                                Total Bus
                            </p>
                            <h2 class="fw-bold">
                                <?= esc($total_buses) ?>
                            </h2>
                        </div>
                        <i class="bi bi-bus-front-fill fs-1 text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">
                                Operator Bus
                            </p>
                            <h2 class="fw-bold">
                                <?= esc($total_operators) ?>
                            </h2>
                        </div>
                        <i class="bi bi-building fs-1 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">
                                Jadwal Perjalanan
                            </p>
                            <h2 class="fw-bold">
                                <?= esc($total_schedules) ?>
                            </h2>
                        </div>
                        <i class="bi bi-calendar-check fs-1 text-info"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Menu Pengelolaan -->
    <div class="mt-5">
        <h4 class="fw-bold mb-3">
            Menu Pengelolaan
        </h4>

        <div class="row g-3">

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <i class="bi bi-newspaper fs-2 text-danger"></i>
                        <h5 class="fw-bold mt-3">Manajemen Berita</h5>
                        <p class="text-muted">Mengelola berita seputar bus.</p>
                        <a href="<?= site_url('admin/berita') ?>" class="btn btn-primary btn-sm stretched-link">Kelola</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <i class="bi bi-bus-front fs-2 text-primary"></i>
                        <h5 class="fw-bold mt-3">
                            Manajemen Bus
                        </h5>
                        <p class="text-muted">
                            Mengelola informasi dan data bus.
                        </p>
                        <a href="<?= site_url('admin/bus') ?>" class="btn btn-primary btn-sm stretched-link">Kelola</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <i class="bi bi-building fs-2 text-success"></i>
                        <h5 class="fw-bold mt-3">
                            Manajemen Operator
                        </h5>
                        <p class="text-muted">
                            Mengelola perusahaan operator bus.
                        </p>
                        <a href="<?= site_url('admin/operators') ?>" class="btn btn-primary btn-sm stretched-link">Kelola</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <i class="bi bi-calendar-week fs-2 text-warning"></i>
                        <h5 class="fw-bold mt-3">
                            Manajemen Jadwal
                        </h5>
                        <p class="text-muted">
                            Mengelola jadwal perjalanan bus.
                        </p>
                        <a href="<?= site_url('admin/schedules') ?>" class="btn btn-primary btn-sm stretched-link">Kelola</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <i class="bi bi-geo-alt fs-2 text-primary"></i>
                        <h5 class="fw-bold mt-3">Manajemen Kota</h5>
                        <p class="text-muted">Mengelola kota asal dan tujuan.</p>
                        <a href="<?= site_url('admin/cities') ?>" class="btn btn-primary btn-sm stretched-link">Kelola</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <i class="bi bi-signpost-split fs-2 text-primary"></i>
                        <h5 class="fw-bold mt-3">Manajemen Rute</h5>
                        <p class="text-muted">Mengelola rute perjalanan.</p>
                        <a href="<?= site_url('admin/routes') ?>" class="btn btn-primary btn-sm stretched-link">Kelola</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

<?= $this->endSection() ?>
