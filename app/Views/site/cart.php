<?php
/** @var array $items */
/** @var array $totals */
?>
<section class="py-4 py-lg-5">
  <div class="container">
    <h1 class="fw-bold mb-4">Your cart</h1>

    <?php if (empty($items)): ?>
      <div class="oh-empty">
        <div class="display-emoji">🛒</div>
        <h4 class="mt-2">Your cart is empty</h4>
        <p class="mb-3">Browse the marketplace and find something amazing.</p>
        <a href="/products" class="btn-oh-primary">Browse products</a>
      </div>
    <?php else: ?>
      <div class="row g-4">
        <div class="col-12 col-lg-8">
          <form action="/cart/update" method="post" class="oh-card p-3 p-lg-4">
            <?= csrf() ?>
            <?php foreach ($items as $row): $p = $row['product']; ?>
              <?php
                $cover = $p['cover_image'] ?? '';
                $coverPath = $cover ? (str_starts_with($cover, 'uploads/') ? '/' . ltrim($cover, '/') : '/assets/img/products/' . $cover) : null;
              ?>
              <div class="d-flex align-items-center gap-3 py-3 border-bottom">
                <div style="width:84px;height:60px;border-radius:12px;overflow:hidden;background:linear-gradient(135deg,rgba(99,102,241,.1),rgba(6,182,212,.1));display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                  <?php if ($coverPath): ?>
                    <img src="<?= e($coverPath) ?>" alt="" style="<?= str_ends_with($coverPath, '.svg') ? 'width:80%' : 'width:100%;height:100%;object-fit:cover;' ?>">
                  <?php else: ?>
                    <i class="fas fa-box text-white"></i>
                  <?php endif; ?>
                </div>
                <div class="flex-grow-1">
                  <a href="/products/<?= e($p['slug']) ?>" class="text-reset text-decoration-none">
                    <div class="fw-bold"><?= e($p['title']) ?></div>
                  </a>
                  <div class="small text-muted"><?= money($p['price']) ?> each</div>
                </div>
                <div data-qty-wrap class="d-flex align-items-center gap-1">
                  <button type="button" data-qty-dec class="btn btn-light btn-sm rounded-circle" style="width:30px;height:30px;">−</button>
                  <input type="number" name="items[<?= (int) $p['id'] ?>]" value="<?= (int) $row['quantity'] ?>" min="1" class="form-control form-control-sm text-center" style="width:60px;">
                  <button type="button" data-qty-inc class="btn btn-light btn-sm rounded-circle" style="width:30px;height:30px;">+</button>
                </div>
                <div class="fw-bold ms-3" style="min-width:80px;text-align:right;">
                  <?= money($row['line_total']) ?>
                </div>
              </div>
            <?php endforeach; ?>
            <div class="d-flex gap-2 mt-3 flex-wrap">
              <button class="btn-oh-outline" type="submit"><i class="fas fa-arrows-rotate me-1"></i>Update cart</button>
              <a href="/products" class="btn-oh-outline"><i class="fas fa-arrow-left me-1"></i>Continue shopping</a>
            </div>
          </form>
        </div>

        <div class="col-12 col-lg-4">
          <div class="oh-summary">
            <h5 class="fw-bold mb-3">Order summary</h5>
            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted">Subtotal</span>
              <span><?= money($totals['subtotal']) ?></span>
            </div>
            <?php if (!empty($totals['discount'])): ?>
              <div class="d-flex justify-content-between mb-2 text-success">
                <span>Discount (<?= e($totals['coupon']['code'] ?? '') ?>)</span>
                <span>-<?= money($totals['discount']) ?></span>
              </div>
            <?php endif; ?>
            <?php if (!empty($totals['tax'])): ?>
              <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Tax</span>
                <span><?= money($totals['tax']) ?></span>
              </div>
            <?php endif; ?>
            <hr class="opacity-25">
            <div class="d-flex justify-content-between fw-bold">
              <span>Total</span>
              <span class="oh-price"><?= money($totals['total']) ?></span>
            </div>

            <hr class="opacity-25">

            <?php if (!empty($totals['coupon'])): ?>
              <form action="/cart/coupon/clear" method="post" class="d-flex justify-content-between align-items-center">
                <?= csrf() ?>
                <span class="oh-pill bg-success-soft"><i class="fas fa-tag me-1"></i><?= e($totals['coupon']['code']) ?></span>
                <button class="btn btn-sm btn-link text-danger p-0" type="submit"><i class="fas fa-xmark"></i> Remove</button>
              </form>
            <?php else: ?>
              <form action="/cart/coupon" method="post" class="d-flex gap-2">
                <?= csrf() ?>
                <input type="text" name="code" class="form-control" placeholder="Coupon code">
                <button class="btn-oh-outline" type="submit">Apply</button>
              </form>
              <div class="text-muted small mt-2"><i class="fas fa-info-circle me-1"></i>Try <code>WELCOME10</code> or <code>LAUNCH25</code></div>
            <?php endif; ?>

            <a href="/checkout" class="btn-oh-primary w-100 mt-4 d-block text-center"><i class="fas fa-lock me-2"></i>Proceed to checkout</a>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
