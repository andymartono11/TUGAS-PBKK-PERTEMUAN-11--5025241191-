<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'ShopEase') ?> | ShopEase</title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/images/favicon.svg') ?>">
    <link href="<?= base_url('assets/lib/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/lib/bootstrap-icons/bootstrap-icons.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body>
<a href="#main-content" class="skip-link">Lewati ke konten utama</a>

<nav class="navbar navbar-expand-lg se-navbar sticky-top" aria-label="Navigasi utama">
    <div class="container">
        <a class="navbar-brand py-1" href="<?= url_to('home') ?>" aria-label="Beranda ShopEase">
            <?= view('partials/brand_logo', ['variant' => 'dark']) ?>
        </a>
        <button class="navbar-toggler btn-touch" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <?php $uri = trim(uri_string(), '/'); ?>
            <ul class="navbar-nav me-auto gap-lg-1 mt-2 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $uri === '' ? 'active' : '' ?>" <?= $uri === '' ? 'aria-current="page"' : '' ?> href="<?= url_to('home') ?>">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($uri, 'catalog') || str_starts_with($uri, 'product') ? 'active' : '' ?>"
                       <?= str_starts_with($uri, 'catalog') ? 'aria-current="page"' : '' ?> href="<?= url_to('catalog') ?>">Katalog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $uri === 'about' ? 'active' : '' ?>" <?= $uri === 'about' ? 'aria-current="page"' : '' ?> href="<?= url_to('about') ?>">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $uri === 'contact' ? 'active' : '' ?>" <?= $uri === 'contact' ? 'aria-current="page"' : '' ?> href="<?= url_to('contact') ?>">Kontak</a>
                </li>
                <?php if (session()->get('logged_in') && session()->get('role') === 'admin'): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= str_starts_with($uri, 'admin') ? 'active' : '' ?>"
                           href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-shield-lock me-1" aria-hidden="true"></i>Admin
                        </a>
                        <ul class="dropdown-menu shadow-sm border-0">
                            <li>
                                <a class="dropdown-item <?= str_starts_with($uri, 'admin/categories') ? 'active' : '' ?>" href="/admin/categories">
                                    <i class="bi bi-tags me-2" aria-hidden="true"></i>Kelola Kategori
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item <?= str_starts_with($uri, 'admin/products') ? 'active' : '' ?>" href="/admin/products">
                                    <i class="bi bi-box-seam me-2" aria-hidden="true"></i>Kelola Produk
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav align-items-lg-center gap-2 mt-2 mt-lg-0">
                <?php if (session()->get('logged_in')): ?>
                    <li class="nav-item">
                        <span class="navbar-text text-dark fw-medium small me-lg-2">
                            <i class="bi bi-person-circle text-primary me-1" aria-hidden="true"></i>
                            Halo, <?= esc(session()->get('name')) ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <form action="/logout" method="post" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-secondary btn-sm btn-touch">
                                <i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i>Logout
                            </button>
                        </form>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-primary btn-sm btn-touch px-3" href="/login">Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary btn-sm btn-touch px-3" href="/register">Daftar</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main id="main-content" class="container py-4 py-md-5" tabindex="-1">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2 fs-5" aria-hidden="true"></i>
            <div><?= esc(session()->getFlashdata('success')) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-5" aria-hidden="true"></i>
            <div><?= esc(session()->getFlashdata('error')) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <div class="d-flex align-items-center fw-semibold mb-1">
                <i class="bi bi-exclamation-circle-fill me-2" aria-hidden="true"></i>
                <span>Mohon periksa kembali data yang Anda masukkan:</span>
            </div>
            <ul class="mb-0 ps-4 small">
                <?php foreach (session()->getFlashdata('errors') as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<footer class="se-footer py-5">
    <div class="container">
        <div class="row gy-4 align-items-center">
            <div class="col-md-5">
                <a href="<?= url_to('home') ?>" class="text-decoration-none d-inline-block mb-2" aria-label="Beranda ShopEase">
                    <?= view('partials/brand_logo', ['variant' => 'light']) ?>
                </a>
                <p class="small text-secondary mb-0">
                    Elektronik, fashion, dan aksesoris pilihan.
                </p>
            </div>
            <div class="col-md-4">
                <h2 class="h6 text-white fw-bold mb-2">Jelajahi</h2>
                <ul class="list-unstyled d-flex flex-wrap gap-3 mb-0 small">
                    <li><a href="<?= url_to('home') ?>">Beranda</a></li>
                    <li><a href="<?= url_to('catalog') ?>">Katalog</a></li>
                    <li><a href="<?= url_to('about') ?>">Tentang</a></li>
                    <li><a href="<?= url_to('contact') ?>">Kontak</a></li>
                </ul>
            </div>
            <div class="col-md-3 text-md-end small text-secondary">
                &copy; <?= date('Y') ?> ShopEase
            </div>
        </div>
    </div>
</footer>

<script src="<?= base_url('assets/lib/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form:not([data-no-loading])').forEach(function (form) {
        form.addEventListener('submit', function () {
            if (!form.checkValidity()) return;
            const btn = form.querySelector('button[type="submit"]');
            if (btn && !btn.disabled) {
                btn.disabled = true;
                const label = btn.innerHTML;
                btn.setAttribute('data-original-html', label);
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...';
            }
        });
    });
});
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
