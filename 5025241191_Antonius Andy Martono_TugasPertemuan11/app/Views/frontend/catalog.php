<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<nav aria-label="Breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="<?= url_to('home') ?>">Beranda</a></li>
        <li class="breadcrumb-item active" aria-current="page">Katalog Produk</li>
    </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Katalog Produk ShopEase</h1>
        <p class="text-muted small mb-0">
            Menampilkan <strong><?= count($products) ?></strong> dari <strong><?= (int) $totalProducts ?></strong> produk
        </p>
    </div>
</div>

<!-- Filter & Search Bar -->
<div class="se-card p-3 p-md-4 mb-4">
    <form method="get" action="<?= url_to('catalog') ?>" class="row g-3 align-items-end" data-no-loading>
        <div class="col-md-4">
            <label for="catalogSearch" class="form-label small fw-semibold text-muted">Cari Produk</label>
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted" aria-hidden="true"></i></span>
                <input id="catalogSearch" type="search" name="q" class="form-control" maxlength="100"
                       placeholder="Ketik nama produk..." value="<?= esc($q) ?>">
            </div>
        </div>
        <div class="col-md-3">
            <label for="catalogCategory" class="form-label small fw-semibold text-muted">Kategori</label>
            <select id="catalogCategory" name="category" class="form-select">
                <option value="">Semua Kategori</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $categoryId == $c['id'] ? 'selected' : '' ?>>
                        <?= esc($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label for="catalogSort" class="form-label small fw-semibold text-muted">Urutkan</label>
            <select id="catalogSort" name="sort" class="form-select">
                <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Terbaru</option>
                <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Harga: Terendah ke Tertinggi</option>
                <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Harga: Tertinggi ke Terendah</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-touch flex-fill">Terapkan</button>
            <?php if ($q !== '' || $categoryId > 0 || $sort !== 'newest'): ?>
                <a href="<?= url_to('catalog') ?>" class="btn btn-outline-secondary btn-touch" title="Reset semua filter" aria-label="Reset semua filter">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                </a>
            <?php endif; ?>
        </div>
    </form>

    <!-- Active Filter Chips -->
    <?php
    $hasActiveFilter = $q !== '' || $categoryId > 0 || $sort !== 'newest';
    $buildFilterUrl = static function (array $overrides) use ($q, $categoryId, $sort): string {
        $params = [
            'q'        => $q,
            'category' => $categoryId > 0 ? $categoryId : '',
            'sort'     => $sort !== 'newest' ? $sort : '',
        ];
        foreach ($overrides as $k => $v) {
            $params[$k] = $v;
        }
        $filtered = array_filter($params, static fn($val) => $val !== '' && $val !== null && $val !== 0);
        return url_to('catalog') . ($filtered ? '?' . http_build_query($filtered) : '');
    };
    $sortLabels = [
        'price_asc'  => 'Harga Terendah',
        'price_desc' => 'Harga Tertinggi',
    ];
    ?>
    <?php if ($hasActiveFilter): ?>
        <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-3 border-top">
            <span class="small text-muted me-1">Filter aktif:</span>
            <?php if ($q !== ''): ?>
                <a href="<?= esc($buildFilterUrl(['q' => ''])) ?>" class="se-filter-chip" aria-label="Hapus filter pencarian <?= esc($q) ?>">
                    <span>Cari: "<?= esc($q) ?>"</span>
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </a>
            <?php endif; ?>
            <?php if ($categoryId > 0 && $activeCategoryName !== ''): ?>
                <a href="<?= esc($buildFilterUrl(['category' => ''])) ?>" class="se-filter-chip" aria-label="Hapus filter kategori <?= esc($activeCategoryName) ?>">
                    <span>Kategori: <?= esc($activeCategoryName) ?></span>
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </a>
            <?php endif; ?>
            <?php if ($sort !== 'newest' && isset($sortLabels[$sort])): ?>
                <a href="<?= esc($buildFilterUrl(['sort' => ''])) ?>" class="se-filter-chip" aria-label="Hapus urutan <?= esc($sortLabels[$sort]) ?>">
                    <span>Urutan: <?= esc($sortLabels[$sort]) ?></span>
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </a>
            <?php endif; ?>
            <a href="<?= url_to('catalog') ?>" class="small text-danger ms-auto text-decoration-none fw-semibold">Hapus semua</a>
        </div>
    <?php endif; ?>
</div>

<?php if (empty($products)): ?>
    <div class="se-card p-5 text-center">
        <i class="bi bi-search fs-1 text-muted d-block mb-3" aria-hidden="true"></i>
        <h2 class="h5 fw-bold mb-2">Produk tidak ditemukan</h2>
        <p class="text-muted mb-4">Coba gunakan kata kunci lain atau hapus filter kategori yang sedang aktif.</p>
        <a href="<?= url_to('catalog') ?>" class="btn btn-primary btn-touch px-4">
            <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i>Reset Pencarian
        </a>
    </div>
<?php else: ?>
    <div class="row g-3 g-md-4 mb-4">
        <?php foreach ($products as $p): ?>
            <div class="col-6 col-md-3">
                <?= view('partials/product_card', ['p' => $p]) ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="mt-4">
        <?= $pager->links('default', 'bootstrap_full') ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
