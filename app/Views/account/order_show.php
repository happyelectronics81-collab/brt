<?php
/** @var array $order */
/** @var array $items */
/** @var array $tokens */
?>
<section class="py-4 py-lg-5">
  <div class="container">
    <div class="row g-4">
      <aside class="col-12 col-lg-3">
        <?= \App\Core\View::partial('account_sidebar') ?>
      </aside>
      <div class="col-12 col-lg-9">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
          <div>
            <a href="/account/orders" class="text-muted text-decoration-none small"><i class="fas fa-arrow-left me-1"></i>All orders</a>
            <h1 class="fw-bold mb-0">Order <code><?= e($order['order_number']) ?></code></h1>
          </div>
          <a href="/account/orders/<?= (int) $order['id'] ?>/invoice" class="btn-oh-outline btn-sm" target="_blank">
            <i class="fas fa-file-invoice me-1"></i>Invoice
          </a>
        </div>

        <div class="oh-card p-3 p-lg-4 mb-4">
          <div class="row g-3 small">
            <div class="col-6 col-lg-3">
              <div class="text-muted">Status</div>
              <span class="oh-pill bg-success-soft text-capitalize"><?= e($order['status']) ?></span>
            </div>
            <div class="col-6 col-lg-3">
              <div class="text-muted">Placed</div>
              <strong><?= e(date('M j, Y, H:i', strtotime($order['created_at']))) ?></strong>
            </div>
            <div class="col-6 col-lg-3">
              <div class="text-muted">Payment</div>
              <strong class="text-capitalize"><?= e($order['payment_gateway'] ?? '—') ?></strong>
            </div>
            <div class="col-6 col-lg-3">
              <div class="text-muted">Transaction</div>
              <code><?= e($order['transaction_id'] ?? '—') ?></code>
            </div>
          </div>
        </div>

        <div class="oh-card p-3 p-lg-4">
          <h5 class="fw-bold mb-3"><i class="fas fa-download me-2"></i>Your downloads</h5>
          <?php foreach ($items as $it): ?>
            <?php $tok = $tokens[(int) $it['product_id']] ?? null; ?>
            <div class="d-flex justify-content-between align-items-center border-bottom py-3 flex-wrap gap-2">
              <div>
                <div class="fw-bold"><?= e($it['title']) ?></div>
                <div class="small text-muted"><?= money($it['price'] * $it['quantity'], $order['currency']) ?> · qty <?= (int) $it['quantity'] ?></div>
              </div>
              <?php if ($tok): ?>
                <a href="/download/<?= e($tok) ?>" class="btn-oh-primary btn-sm">
                  <i class="fas fa-download me-1"></i>Download
                </a>
              <?php else: ?>
                <span class="text-muted small">Pending payment</span>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>

          <div class="d-flex justify-content-end mt-4">
            <div class="text-end">
              <div class="small text-muted">Subtotal: <?= money($order['subtotal'], $order['currency']) ?></div>
              <?php if ((float) $order['discount'] > 0): ?>
                <div class="small text-success">Discount: -<?= money($order['discount'], $order['currency']) ?></div>
              <?php endif; ?>
              <?php if ((float) $order['tax'] > 0): ?>
                <div class="small text-muted">Tax: <?= money($order['tax'], $order['currency']) ?></div>
              <?php endif; ?>
              <div class="fw-bold mt-1">Total: <span class="oh-price"><?= money($order['total'], $order['currency']) ?></span></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
