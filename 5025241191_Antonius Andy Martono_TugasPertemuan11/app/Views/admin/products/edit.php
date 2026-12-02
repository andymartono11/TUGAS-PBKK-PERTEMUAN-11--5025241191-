<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>

<nav aria-label="Breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="/">Home</a></li>
        <li class="breadcrumb-item"><a href="/admin/products">Admin Produk</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit Produk</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="se-card p-4 p-md-5">
            <h1 class="h3 fw-bold mb-1">Edit Produk</h1>
            <p class="text-muted small mb-4">Perbarui informasi dan foto produk</p>

            <form method="post" action="/admin/products/update/<?= $product['id'] ?>" enctype="multipart/form-data" novalidate>
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="prodName" class="form-label fw-semibold">Nama Produk</label>
                    <input id="prodName" type="text" name="name"
                           class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                           value="<?= esc(old('name', $product['name'])) ?>" minlength="3" maxlength="150" required>
                    <?php if (isset($errors['name'])): ?>
                        <div class="invalid-feedback"><?= esc($errors['name']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="prodCategory" class="form-label fw-semibold">Kategori</label>
                    <select id="prodCategory" name="category_id"
                            class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>" required>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>"
                                <?= old('category_id', $product['category_id']) == $c['id'] ? 'selected' : '' ?>>
                                <?= esc($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['category_id'])): ?>
                        <div class="invalid-feedback"><?= esc($errors['category_id']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="prodDesc" class="form-label fw-semibold">Deskripsi</label>
                    <textarea id="prodDesc" name="description" class="form-control" rows="4"><?= esc(old('description', $product['description'])) ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="prodPrice" class="form-label fw-semibold">Harga (Rp)</label>
                        <input id="prodPrice" type="number" name="price"
                               class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>"
                               min="0" step="0.01" max="9999999999.99" value="<?= esc(old('price', $product['price'])) ?>" required>
                        <?php if (isset($errors['price'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['price']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="prodStock" class="form-label fw-semibold">Stok</label>
                        <input id="prodStock" type="number" name="stock"
                               class="form-control <?= isset($errors['stock']) ? 'is-invalid' : '' ?>"
                               min="0" max="2147483647" value="<?= esc(old('stock', $product['stock'])) ?>" required>
                        <?php if (isset($errors['stock'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['stock']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="prodStatus" class="form-label fw-semibold">Status</label>
                        <select id="prodStatus" name="status"
                                class="form-select <?= isset($errors['status']) ? 'is-invalid' : '' ?>" required>
                            <option value="active" <?= old('status', $product['status']) === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= old('status', $product['status']) === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                        <?php if (isset($errors['status'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['status']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Foto Produk Saat Ini</label>
                    <div>
                        <?php if (!empty($product['image'])): ?>
                            <img src="<?= base_url('uploads/products/' . esc($product['image'])) ?>"
                                 class="rounded-3 border shadow-sm" width="140" alt="<?= esc($product['name']) ?>">
                        <?php else: ?>
                            <span class="text-muted small fst-italic">Belum ada foto</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="prodImage" class="form-label fw-semibold">Ganti Foto (Opsional)</label>
                    <input id="prodImage" type="file" name="image"
                           class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?>"
                           accept="image/jpeg,image/png,image/webp">
                    <div class="form-text">Kosongkan jika tidak ingin mengganti foto. Maks 2 MB (JPG, PNG, WEBP).</div>
                    <?php if (isset($errors['image'])): ?>
                        <div class="invalid-feedback"><?= esc($errors['image']) ?></div>
                    <?php endif; ?>

                    <div id="imagePreviewContainer" class="mt-3 d-none">
                        <p class="small fw-semibold text-muted mb-1">Preview Foto Baru:</p>
                        <img id="imagePreview" src="" alt="Preview foto baru" class="rounded-3 border shadow-sm" style="max-height: 180px;">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-touch px-4">
                        <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Update
                    </button>
                    <a href="/admin/products" class="btn btn-outline-secondary btn-touch px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('prodImage')?.addEventListener('change', function () {
    const file = this.files[0];
    const container = document.getElementById('imagePreviewContainer');
    const preview = document.getElementById('imagePreview');
    if (file && file.type.startsWith('image/')) {
        preview.src = URL.createObjectURL(file);
        container.classList.remove('d-none');
    } else {
        container.classList.add('d-none');
    }
});
</script>
<?= $this->endSection() ?>
