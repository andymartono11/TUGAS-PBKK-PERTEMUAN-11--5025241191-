<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<nav aria-label="Breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="/">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Admin Kategori</li>
    </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Manajemen Kategori</h1>
        <p class="text-muted small mb-0">Kelola kategori produk toko Anda</p>
    </div>
    <div class="d-flex gap-2">
        <a href="/admin/products" class="btn btn-outline-secondary btn-touch">
            <i class="bi bi-box-seam me-1" aria-hidden="true"></i>Kelola Produk
        </a>
        <a href="/admin/categories/create" class="btn btn-primary btn-touch">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Kategori
        </a>
    </div>
</div>

<div class="se-card overflow-hidden">
    <div class="p-3 border-bottom bg-white">
        <div class="row align-items-center g-2">
            <div class="col-md-5">
                <label for="categoryTableSearch" class="visually-hidden">Cari kategori</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted" aria-hidden="true"></i></span>
                    <input id="categoryTableSearch" type="search" class="form-control" placeholder="Cari nama atau slug kategori...">
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="categoryTable">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama</th>
                    <th>Slug</th>
                    <th class="text-end" style="width: 200px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-5">
                            <i class="bi bi-tags fs-2 d-block mb-2" aria-hidden="true"></i>
                            Belum ada kategori. <a href="/admin/categories/create">Tambah kategori pertama</a>.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($categories as $i => $item): ?>
                        <tr class="searchable-row" data-search="<?= esc(strtolower($item['name'] . ' ' . $item['slug'])) ?>">
                            <td class="text-muted"><?= $i + 1 ?></td>
                            <td class="fw-semibold"><?= esc($item['name']) ?></td>
                            <td><code><?= esc($item['slug']) ?></code></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="/admin/categories/edit/<?= $item['id'] ?>"
                                       class="btn btn-outline-primary btn-sm"
                                       aria-label="Edit kategori <?= esc($item['name']) ?>">
                                        <i class="bi bi-pencil-square me-1" aria-hidden="true"></i>Edit
                                    </a>
                                    <button type="button"
                                            class="btn btn-outline-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteCategoryModal"
                                            data-action="/admin/categories/delete/<?= $item['id'] ?>"
                                            data-name="<?= esc($item['name']) ?>"
                                            aria-label="Hapus kategori <?= esc($item['name']) ?>">
                                        <i class="bi bi-trash me-1" aria-hidden="true"></i>Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr id="categoryEmptySearch" class="d-none">
                        <td colspan="4" class="text-center text-muted py-4">Tidak ada kategori yang cocok dengan pencarian Anda.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Konfirmasi Hapus (HCI #5 Pencegahan Error) -->
<div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-labelledby="deleteCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: var(--se-radius-lg);">
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title h5 fw-bold text-danger" id="deleteCategoryModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>Konfirmasi Hapus Kategori
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Apakah Anda yakin ingin menghapus kategori <strong id="deleteCategoryName"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteCategoryForm" method="post" action="">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1" aria-hidden="true"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('categoryTableSearch')?.addEventListener('input', function () {
    const q = this.value.trim().toLowerCase();
    const rows = document.querySelectorAll('#categoryTable tbody .searchable-row');
    let visible = 0;
    rows.forEach(function (row) {
        const match = row.dataset.search.includes(q);
        row.classList.toggle('d-none', !match);
        if (match) visible++;
    });
    document.getElementById('categoryEmptySearch')?.classList.toggle('d-none', visible > 0);
});

document.getElementById('deleteCategoryModal')?.addEventListener('show.bs.modal', function (event) {
    const btn = event.relatedTarget;
    document.getElementById('deleteCategoryName').textContent = btn.getAttribute('data-name');
    document.getElementById('deleteCategoryForm').setAttribute('action', btn.getAttribute('data-action'));
});
</script>
<?= $this->endSection() ?>
