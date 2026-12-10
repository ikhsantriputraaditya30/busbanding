
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Edit Data Bus</h2>
        <p class="text-muted">
            Perbarui informasi bus BandingBus.
        </p>
    </div>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="<?= site_url('admin/bus/update/' . $bus['id']) ?>"
                  method="post">

                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Operator Bus
                    </label>

                    <select name="operator_id" class="form-select" required>
                        <option value="">-- Pilih Operator --</option>

                        <?php foreach ($operators as $operator): ?>
                            <option value="<?= esc($operator['id']) ?>"
                                <?= old('operator_id', $bus['operator_id']) == $operator['id'] ? 'selected' : '' ?>>
                                <?= esc($operator['operator_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Bus
                    </label>

                    <input type="text"
                           name="bus_name"
                           class="form-control"
                           value="<?= esc(old('bus_name', $bus['bus_name'])) ?>"
                           maxlength="100"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Jenis Bus
                    </label>

                    <select name="bus_type" class="form-select" required>
                        <option value="">-- Pilih Jenis Bus --</option>

                        <?php
                        $types = [
                            'Executive',
                            'Sleeper Bus',
                            'Economy',
                            'Business',
                            'VIP'
                        ];

                        $selectedType = old('bus_type', $bus['bus_type']);
                        ?>

                        <?php foreach ($types as $type): ?>
                            <option value="<?= esc($type) ?>"
                                <?= $selectedType === $type ? 'selected' : '' ?>>
                                <?= esc($type) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nomor Polisi
                    </label>

                    <input type="text"
                           name="plate_number"
                           class="form-control"
                           value="<?= esc(old('plate_number', $bus['plate_number'] ?? '')) ?>"
                           maxlength="20">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Jumlah Kursi
                    </label>

                    <input type="number"
                           name="total_seats"
                           class="form-control"
                           value="<?= esc(old('total_seats', $bus['total_seats'])) ?>"
                           min="1"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Fasilitas Bus
                    </label>

                    <textarea name="facilities"
                              class="form-control"
                              rows="3"><?= esc(old('facilities', $bus['facilities'] ?? '')) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Gambar Bus
                    </label>

                    <input type="text"
                           name="image"
                           class="form-control"
                           value="<?= esc(old('image', $bus['image'] ?? '')) ?>"
                           maxlength="255"
                           placeholder="URL atau lokasi gambar (opsional)">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Status Bus
                    </label>

                    <select name="status" class="form-select" required>
                        <option value="aktif"
                            <?= old('status', $bus['status']) === 'aktif' ? 'selected' : '' ?>>
                            Aktif
                        </option>

                        <option value="nonaktif"
                            <?= old('status', $bus['status']) === 'nonaktif' ? 'selected' : '' ?>>
                            Nonaktif
                        </option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i>
                        Simpan Perubahan
                    </button>

                    <a href="<?= site_url('admin/bus') ?>"
                       class="btn btn-outline-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

<?= $this->endSection() ?>
