<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="store-hero" aria-labelledby="store-title">
    <div class="store-hero-copy">
        <p class="store-hero-label"><i class="bi bi-stars" aria-hidden="true"></i> Koleksi pilihan</p>
        <h1 id="store-title">Temukan<br>favorit barumu.</h1>
        <p class="store-intro">Jelajahi elektronik, fashion, dan aksesoris pilihan untuk kebutuhan sehari-hari.</p>
        <a class="btn btn-primary btn-touch store-hero-button" href="<?= url_to('catalog') ?>">
            Jelajahi katalog <i class="bi bi-arrow-up-right ms-2" aria-hidden="true"></i>
        </a>
        <form class="store-search" action="<?= url_to('catalog') ?>" method="get" role="search" aria-label="Pencarian produk" data-no-loading>
            <label class="visually-hidden" for="store-search">Cari produk</label>
            <i class="bi bi-search" aria-hidden="true"></i>
            <input id="store-search" name="q" type="search" maxlength="100" placeholder="Cari produk…" required>
            <button type="submit">Cari</button>
        </form>
    </div>
    <?php if ($highlight !== null): ?>
        <div class="store-hero-media">
            <?= view('partials/product_image', ['product' => $highlight, 'priority' => true]) ?>
            <a class="store-highlight" href="<?= url_to('product.detail', $highlight['id']) ?>">
                <span>
                    <small>Produk pilihan</small>
                    <strong><?= esc($highlight['name']) ?></strong>
                    <span>Rp<?= number_format($highlight['price'], 0, ',', '.') ?></span>
                </span>
                <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
            </a>
        </div>
    <?php endif; ?>
</section>

<section class="store-section" aria-labelledby="store-categories">
    <h2 id="store-categories">Belanja berdasarkan kategori</h2>
    <?php
    $categoryIcons = [
        'elektronik' => 'bi-headphones',
        'fashion' => 'bi-bag',
        'aksesoris' => 'bi-watch',
    ];
    ?>
    <?php if ($categories === []): ?>
        <p class="text-muted mb-0">Kategori segera tersedia.</p>
    <?php else: ?>
        <div class="store-categories">
            <?php foreach ($categories as $category): ?>
                <a class="store-category" href="<?= url_to('catalog') . '?' . http_build_query(['category' => $category['id']]) ?>">
                    <span class="store-category-icon"><i class="bi <?= $categoryIcons[$category['slug']] ?? 'bi-grid' ?>" aria-hidden="true"></i></span>
                    <span>
                        <strong><?= esc($category['name']) ?></strong>
                        <small><?= (int) $category['product_count'] ?> produk</small>
                    </span>
                    <i class="bi bi-arrow-right ms-auto" aria-hidden="true"></i>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?= view('partials/home_product_section', [
    'headingId' => 'produk-terbaru',
    'heading' => 'Produk terbaru',
    'products' => $latestProducts,
    'emptyMessage' => 'Produk terbaru segera tersedia.',
]) ?>

<?= view('partials/home_product_section', [
    'headingId' => 'produk-terlaris',
    'heading' => 'Produk terlaris',
    'products' => $bestSellers,
    'emptyMessage' => 'Produk terlaris belum tersedia.',
]) ?>
<?= $this->endSection() ?>
