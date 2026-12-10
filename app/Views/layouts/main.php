
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'BandingBus') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">

        <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>">
            <i class="bi bi-bus-front-fill"></i>
            BandingBus
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('/') ?>">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('/') ?>#fitur">
                        Fitur
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('/') ?>#jadwal">
                        Jadwal Bus
                    </a>
                </li>

                <?php if (session()->get('logged_in') && session()->get('role') === 'admin'): ?>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('admin') ?>">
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
<main>
    <?= $this->renderSection('content') ?>
</main>

<!-- FOOTER -->
<footer class="footer-custom">
    <div class="container text-center">

        <h4 class="fw-bold">
            <i class="bi bi-bus-front-fill"></i>
            BandingBus
        </h4>

        <p class="mb-2">
            Bandingkan harga tiket bus dengan mudah.
        </p>

        <p class="small mb-0">
            &copy; <?= date('Y') ?> BandingBus.
            Semua hak dilindungi.
        </p>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
