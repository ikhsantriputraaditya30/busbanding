<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <h2 class="fw-bold mb-4"><?= esc($title) ?></h2>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach (session()->getFlashdata('errors') as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= site_url($action) ?>" method="post" class="card border-0 shadow-sm card-body p-4">
        <?= csrf_field() ?>

        <?php foreach ($fields as $name => $field): ?>
            <?php
            $value = $row[$name] ?? ($name === 'status' ? array_key_first($field['options']) : '');
            if ($field['type'] === 'datetime-local' && $value !== '') {
                $value = date('Y-m-d\TH:i', strtotime($value));
            }
            $value = (string) old($name, $value, false);
            $isRequired = strpos($field['rules'], 'required') !== false;
            ?>
            <div class="mb-3">
                <label for="<?= esc($name, 'attr') ?>" class="form-label fw-semibold"><?= esc($field['label']) ?></label>
                <?php if ($field['type'] === 'select'): ?>
                    <select name="<?= esc($name, 'attr') ?>" id="<?= esc($name, 'attr') ?>" class="form-select"<?= $isRequired ? ' required' : '' ?>>
                        <option value="">Pilih <?= esc(strtolower($field['label'])) ?></option>
                        <?php foreach ($field['options'] as $key => $text): ?>
                            <option value="<?= esc($key) ?>" <?= (string) $key === $value ? 'selected' : '' ?>><?= esc($text) ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php elseif ($field['type'] === 'textarea'): ?>
                    <textarea name="<?= esc($name, 'attr') ?>" id="<?= esc($name, 'attr') ?>" class="form-control" rows="10"<?= $isRequired ? ' required' : '' ?>><?= esc($value) ?></textarea>
                <?php else: ?>
                    <input type="<?= esc($field['type'], 'attr') ?>" name="<?= esc($name, 'attr') ?>" id="<?= esc($name, 'attr') ?>"
                           class="form-control" value="<?= esc($value) ?>"<?= $isRequired ? ' required' : '' ?>>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= site_url($path) ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
