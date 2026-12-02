<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<nav aria-label="Breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="<?= url_to('home') ?>">Beranda</a></li>
        <li class="breadcrumb-item active" aria-current="page">Tentang</li>
    </ol>
</nav>

<section class="se-card p-4 p-md-5 mb-4">
    <h1 class="h2 fw-bold mb-3">Tentang ShopEase</h1>
    <p class="text-muted mb-3">
        ShopEase adalah prototipe toko online untuk menjelajahi elektronik, fashion, dan aksesoris.
        Pengunjung dapat mencari produk dan melihat harga, deskripsi, serta ketersediaan stok di katalog.
    </p>
    <p class="text-muted mb-4">
        Proyek ini menerapkan arsitektur Model–View–Controller dengan CodeIgniter 4.
        Katalog dan peringkat produk terlaris menggunakan data simulasi.
    </p>
    <a href="<?= url_to('catalog') ?>" class="btn btn-primary btn-touch px-4">
        Jelajahi katalog <i class="bi bi-arrow-up-right ms-1" aria-hidden="true"></i>
    </a>
</section>

<section aria-labelledby="about-features">
    <h2 id="about-features" class="h4 fw-bold mb-3">Yang tersedia di ShopEase</h2>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="se-card p-4 h-100">
                <i class="bi bi-search text-primary fs-3 mb-2 d-block" aria-hidden="true"></i>
                <h3 class="h6 fw-bold">Pencarian produk</h3>
                <p class="small text-muted mb-0">Temukan produk berdasarkan nama atau kategori.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="se-card p-4 h-100">
                <i class="bi bi-box-seam text-primary fs-3 mb-2 d-block" aria-hidden="true"></i>
                <h3 class="h6 fw-bold">Informasi produk</h3>
                <p class="small text-muted mb-0">Lihat gambar, harga, deskripsi, dan jumlah stok.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="se-card p-4 h-100">
                <i class="bi bi-chat-dots text-primary fs-3 mb-2 d-block" aria-hidden="true"></i>
                <h3 class="h6 fw-bold">Formulir kontak</h3>
                <p class="small text-muted mb-0">Coba simulasi pengiriman pesan di halaman Kontak.</p>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
