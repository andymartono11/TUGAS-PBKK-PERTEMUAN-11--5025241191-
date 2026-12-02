<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>

<nav aria-label="Breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="/">Home</a></li>
        <li class="breadcrumb-item"><a href="/admin/categories">Admin Kategori</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit Kategori</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="se-card p-4 p-md-5">
            <h1 class="h3 fw-bold mb-1">Edit Kategori</h1>
            <p class="text-muted small mb-4">Perbarui informasi kategori produk</p>

            <form action="/admin/categories/update/<?= $category['id'] ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="catName" class="form-label fw-semibold">Nama Kategori</label>
                    <input id="catName" type="text" name="name"
                           class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                           value="<?= esc(old('name', $category['name'])) ?>" minlength="3" maxlength="100" required>
                    <div class="form-text">Minimal 3 karakter. Slug akan diperbarui otomatis.</div>
                    <?php if (isset($errors['name'])): ?>
                        <div class="invalid-feedback"><?= esc($errors['name']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <label for="catDesc" class="form-label fw-semibold">Deskripsi (Opsional)</label>
                    <textarea id="catDesc" name="description" class="form-control" rows="4"><?= esc(old('description', $category['description'])) ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-touch px-4">
                        <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Update
                    </button>
                    <a href="/admin/categories" class="btn btn-outline-secondary btn-touch px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
