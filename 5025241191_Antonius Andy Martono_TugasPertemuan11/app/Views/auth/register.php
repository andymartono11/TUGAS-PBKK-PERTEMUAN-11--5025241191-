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
                        <h1 class="h3 fw-bold mb-3">Bergabung dengan ShopEase</h1>
                        <p class="text-white-50 mb-4">
                            Buat akun gratis dalam hitungan detik dan nikmati pengalaman menjelajah katalog yang nyaman.
                        </p>
                        <ul class="list-unstyled small text-white-50 d-grid gap-2">
                            <li><i class="bi bi-check-circle-fill text-warning me-2" aria-hidden="true"></i>Pendaftaran cepat &amp; gratis</li>
                            <li><i class="bi bi-check-circle-fill text-warning me-2" aria-hidden="true"></i>Password terenkripsi aman</li>
                            <li><i class="bi bi-check-circle-fill text-warning me-2" aria-hidden="true"></i>Akses katalog lengkap</li>
                        </ul>
                    </div>
                    <div class="mt-4 pt-3 border-top border-white border-opacity-25 small text-white-50">
                        Sudah punya akun? <a href="/login" class="text-white fw-semibold">Masuk di sini</a>
                    </div>
                </div>

                <!-- Form Kanan -->
                <div class="col-md-7 p-4 p-md-5 bg-white">
                    <h2 class="h4 fw-bold mb-1">Buat Akun Baru</h2>
                    <p class="text-muted small mb-4">Lengkapi formulir di bawah ini</p>

                    <form action="/register" method="post" novalidate>
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="regName" class="form-label fw-semibold">Nama Lengkap</label>
                            <input id="regName" type="text" name="name"
                                   class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                                   value="<?= esc(old('name')) ?>" minlength="3" maxlength="100"
                                   placeholder="Nama lengkap Anda" required autocomplete="name">
                            <?php if (isset($errors['name'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['name']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="regEmail" class="form-label fw-semibold">Email</label>
                            <input id="regEmail" type="email" name="email"
                                   class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                   value="<?= esc(old('email')) ?>" maxlength="100"
                                   placeholder="nama@email.com" required autocomplete="email">
                            <?php if (isset($errors['email'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['email']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="regPassword" class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <input id="regPassword" type="password" name="password"
                                       class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                                       minlength="8" placeholder="Minimal 8 karakter" required autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button" data-toggle-target="regPassword"
                                        aria-label="Tampilkan atau sembunyikan password">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>
                                <?php if (isset($errors['password'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['password']) ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="se-strength-bar mt-2" aria-hidden="true">
                                <div id="passwordStrengthFill" class="se-strength-fill"></div>
                            </div>
                            <div id="passwordStrengthText" class="form-text">Gunakan minimal 8 karakter dengan kombinasi huruf &amp; angka.</div>
                        </div>

                        <div class="mb-4">
                            <label for="regPasswordConfirm" class="form-label fw-semibold">Konfirmasi Password</label>
                            <div class="input-group">
                                <input id="regPasswordConfirm" type="password" name="password_confirm"
                                       class="form-control <?= isset($errors['password_confirm']) ? 'is-invalid' : '' ?>"
                                       minlength="8" placeholder="Ulangi password" required autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button" data-toggle-target="regPasswordConfirm"
                                        aria-label="Tampilkan atau sembunyikan konfirmasi password">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>
                                <?php if (isset($errors['password_confirm'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['password_confirm']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg btn-touch w-100">
                            <i class="bi bi-person-plus me-2" aria-hidden="true"></i>Daftar Sekarang
                        </button>
                    </form>

                    <p class="mt-4 mb-0 text-center small text-muted">
                        Sudah punya akun? <a href="/login" class="fw-semibold text-decoration-none">Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.querySelectorAll('[data-toggle-target]').forEach(function (btn) {
    btn.addEventListener('click', function () {
        const input = document.getElementById(this.getAttribute('data-toggle-target'));
        const icon = this.querySelector('i');
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        icon.classList.toggle('bi-eye', !isHidden);
        icon.classList.toggle('bi-eye-slash', isHidden);
    });
});

document.getElementById('regPassword')?.addEventListener('input', function () {
    const val = this.value;
    const fill = document.getElementById('passwordStrengthFill');
    const text = document.getElementById('passwordStrengthText');
    let score = 0;
    if (val.length >= 8) score++;
    if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
    if (/\d/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    if (!val) {
        fill.style.width = '0%';
        text.textContent = 'Gunakan minimal 8 karakter dengan kombinasi huruf & angka.';
        text.className = 'form-text';
    } else if (score <= 1) {
        fill.style.width = '30%';
        fill.style.backgroundColor = '#DC2626';
        text.textContent = 'Kekuatan password: Lemah';
        text.className = 'form-text text-danger fw-semibold';
    } else if (score <= 3) {
        fill.style.width = '65%';
        fill.style.backgroundColor = '#F59E0B';
        text.textContent = 'Kekuatan password: Sedang';
        text.className = 'form-text text-warning fw-semibold';
    } else {
        fill.style.width = '100%';
        fill.style.backgroundColor = '#059669';
        text.textContent = 'Kekuatan password: Kuat';
        text.className = 'form-text text-success fw-semibold';
    }
});
</script>
<?= $this->endSection() ?>
