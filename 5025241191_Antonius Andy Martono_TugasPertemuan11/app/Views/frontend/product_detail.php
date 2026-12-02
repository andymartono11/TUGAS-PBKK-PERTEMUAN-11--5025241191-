<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<nav aria-label="Breadcrumb" class="mb-4">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="<?= url_to('home') ?>">Beranda</a></li>
        <li class="breadcrumb-item"><a href="<?= url_to('catalog') ?>">Katalog</a></li>
        <li class="breadcrumb-item">
            <a href="<?= url_to('catalog') . '?category=' . (int) $product['category_id'] ?>"><?= esc($product['category_name']) ?></a>
        </li>
        <li class="breadcrumb-item active" aria-current="page"><?= esc($product['name']) ?></li>
    </ol>
</nav>

<div class="se-card p-3 p-md-4 mb-5">
    <div class="row g-4 align-items-start">
        <div class="col-md-5">
            <div class="se-product-media rounded-3 overflow-hidden border" style="aspect-ratio: 1 / 1;">
                <?= view('partials/product_image', ['product' => $product]) ?>
            </div>
        </div>

        <div class="col-md-7">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <a href="<?= url_to('catalog') . '?category=' . (int) $product['category_id'] ?>" class="se-badge-category text-decoration-none">
                    <?= esc($product['category_name']) ?>
                </a>
                <?php if ((int) $product['stock'] === 0): ?>
                    <span class="badge bg-danger">Stok Habis</span>
                <?php elseif ((int) $product['stock'] <= 10): ?>
                    <span class="badge bg-warning text-dark">Stok Menipis</span>
                <?php else: ?>
                    <span class="badge bg-success">Tersedia</span>
                <?php endif; ?>
            </div>

            <h1 class="h2 fw-bold mb-2"><?= esc($product['name']) ?></h1>
            <p class="display-6 fw-bold text-primary mb-4">
                Rp <?= number_format($product['price'], 0, ',', '.') ?>
            </p>

            <div class="mb-4">
                <h2 class="h6 fw-bold text-uppercase text-muted small mb-2">Deskripsi Produk</h2>
                <p class="text-body mb-0">
                    <?= !empty($product['description']) ? nl2br(esc($product['description'])) : 'Tidak ada deskripsi tambahan untuk produk ini.' ?>
                </p>
            </div>

            <!-- Blok Informasi Produk -->
            <div class="bg-light rounded-3 p-3 mb-4 border">
                <h2 class="h6 fw-bold mb-3">Informasi Produk</h2>
                <dl class="row mb-0 small">
                    <dt class="col-sm-4 text-muted">Kategori</dt>
                    <dd class="col-sm-8 fw-semibold"><?= esc($product['category_name']) ?></dd>

                    <dt class="col-sm-4 text-muted mb-0">Ketersediaan Stok</dt>
                    <dd class="col-sm-8 mb-0 fw-semibold">
                        <?php if ((int) $product['stock'] > 0): ?>
                            <?= (int) $product['stock'] ?> unit tersedia
                        <?php else: ?>
                            <span class="text-danger">Habis</span>
                        <?php endif; ?>
                    </dd>
                </dl>
            </div>

            <!-- Aksi Sekunder (tanpa tombol keranjang/beli) -->
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= url_to('catalog') ?>" class="btn btn-outline-secondary btn-touch px-4">
                    <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali ke Katalog
                </a>
                <a href="<?= url_to('contact') ?>" class="btn btn-outline-primary btn-touch px-4">
                    <i class="bi bi-chat-dots me-1" aria-hidden="true"></i>Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Produk Terkait -->
<?php if (!empty($relatedProducts)): ?>
    <section aria-labelledby="heading-related">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 id="heading-related" class="h4 fw-bold mb-0">Produk Terkait</h2>
            <a href="<?= url_to('catalog') . '?category=' . (int) $product['category_id'] ?>" class="btn btn-outline-primary btn-sm">
                Lihat Kategori Ini <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
            </a>
        </div>
        <div class="row g-3 g-md-4">
            <?php foreach ($relatedProducts as $rp): ?>
                <div class="col-6 col-md-3">
                    <?= view('partials/product_card', ['p' => $rp]) ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
<?= $this->endSection() ?>
