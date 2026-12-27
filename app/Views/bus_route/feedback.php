<?php
$routeKey = $routeKey ?? '';
    if ($routeKey === '') {
        return;
    }
    $box        = (new \App\Services\FeedbackBox())->forRoute($routeKey);
    $loggedIn   = (bool) session()->get('logged_in');
    $mine       = $box['mine'];
    $oldRating  = (int) (old('rating') ?: ($mine['rating'] ?? 0));
    $oldComment = (string) (old('comment') ?? ($mine['comment'] ?? ''));
    $fbMons     = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $stars      = static fn (int $n): string => str_repeat('&#9733;', max(0, min(5, $n))) . str_repeat('&#9734;', 5 - max(0, min(5, $n)));
?>
<style>
    .fb-wrap { padding: 8px 0 56px; background: #f4f7fb; }
    .fb-card { background: #fff; border-radius: 14px; padding: 20px; box-shadow: 0 2px 10px rgba(16,43,80,.06); margin-bottom: 16px; }
    .fb-title { font-weight: 800; color: #102b50; margin: 0 0 4px; font-size: 1.4rem; }
    .fb-stars { color: #f59e0b; letter-spacing: 2px; }
    .fb-rate { display: inline-flex; flex-direction: row-reverse; justify-content: flex-end; gap: 2px; }
    .fb-rate input { position: absolute; opacity: 0; width: 1px; height: 1px; }
    .fb-rate label { font-size: 2rem; line-height: 1; color: #cfd8e6; cursor: pointer; }
    .fb-rate input:checked ~ label, .fb-rate label:hover, .fb-rate label:hover ~ label { color: #f59e0b; }
    .fb-rate input:focus-visible + label { outline: 2px solid #1d4ed8; border-radius: 4px; }
    .fb-item { padding: 14px 0; border-bottom: 1px solid #f0f3f9; }
    .fb-item:last-child { border-bottom: 0; }
</style>

<section class="fb-wrap" id="ulasan">
    <div class="container">

        <h2 class="fb-title">Ulasan Pengguna</h2>
        <?php if ($box['count'] > 0): ?>
            <div class="mb-3">
                <span class="fb-stars"><?= $stars((int) round($box['avg'])) ?></span>
                <strong><?= esc(number_format($box['avg'], 1, ',', '.')) ?></strong> dari 5
                &middot; <?= (int) $box['count'] ?> ulasan
            </div>
        <?php else: ?>
            <div class="mb-3 text-muted">Belum ada ulasan untuk rute ini.</div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('fb_success')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('fb_success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('fb_error')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('fb_error')) ?></div>
        <?php endif; ?>

        <?php if (! $box['available']): ?>
            <div class="alert alert-secondary">Fitur ulasan belum aktif. Jalankan <code>php spark migrate</code>.</div>
        <?php else: ?>

            <?php if ($loggedIn): ?>
                <div class="fb-card">
                    <strong><?= $mine ? 'Ubah ulasanmu' : 'Tulis ulasanmu' ?></strong>
                    <?= form_open('feedback') ?>
                        <input type="hidden" name="route_key" value="<?= esc($routeKey, 'attr') ?>">
                        <div class="mt-2">
                            <div class="fb-rate" role="radiogroup" aria-label="Beri bintang">
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <input type="radio" id="fbr<?= $i ?>" name="rating" value="<?= $i ?>" <?= $oldRating === $i ? 'checked' : '' ?> required>
                                    <label for="fbr<?= $i ?>" title="<?= $i ?> bintang">&#9733;</label>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <textarea name="comment" class="form-control mt-2" rows="3" maxlength="500"
                                  placeholder="Ceritakan pengalamanmu atau infomu soal rute ini..." required><?= esc($oldComment) ?></textarea>
                        <button type="submit" class="btn btn-primary mt-3">Kirim ulasan</button>
                    <?= form_close() ?>
                </div>
            <?php else: ?>
                <div class="fb-card">
                    <strong>Ingin memberi ulasan?</strong>
                    <p class="text-muted mb-3">
                        Masuk atau daftar untuk memberi bintang dan komentar. Tanpa akun, kamu tetap bisa melihat
                        jadwal, harga, peta, dan membaca ulasan pengguna lain.
                    </p>
                    <a class="btn btn-primary btn-sm" href="<?= esc(site_url('login'), 'attr') ?>">Masuk</a>
                    <a class="btn btn-outline-primary btn-sm" href="<?= esc(site_url('register'), 'attr') ?>">Daftar</a>
                </div>
            <?php endif; ?>

            <?php if (! empty($box['items'])): ?>
                <div class="fb-card">
                    <?php foreach ($box['items'] as $f): $ts = strtotime($f['created_at']); ?>
                        <div class="fb-item">
                            <div class="d-flex justify-content-between flex-wrap gap-2">
                                <strong><?= esc($f['name']) ?></strong>
                                <span class="fb-stars"><?= $stars((int) $f['rating']) ?></span>
                            </div>
                            <small class="text-muted"><?= (int) date('j', $ts) ?> <?= $fbMons[(int) date('n', $ts) - 1] ?> <?= date('Y', $ts) ?></small>
                            <p class="mb-0 mt-1"><?= nl2br(esc($f['comment'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        <?php endif; ?>
    </div>
</section>