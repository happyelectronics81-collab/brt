<?php
/** @var array $product */
/** @var array $related */
$cover = $product['cover_image'] ?? '';
$coverPath = $cover ? (str_starts_with($cover, 'uploads/') ? '/' . ltrim($cover, '/') : '/assets/img/products/' . $cover) : null;
$discount = (!empty($product['compare_price']) && (float) $product['compare_price'] > (float) $product['price'])
    ? (int) round((1 - $product['price'] / $product['compare_price']) * 100)
    : 0;
?>
<section class="py-4 py-lg-5">
  <div class="container">
    <nav class="text-muted small mb-3">
      <a href="/" class="text-reset text-decoration-none">Home</a>
      <i class="fas fa-chevron-right mx-1 small"></i>
      <a href="/products" class="text-reset text-decoration-none">Products</a>
      <?php if (!empty($product['category_name'])): ?>
        <i class="fas fa-chevron-right mx-1 small"></i>
        <a href="/products?category=<?= e($product['category_slug']) ?>" class="text-reset text-decoration-none"><?= e($product['category_name']) ?></a>
      <?php endif; ?>
    </nav>

    <div class="row g-4 g-lg-5">
      <div class="col-12 col-lg-7">
        <div class="oh-detail-img <?= $coverPath && !str_ends_with($coverPath, '.svg') ? 'bg-cover' : '' ?>">
          <?php if ($coverPath): ?>
            <img src="<?= e($coverPath) ?>" alt="<?= e($product['title']) ?>">
          <?php else: ?>
            <i class="fas fa-box text-white" style="font-size:4rem;"></i>
          <?php endif; ?>
        </div>

        <h3 class="fw-bold mt-4 mb-3">About this product</h3>
        <div class="oh-card p-4">
          <?php foreach (explode("\n\n", $product['description']) as $para): ?>
            <p class="mb-2 text-muted" style="white-space:pre-line;"><?= e($para) ?></p>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="col-12 col-lg-5">
        <div class="oh-card p-4 p-lg-4 position-sticky" style="top: 90px;">
          <?php if (!empty($product['category_name'])): ?>
            <span class="oh-tag mb-2"><i class="fas fa-tag"></i> <?= e($product['category_name']) ?></span>
          <?php endif; ?>
          <h1 class="fw-bold" style="font-size: 1.85rem;"><?= e($product['title']) ?></h1>
          <p class="text-muted"><?= e($product['short_desc']) ?></p>

          <div class="d-flex align-items-center gap-3 my-3">
            <span class="oh-price" style="font-size: 2rem;"><?= money($product['price']) ?></span>
            <?php if (!empty($product['compare_price']) && (float) $product['compare_price'] > (float) $product['price']): ?>
              <span class="oh-price-old"><?= money($product['compare_price']) ?></span>
              <span class="oh-pill bg-danger-soft">-<?= $discount ?>%</span>
            <?php endif; ?>
          </div>

          <form action="/cart/add" method="post" class="d-grid gap-2">
            <?= csrf() ?>
            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
            <input type="hidden" name="quantity" value="1">
            <input type="hidden" name="redirect" value="cart">
            <button type="submit" class="btn-oh-primary py-3"><i class="fas fa-bolt me-2"></i>Buy now</button>
          </form>
          <form action="/cart/add" method="post" class="d-grid mt-2">
            <?= csrf() ?>
            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
            <input type="hidden" name="quantity" value="1">
            <button type="submit" class="btn-oh-outline"><i class="fas fa-cart-plus me-2"></i>Add to cart</button>
          </form>

          <hr class="opacity-25 my-4">

          <ul class="list-unstyled small text-muted mb-0">
            <li class="mb-2"><i class="fas fa-bolt me-2 text-warning"></i>Instant digital download</li>
            <li class="mb-2"><i class="fas fa-shield-halved me-2 text-success"></i>14-day money-back guarantee</li>
            <li class="mb-2"><i class="fas fa-rotate me-2 text-info"></i>Free lifetime updates</li>
            <li><i class="fas fa-lock me-2 text-primary"></i>Secure signed download links</li>
          </ul>
        </div>
      </div>
    </div>

    <?php if (!empty($related)): ?>
      <section class="mt-5">
        <h3 class="fw-bold mb-3">Related products</h3>
        <div class="row g-3 g-md-4">
          <?php foreach ($related as $r): ?>
            <div class="col-12 col-sm-6 col-lg-3">
              <?= \App\Core\View::partial('product_card', ['product' => $r]) ?>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>
  </div>
</section>
