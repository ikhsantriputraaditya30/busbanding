<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h2 class="fw-bold mb-0"><?= esc($title) ?></h2>
        <a href="<?= site_url($path . '/create') ?>" class="btn btn-primary">Tambah <?= esc($label) ?></a>
    </div>

    <?php foreach (['success' => 'success', 'error' => 'danger'] as $key => $color): ?>
        <?php if (session()->getFlashdata($key)): ?>
            <div class="alert alert-<?= $color ?>"><?= esc(session()->getFlashdata($key)) ?></div>
        <?php endif; ?>
    <?php endforeach; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <?php foreach ($headers as $header): ?><th><?= esc($header) ?></th><?php endforeach; ?>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $id => $cells): ?>
                        <tr>
                            <?php foreach ($cells as $cell): ?><td><?= esc($cell) ?></td><?php endforeach; ?>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="<?= site_url($path . '/edit/' . $id) ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="<?= site_url($path . '/delete/' . $id) ?>" method="post"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($rows)): ?>
                        <tr><td colspan="<?= count($headers) + 1 ?>" class="text-center py-4">Belum ada data.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <a href="<?= site_url('admin') ?>" class="btn btn-outline-secondary mt-4">Kembali ke Dashboard</a>
</div>
<?= $this->endSection() ?>
