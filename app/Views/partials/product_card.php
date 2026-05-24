<?php /** @var array $product */ ?>
<?php
$cover = $product['cover_image'] ?? '';
$coverPath = null;
if ($cover) {
    if (str_starts_with($cover, 'uploads/')) {
        $coverPath = '/' . ltrim($cover, '/');
    } else {
        $coverPath = '/assets/img/products/' . $cover;
    }
}
?>
<a href="/products/<?= e($product['slug']) ?>" class="text-decoration-none text-reset">
  <div class="oh-card h-100 d-flex flex-column">
    <div class="oh-card-img <?= $coverPath && !str_ends_with($coverPath, '.svg') ? 'bg-cover' : '' ?>">
      <?php if ($coverPath): ?>
        <img src="<?= e($coverPath) ?>" alt="<?= e($product['title']) ?>" loading="lazy">
      <?php else: ?>
        <i class="fas fa-box text-white" style="font-size:3rem;"></i>
      <?php endif; ?>
    </div>
    <div class="p-3 d-flex flex-column flex-grow-1">
      <?php if (!empty($product['category_name'])): ?>
        <span class="oh-tag mb-2"><i class="fas fa-tag"></i> <?= e($product['category_name']) ?></span>
      <?php endif; ?>
      <h6 class="mb-1 fw-bold"><?= e($product['title']) ?></h6>
      <p class="text-muted small mb-3 flex-grow-1" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
        <?= e($product['short_desc'] ?? '') ?>
      </p>
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <span class="oh-price"><?= money($product['price']) ?></span>
          <?php if (!empty($product['compare_price']) && (float) $product['compare_price'] > (float) $product['price']): ?>
            <span class="oh-price-old small"><?= money($product['compare_price']) ?></span>
          <?php endif; ?>
        </div>
        <span class="btn-oh-primary btn-sm"><i class="fas fa-arrow-right"></i></span>
      </div>
    </div>
  </div>
</a>
