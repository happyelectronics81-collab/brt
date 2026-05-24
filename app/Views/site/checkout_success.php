<?php
/** @var array $order */
/** @var array $items */
?>
<section class="py-5">
  <div class="container" style="max-width: 720px;">
    <div class="oh-card p-4 p-lg-5 text-center">
      <div class="oh-pill bg-success-soft d-inline-flex" style="width:64px;height:64px;align-items:center;justify-content:center;font-size:2rem;">
        <i class="fas fa-circle-check"></i>
      </div>
      <h2 class="fw-bold mt-3">Payment successful!</h2>
      <p class="text-muted">Your order <code><?= e($order['order_number']) ?></code> has been placed.</p>
      <div class="d-flex justify-content-center gap-2 flex-wrap mt-4">
        <a href="/account/orders/<?= (int) $order['id'] ?>" class="btn-oh-primary"><i class="fas fa-download me-2"></i>View downloads</a>
        <a href="/products" class="btn-oh-outline">Continue shopping</a>
      </div>
    </div>

    <div class="oh-card p-4 mt-4">
      <h5 class="fw-bold mb-3">What you purchased</h5>
      <?php foreach ($items as $it): ?>
        <div class="d-flex justify-content-between border-bottom py-2">
          <span><?= e($it['title']) ?> × <?= (int) $it['quantity'] ?></span>
          <span><?= money($it['price'] * $it['quantity'], $order['currency']) ?></span>
        </div>
      <?php endforeach; ?>
      <div class="d-flex justify-content-between fw-bold mt-3">
        <span>Total</span>
        <span class="oh-price"><?= money($order['total'], $order['currency']) ?></span>
      </div>
    </div>
  </div>
</section>
