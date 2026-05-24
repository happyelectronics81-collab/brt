<?php
/** @var array $products */
/** @var int $total */
/** @var int $page */
/** @var int $per_page */
/** @var array $filters */
/** @var array $categories */
$pages = (int) max(1, ceil($total / $per_page));
$qs = function (array $overrides) use ($filters) {
    return http_build_query(array_filter(array_merge($filters, $overrides), fn($v) => $v !== '' && $v !== null));
};
?>
<section class="py-4 py-lg-5">
  <div class="container">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-4 gap-3">
      <div>
        <span class="oh-tag mb-2"><i class="fas fa-shop"></i> All products</span>
        <h1 class="fw-bold mb-1">Browse the marketplace</h1>
        <div class="text-muted"><?= (int) $total ?> products available</div>
      </div>
      <form method="get" action="/products" class="d-flex gap-2" style="min-width: 280px;">
        <input type="hidden" name="category" value="<?= e($filters['category']) ?>">
        <input type="hidden" name="sort" value="<?= e($filters['sort']) ?>">
        <input type="search" name="q" class="form-control" placeholder="Search products..." value="<?= e($filters['q']) ?>">
        <button class="btn-oh-primary" type="submit"><i class="fas fa-magnifying-glass"></i></button>
      </form>
    </div>

    <div class="row g-4">
      <aside class="col-12 col-lg-3">
        <div class="oh-card p-3 p-lg-4">
          <h6 class="fw-bold mb-3"><i class="fas fa-filter me-1"></i>Filters</h6>
          <form method="get" action="/products">
            <input type="hidden" name="q" value="<?= e($filters['q']) ?>">

            <div class="mb-3">
              <label class="form-label fw-semibold small">Category</label>
              <select name="category" class="form-select">
                <option value="">All categories</option>
                <?php foreach ($categories as $c): ?>
                  <option value="<?= e($c['slug']) ?>" <?= $filters['category'] === $c['slug'] ? 'selected' : '' ?>>
                    <?= e($c['name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="row g-2 mb-3">
              <div class="col-6">
                <label class="form-label fw-semibold small">Min price</label>
                <input type="number" name="min_price" class="form-control" min="0" step="0.01" value="<?= e($filters['min_price'] ?? '') ?>">
              </div>
              <div class="col-6">
                <label class="form-label fw-semibold small">Max price</label>
                <input type="number" name="max_price" class="form-control" min="0" step="0.01" value="<?= e($filters['max_price'] ?? '') ?>">
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold small">Sort by</label>
              <select name="sort" class="form-select">
                <option value="popular"    <?= $filters['sort'] === 'popular' ? 'selected' : '' ?>>Most popular</option>
                <option value="newest"     <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Newest</option>
                <option value="price_low"  <?= $filters['sort'] === 'price_low' ? 'selected' : '' ?>>Price: low to high</option>
                <option value="price_high" <?= $filters['sort'] === 'price_high' ? 'selected' : '' ?>>Price: high to low</option>
              </select>
            </div>

            <button class="btn-oh-primary w-100" type="submit">Apply filters</button>
            <a href="/products" class="btn-oh-outline w-100 mt-2 d-block text-center">Reset</a>
          </form>
        </div>
      </aside>

      <div class="col-12 col-lg-9">
        <?php if (empty($products)): ?>
          <div class="oh-empty">
            <div class="display-emoji">🔍</div>
            <h4 class="mt-2">No products match your filters</h4>
            <p class="mb-3">Try clearing some filters or browsing all products.</p>
            <a href="/products" class="btn-oh-primary">View all products</a>
          </div>
        <?php else: ?>
          <div class="row g-3 g-md-4">
            <?php foreach ($products as $p): ?>
              <div class="col-12 col-sm-6 col-xl-4">
                <?= \App\Core\View::partial('product_card', ['product' => $p]) ?>
              </div>
            <?php endforeach; ?>
          </div>

          <?php if ($pages > 1): ?>
            <nav class="mt-4 d-flex justify-content-center">
              <ul class="pagination">
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                  <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="/products?<?= $qs(['page' => $i]) ?>"><?= $i ?></a>
                  </li>
                <?php endfor; ?>
              </ul>
            </nav>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
