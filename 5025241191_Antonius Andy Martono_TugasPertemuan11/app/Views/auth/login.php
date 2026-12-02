<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-9">
        <div class="se-card overflow-hidden">
            <div class="row g-0">
                <!-- Panel Branding Kiri -->
                <div class="col-md-5 se-auth-panel p-4 p-md-5 d-flex flex-column justify-content-between">
                    <div>
                        <a href="/" class="text-decoration-none d-inline-block mb-4" aria-label="Beranda ShopEase">
                            <?= view('partials/brand_logo', ['variant' => 'light']) ?>
                        </a>
                        <h1 class="h3 fw-bold mb-3">Selamat Datang Kembali</h1>
                        <p class="text-white-50 mb-0">
                            Masuk ke akun ShopEase Anda untuk melanjutkan penjelajahan produk dan mengelola akun dengan aman.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-top border-white border-opacity-25 small text-white-50">
                        <i class="bi bi-shield-check me-1" aria-hidden="true"></i>Sesi dilindungi enkripsi &amp; CSRF protection
                    </div>
                </div>

                <!-- Form Kanan -->
                <div class="col-md-7 p-4 p-md-5 bg-white">
                    <h2 class="h4 fw-bold mb-1">Masuk ke Akun</h2>
                    <p class="text-muted small mb-4">Masukkan email dan password Anda</p>

                    <form action="/login" method="post" novalidate>
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="loginEmail" class="form-label fw-semibold">Email</label>
                            <input id="loginEmail" type="email" name="email"
                                   class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                   value="<?= esc(old('email')) ?>"
                                   placeholder="nama@email.com" required autocomplete="email">
                            <?php if (isset($errors['email'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['email']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-4">
                            <label for="loginPassword" class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <input id="loginPassword" type="password" name="password"
                                       class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                                       placeholder="Masukkan password" required autocomplete="current-password">
                                <button class="btn btn-outline-secondary" type="button" id="toggleLoginPassword"
                                        aria-label="Tampilkan atau sembunyikan password">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>
                                <?php if (isset($errors['password'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['password']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg btn-touch w-100">
                            <i class="bi bi-box-arrow-in-right me-2" aria-hidden="true"></i>Masuk
                        </button>
                    </form>

                    <p class="mt-4 mb-0 text-center small text-muted">
                        Belum punya akun? <a href="/register" class="fw-semibold text-decoration-none">Daftar sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('toggleLoginPassword')?.addEventListener('click', function () {
    const input = document.getElementById('loginPassword');
    const icon = this.querySelector('i');
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    icon.classList.toggle('bi-eye', !isHidden);
    icon.classList.toggle('bi-eye-slash', isHidden);
});
</script>
<?= $this->endSection() ?>
