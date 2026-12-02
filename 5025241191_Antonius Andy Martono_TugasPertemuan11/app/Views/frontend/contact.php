<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<nav aria-label="Breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="<?= url_to('home') ?>">Beranda</a></li>
        <li class="breadcrumb-item active" aria-current="page">Kontak</li>
    </ol>
</nav>
<div class="se-card p-4 p-md-5 mx-auto" style="max-width: 720px">
    <h1 class="h2 fw-bold mb-2">Hubungi ShopEase</h1>
    <p class="text-muted mb-4">Formulir ini menyimulasikan pengiriman pesan seputar katalog ShopEase.</p>
    <form action="<?= url_to('contact') ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3">
            <label for="contactName" class="form-label fw-semibold">Nama lengkap</label>
            <input id="contactName" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                   value="<?= old('name') ?>" minlength="3" maxlength="100" required>
            <?php if (isset($errors['name'])): ?>
                <div class="invalid-feedback"><?= esc($errors['name']) ?></div>
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label for="contactEmail" class="form-label fw-semibold">Email</label>
            <input id="contactEmail" type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                   value="<?= old('email') ?>" maxlength="100" required>
            <?php if (isset($errors['email'])): ?>
                <div class="invalid-feedback"><?= esc($errors['email']) ?></div>
            <?php endif; ?>
        </div>
        <div class="mb-4">
            <label for="contactMessage" class="form-label fw-semibold">Pesan</label>
            <textarea id="contactMessage" name="message" rows="4" class="form-control <?= isset($errors['message']) ? 'is-invalid' : '' ?>"
                      minlength="10" maxlength="1000" required><?= old('message') ?></textarea>
            <?php if (isset($errors['message'])): ?>
                <div class="invalid-feedback"><?= esc($errors['message']) ?></div>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary btn-touch px-4">Kirim pesan</button>
    </form>
</div>
<?= $this->endSection() ?>
