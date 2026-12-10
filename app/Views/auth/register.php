<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="py-5" style="background: #f4f7fb; min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">

                <div class="card border-0 shadow-lg rounded-4">
                    <div class="card-body p-4 p-md-5">

                        <div class="text-center mb-4">
                            <i class="bi bi-person-plus-fill text-primary"
                               style="font-size: 45px;"></i>

                            <h2 class="fw-bold mt-2">Buat Akun</h2>

                            <p class="text-muted">
                                Bergabung bersama BandingBus
                            </p>
                        </div>

                        <?php if (isset($validation)): ?>
                            <div class="alert alert-danger">
                                <?= $validation->listErrors() ?>
                            </div>
                        <?php endif; ?>

                        <?= form_open('register') ?>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text"
                                   name="name"
                                   class="form-control form-control-lg"
                                   value="<?= old('name') ?>"
                                   maxlength="100"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control form-control-lg"
                                   value="<?= old('email') ?>"
                                   maxlength="150"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text"
                                   name="phone"
                                   class="form-control form-control-lg"
                                   value="<?= old('phone') ?>"
                                   maxlength="20">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password"
                                   name="password"
                                   class="form-control form-control-lg"
                                   minlength="8"
                                   required>
                            <small class="text-muted">
                                Minimal 8 karakter.
                            </small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                Konfirmasi Password
                            </label>

                            <input type="password"
                                   name="password_confirm"
                                   class="form-control form-control-lg"
                                   required>
                        </div>

                        <button type="submit"
                                class="btn btn-primary btn-lg w-100">
                            Daftar Sekarang
                            <i class="bi bi-arrow-right"></i>
                        </button>

                        <?= form_close() ?>

                        <div class="text-center mt-4">
                            Sudah memiliki akun?
                            <a href="<?= site_url('login') ?>"
                               class="text-primary fw-bold text-decoration-none">
                                Masuk di sini
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
