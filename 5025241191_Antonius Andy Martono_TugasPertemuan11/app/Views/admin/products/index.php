<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<nav aria-label="Breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="/">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Admin Produk</li>
    </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Manajemen Produk</h1>
        <p class="text-muted small mb-0">Kelola daftar produk, stok, harga, dan foto</p>
    </div>
    <div class="d-flex gap-2">
        <a href="/admin/categories" class="btn btn-outline-secondary btn-touch">
            <i class="bi bi-tags me-1" aria-hidden="true"></i>Kelola Kategori
        </a>
        <a href="/admin/products/create" class="btn btn-primary btn-touch">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Produk
        </a>
    </div>
</div>

<div class="se-card overflow-hidden">
    <div class="p-3 border-bottom bg-white">
        <div class="row align-items-center g-2">
            <div class="col-md-5">
                <label for="productTableSearch" class="visually-hidden">Cari produk</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted" aria-hidden="true"></i></span>
                    <input id="productTableSearch" type="search" class="form-control" placeholder="Cari nama produk atau kategori...">
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="productTable">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 72px;">Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th class="text-end" style="width: 220px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            <i class="bi bi-box-seam fs-2 d-block mb-2" aria-hidden="true"></i>
                            Belum ada produk. <a href="/admin/products/create">Tambah produk pertama</a>.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $i => $p): ?>
                        <tr class="searchable-row" data-search="<?= esc(strtolower($p['name'] . ' ' . $p['category_name'])) ?>">
                            <td class="text-muted"><?= $i + 1 ?></td>
                            <td>
                                <div class="se-thumb border">
                                    <?= view('partials/product_image', ['product' => $p]) ?>
                                </div>
                            </td>
                            <td class="fw-semibold"><?= esc($p['name']) ?></td>
                            <td><span class="se-badge-category"><?= esc($p['category_name']) ?></span></td>
                            <td class="fw-semibold">Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                            <td>
                                <?php if ((int) $p['stock'] === 0): ?>
                                    <span class="badge bg-danger">0 (Habis)</span>
                                <?php elseif ((int) $p['stock'] <= 10): ?>
                                    <span class="badge bg-warning text-dark"><?= (int) $p['stock'] ?> (Menipis)</span>
                                <?php else: ?>
                                    <span><?= (int) $p['stock'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($p['status'] === 'active'): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="/admin/products/edit/<?= $p['id'] ?>"
                                       class="btn btn-outline-primary btn-sm"
                                       aria-label="Edit produk <?= esc($p['name']) ?>">
                                        <i class="bi bi-pencil-square me-1" aria-hidden="true"></i>Edit
                                    </a>
                                    <?php if ($p['status'] === 'active'): ?>
                                        <button type="button"
                                                class="btn btn-outline-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deactivateProductModal"
                                                data-action="/admin/products/deactivate/<?= $p['id'] ?>"
                                                data-name="<?= esc($p['name']) ?>"
                                                aria-label="Nonaktifkan produk <?= esc($p['name']) ?>">
                                            <i class="bi bi-slash-circle me-1" aria-hidden="true"></i>Nonaktifkan
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr id="productEmptySearch" class="d-none">
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada produk yang cocok dengan pencarian Anda.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Konfirmasi Nonaktifkan Produk -->
<div class="modal fade" id="deactivateProductModal" tabindex="-1" aria-labelledby="deactivateProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: var(--se-radius-lg);">
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title h5 fw-bold text-danger" id="deactivateProductModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>Konfirmasi Nonaktifkan Produk
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Apakah Anda yakin ingin menonaktifkan <strong id="deactivateProductName"></strong>? Produk yang dinonaktifkan tidak akan tampil di katalog publik.</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deactivateProductForm" method="post" action="">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-slash-circle me-1" aria-hidden="true"></i>Ya, Nonaktifkan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('productTableSearch')?.addEventListener('input', function () {
    const q = this.value.trim().toLowerCase();
    const rows = document.querySelectorAll('#productTable tbody .searchable-row');
    let visible = 0;
    rows.forEach(function (row) {
        const match = row.dataset.search.includes(q);
        row.classList.toggle('d-none', !match);
        if (match) visible++;
    });
    document.getElementById('productEmptySearch')?.classList.toggle('d-none', visible > 0);
});

document.getElementById('deactivateProductModal')?.addEventListener('show.bs.modal', function (event) {
    const btn = event.relatedTarget;
    document.getElementById('deactivateProductName').textContent = btn.getAttribute('data-name');
    document.getElementById('deactivateProductForm').setAttribute('action', btn.getAttribute('data-action'));
});
</script>
<?= $this->endSection() ?>
