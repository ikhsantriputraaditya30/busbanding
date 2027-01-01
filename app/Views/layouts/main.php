
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'RouteMate') ?></title>

    <meta name="description"
          content="<?= esc($metaDescription ?? 'Bandingkan harga tiket bus, jadwal keberangkatan, dan fasilitas operator bus di seluruh Indonesia.', 'attr') ?>">
    <link rel="canonical" href="<?= esc($canonicalUrl ?? site_url(uri_string()), 'attr') ?>">

    <meta property="og:type" content="<?= esc($ogType ?? 'website', 'attr') ?>">
    <meta property="og:title" content="<?= esc($title ?? 'RouteMate', 'attr') ?>">
    <meta property="og:description"
          content="<?= esc($metaDescription ?? 'Bandingkan harga tiket bus, jadwal keberangkatan, dan fasilitas operator bus di seluruh Indonesia.', 'attr') ?>">
    <meta property="og:url" content="<?= esc($canonicalUrl ?? site_url(uri_string()), 'attr') ?>">
    <?php if (!empty($ogImage)): ?>
        <meta property="og:image" content="<?= esc($ogImage, 'attr') ?>">
    <?php endif; ?>

    <link href="/assets/vendor/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/assets/vendor/bootstrap-icons.min.css">

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>
<?php
// Penanda menu aktif di navbar berdasarkan URL saat ini.
$currentPath = trim(uri_string(), '/');

$isActive = static function (string $segment) use ($currentPath): bool {
    if ($segment === '') {
        return $currentPath === '';
    }

    return $currentPath === $segment || strpos($currentPath, $segment . '/') === 0;
};

$homeActive   = $isActive('');
$fiturActive  = $isActive('fitur');
$ruteActive   = $isActive('rute');
$beritaActive = $isActive('berita');
$adminActive  = $isActive('admin');

// Berasal dari controller; fallback otomatis bila tidak dikirim.
$pageClass = $pageClass ?? (
    $homeActive ? 'page-beranda' : (
        $fiturActive ? 'page-fitur' : (
            $ruteActive ? 'page-rute' : (
                $beritaActive ? 'page-berita' : ''
            )
        )
    )
);
?>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">

        <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>">
            <i class="bi bi-bus-front-fill"></i>
            RouteMate
        </a>

        <?php if (!$adminActive): ?>
            <div class="dropdown order-1 order-lg-4 ms-auto ms-lg-3 me-2 me-lg-0">
                <button type="button" id="coinChip" class="coin-chip border"
                        data-bs-toggle="dropdown" data-bs-auto-close="outside"
                        aria-expanded="false" aria-label="Koin saya">
                    <span class="coin-icon"><i class="bi bi-coin"></i></span>
                    <span id="coinTotal">0</span>
                </button>
                <div class="dropdown-menu dropdown-menu-end coin-panel">
                    <div class="small text-muted">Koin kamu</div>
                    <div class="coin-panel-total mb-3" id="coinPanelTotal">0</div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Hari ini</span>
                        <span id="coinToday">0 / 30</span>
                    </div>
                    <div class="coin-bar mb-2">
                        <div id="coinProgress" role="progressbar" aria-label="Progres koin berikutnya"
                             aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"></div>
                    </div>
                    <p class="small text-muted mb-0" id="coinHint">Gulir ke bawah untuk mendapat koin berikutnya.</p>
                </div>
            </div>
        <?php endif; ?>

        <button class="navbar-toggler order-2" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse order-3" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link<?= $homeActive ? ' active' : '' ?>"
                       href="<?= site_url('/') ?>"<?= $homeActive ? ' aria-current="page"' : '' ?>>
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link<?= $fiturActive ? ' active' : '' ?>"
                       href="<?= site_url('fitur') ?>"<?= $fiturActive ? ' aria-current="page"' : '' ?>>
                        Fitur
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link<?= $ruteActive ? ' active' : '' ?>"
                       href="<?= site_url('rute') ?>"<?= $ruteActive ? ' aria-current="page"' : '' ?>>
                        Rute
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link<?= $beritaActive ? ' active' : '' ?>"
                       href="<?= site_url('berita') ?>"<?= $beritaActive ? ' aria-current="page"' : '' ?>>
                        Berita
                    </a>
                </li>

                <?php if (session()->get('logged_in') && session()->get('role') === 'admin'): ?>

                    <li class="nav-item">
                        <a class="nav-link<?= $adminActive ? ' active' : '' ?>"
                           href="<?= site_url('admin') ?>"<?= $adminActive ? ' aria-current="page"' : '' ?>>
                            <i class="bi bi-speedometer2"></i>
                            Admin
                        </a>
                    </li>

                <?php endif; ?>

                <?php if (session()->get('logged_in')): ?>

                    <li class="nav-item">
                        <span class="nav-link text-warning">
                            <i class="bi bi-person-circle"></i>
                            <?= esc(session()->get('name')) ?>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm px-3"
                           href="<?= site_url('logout') ?>">
                            Keluar
                        </a>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm px-3"
                           href="<?= site_url('login') ?>">
                            Masuk
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-warning btn-sm px-3"
                           href="<?= site_url('register') ?>">
                            Daftar
                        </a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>
    </div>
</nav>


<!-- KONTEN HALAMAN -->
<main class="<?= esc($pageClass) ?>">
    <?= $this->renderSection('content') ?>
</main>

<!-- FOOTER -->
<div class="alert alert-warning text-center rounded-0 m-0 px-3">
    <i class="bi bi-info-circle"></i> Harga di platform RouteMate dan aplikasi redBus, Traveloka, serta tiket.com bisa berbeda. Kami di sini hanya membandingkan harga tiket di setiap platform. Cek harga akhir di aplikasi tujuan.
</div>

<footer class="footer-custom">
    <div class="container text-center">

        <h4 class="fw-bold">
            <i class="bi bi-bus-front-fill"></i>
            RouteMate
        </h4>

        <p class="mb-2">
            Bandingkan harga tiket bus dengan mudah.
        </p>

        <p class="small mb-0">
            &copy; <?= date('Y') ?> RouteMate.
            Semua hak dilindungi.
        </p>

    </div>
</footer>

<script src="/assets/vendor/bootstrap.bundle.min.js"></script>

<?php if (!$adminActive): ?>
    <?php if (session()->get('logged_in')): /* RM-KOINLOGIN */ ?>
    <script>window.RM_UID = <?= (int) session()->get('user_id') ?>;</script>
    <script src="<?= base_url('assets/js/scroll-coins.js') ?>"></script>
<?php else: ?>
    <script>
    document.getElementById('coinTotal').textContent = '0';
    document.getElementById('coinPanelTotal').textContent = '0';
    document.getElementById('coinHint').textContent = 'Masuk dulu untuk mengumpulkan koin.';
    </script>
<?php endif; ?>
<?php endif; ?>
<script src="<?= base_url('assets/js/akap.js') ?>"></script>
</body>
</html>
