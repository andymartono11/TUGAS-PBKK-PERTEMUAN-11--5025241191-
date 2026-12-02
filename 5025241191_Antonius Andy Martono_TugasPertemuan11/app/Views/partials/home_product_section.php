<section class="store-section" aria-labelledby="<?= esc($headingId, 'attr') ?>">
    <div class="store-section-header">
        <h2 id="<?= esc($headingId, 'attr') ?>"><?= esc($heading) ?></h2>
        <a href="<?= url_to('catalog') ?>">Lihat katalog <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
    </div>
    <?php if ($products === []): ?>
        <p class="text-muted mb-0"><?= esc($emptyMessage) ?></p>
    <?php else: ?>
        <div class="row row-cols-2 row-cols-lg-4 g-3 g-lg-4">
            <?php foreach ($products as $product): ?>
                <div class="col">
                    <?= view('partials/product_card', ['p' => $product]) ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
