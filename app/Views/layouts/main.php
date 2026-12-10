<?php if (session()->get('logged_in') && session()->get('role') === 'admin'): ?>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('admin') ?>">
            <i class="bi bi-speedometer2"></i>
            Admin
        </a>
    </li>

<?php endif; ?>