
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container py-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">Manajemen Bus</h2>
            <p class="text-muted mb-0">
                Kelola seluruh data bus BandingBus.
            </p>
        </div>

        <a href="<?= site_url('admin/bus/create') ?>"
           class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Tambah Bus
        </a>
    </div>

    <!-- Notifikasi -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Tabel Bus -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Bus</th>
                            <th>Operator</th>
                            <th>Jenis Bus</th>
                            <th>Nomor Polisi</th>
                            <th>Kursi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($buses)): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($buses as $bus): ?>

                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td class="fw-semibold">
                                        <?= esc($bus['bus_name']) ?>
                                    </td>

                                    <td>
                                        <?= esc($bus['operator_name']) ?>
                                    </td>

                                    <td>
                                        <?= esc($bus['bus_type']) ?>
                                    </td>

                                    <td>
                                        <?= esc($bus['plate_number'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= esc($bus['total_seats']) ?>
                                    </td>

                                    <td>
                                        <?php if ($bus['status'] === 'aktif'): ?>
                                            <span class="badge text-bg-success">
                                                Aktif
                                            </span>
                                        <?php else: ?>
                                            <span class="badge text-bg-secondary">
                                                Nonaktif
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2">

                                            <a href="<?= site_url('admin/bus/edit/' . $bus['id']) ?>"
                                               class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil"></i>
                                                Edit
                                            </a>

                                            <form action="<?= site_url('admin/bus/delete/' . $bus['id']) ?>"
                                                  method="post"
                                                  onsubmit="return confirm('Yakin ingin menghapus bus ini?')">

                                                <?= csrf_field() ?>

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">
                                                    <i class="bi bi-trash"></i>
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    Belum ada data bus.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>
            </div>

        </div>
    </div>

    <div class="mt-4">
        <a href="<?= site_url('admin') ?>"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Dashboard
        </a>
    </div>

</div>

<?= $this->endSection() ?>
