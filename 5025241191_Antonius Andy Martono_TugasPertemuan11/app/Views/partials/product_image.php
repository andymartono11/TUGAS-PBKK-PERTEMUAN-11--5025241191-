<?php
$categoryName = strtolower((string) ($product['category_name'] ?? ''));
$categoryClass = '';
$categoryIcon = 'bi-box-seam';

if (str_contains($categoryName, 'elektronik')) {
    $categoryClass = 'se-placeholder--elektronik';
    $categoryIcon = 'bi-headphones';
} elseif (str_contains($categoryName, 'fashion')) {
    $categoryClass = 'se-placeholder--fashion';
    $categoryIcon = 'bi-bag-heart';
} elseif (str_contains($categoryName, 'aksesoris')) {
    $categoryClass = 'se-placeholder--aksesoris';
    $categoryIcon = 'bi-smartwatch';
}

$imgClass = $imgClass ?? '';
$filename = basename((string) ($product['image'] ?? ''));
$demoImage = 'assets/images/products/' . $filename;
$upload = 'uploads/products/' . $filename;
$src = is_file(FCPATH . $demoImage) ? $demoImage : $upload;
$priority = $priority ?? false;
?>
<?php if ($filename !== '' && is_file(FCPATH . $src)): ?>
    <img src="<?= esc(base_url($src), 'attr') ?>"
         class="<?= esc($imgClass) ?>"
         alt="<?= esc($product['name'], 'attr') ?>" <?= $priority ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
<?php else: ?>
    <div class="se-placeholder <?= $categoryClass ?>" role="img" aria-label="<?= esc($product['name']) ?>">
        <i class="bi <?= $categoryIcon ?> se-placeholder-icon" aria-hidden="true"></i>
        <span class="se-placeholder-label"><?= esc($product['category_name'] ?? 'Produk') ?></span>
    </div>
<?php endif; ?>
