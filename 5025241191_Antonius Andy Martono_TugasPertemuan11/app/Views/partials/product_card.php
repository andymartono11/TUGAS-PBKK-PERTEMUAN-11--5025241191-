<article class="se-card se-card-hover store-product h-100 d-flex flex-column">
    <div class="se-product-media">
        <?= view('partials/product_image', ['product' => $p]) ?>
        <?php if ((int) $p['stock'] === 0): ?>
            <span class="badge bg-danger position-absolute top-0 end-0 m-2">Stok habis</span>
        <?php elseif ((int) $p['stock'] <= 10): ?>
            <span class="badge text-bg-warning position-absolute top-0 end-0 m-2">Stok menipis</span>
        <?php endif; ?>
    </div>
    <div class="card-body p-3 d-flex flex-column flex-grow-1">
        <p class="store-product-category"><?= esc($p['category_name']) ?></p>
        <h3 class="store-product-title"><?= esc($p['name']) ?></h3>
        <p class="se-price mb-3">Rp<?= number_format($p['price'], 0, ',', '.') ?></p>
        <a href="<?= url_to('product.detail', $p['id']) ?>" class="store-product-link mt-auto"
           aria-label="Detail <?= esc($p['name'], 'attr') ?>">
            Detail produk <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
        </a>
    </div>
</article>
