
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="py-5" style="background: #f4f7fb; min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">

                <div class="card border-0 shadow-lg rounded-4">
                    <div class="card-body p-4 p-md-5">

                        <div class="text-center mb-4">
                            <i class="bi bi-bus-front-fill text-primary"
                               style="font-size: 45px;"></i>

                            <h2 class="fw-bold mt-2">Selamat Datang</h2>

                            <p class="text-muted">
                                Login ke akun BandingBus kamu
                            </p>
                        </div>

                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success">
                                <?= esc(session()->getFlashdata('success')) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger">
                                <?= esc(session()->getFlashdata('error')) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($validation)): ?>
                            <div class="alert alert-danger">
                                <?= $validation->listErrors() ?>
                            </div>
                        <?php endif; ?>

                        <?= form_open('login') ?>

                        <div class="mb-3">
                            <label class="form-label">Email</label>

                            <input type="email"
                                   name="email"
                                   class="form-control form-control-lg"
                                   value="<?= old('email') ?>"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Password</label>

                            <input type="password"
                                   name="password"
                                   class="form-control form-control-lg"
                                   required>
                        </div>

                        <button type="submit"
                                class="btn btn-primary btn-lg w-100">
                            Masuk
                            <i class="bi bi-box-arrow-in-right"></i>
                        </button>

                        <?= form_close() ?>

                        <div class="text-center mt-4">
                            Belum punya akun?

                            <a href="<?= site_url('register') ?>"
                               class="text-primary fw-bold text-decoration-none">
                                Daftar sekarang
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
