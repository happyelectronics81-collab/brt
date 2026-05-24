<?php
/** @var array $order */
/** @var array $items */
?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
  <div>
    <a href="/admin/orders" class="text-muted text-decoration-none small"><i class="fas fa-arrow-left me-1"></i>All orders</a>
    <h1 class="fw-bold mb-0">Order <code><?= e($order['order_number']) ?></code></h1>
  </div>
  <?php if ($order['status'] === 'paid'): ?>
    <form action="/admin/orders/<?= (int) $order['id'] ?>/refund" method="post" onsubmit="return confirm('Mark this order as refunded?');">
      <?= csrf() ?>
      <button class="btn-oh-outline" type="submit"><i class="fas fa-undo me-1"></i>Refund</button>
    </form>
  <?php endif; ?>
</div>

<div class="row g-4">
  <div class="col-12 col-lg-8">
    <div class="oh-card p-3 p-lg-4">
      <h6 class="fw-bold mb-3">Items</h6>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th class="text-end">Total</th></tr></thead>
          <tbody>
            <?php foreach ($items as $it): ?>
              <tr>
                <td><?= e($it['title']) ?></td>
                <td><?= (int) $it['quantity'] ?></td>
                <td><?= money($it['price'], $order['currency']) ?></td>
                <td class="text-end"><?= money($it['price'] * $it['quantity'], $order['currency']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-12 col-lg-4">
    <div class="oh-card p-4">
      <h6 class="fw-bold mb-3">Summary</h6>
      <div class="d-flex justify-content-between small mb-2"><span class="text-muted">Subtotal</span><span><?= money($order['subtotal'], $order['currency']) ?></span></div>
      <?php if ((float) $order['discount'] > 0): ?>
        <div class="d-flex justify-content-between small mb-2 text-success"><span>Discount</span><span>-<?= money($order['discount'], $order['currency']) ?></span></div>
      <?php endif; ?>
      <?php if ((float) $order['tax'] > 0): ?>
        <div class="d-flex justify-content-between small mb-2"><span class="text-muted">Tax</span><span><?= money($order['tax'], $order['currency']) ?></span></div>
      <?php endif; ?>
      <hr class="opacity-25">
      <div class="d-flex justify-content-between fw-bold"><span>Total</span><span class="oh-price"><?= money($order['total'], $order['currency']) ?></span></div>
      <hr class="opacity-25">
      <div class="small">
        <div class="text-muted">Status: <span class="oh-pill <?= $order['status'] === 'paid' ? 'bg-success-soft' : 'bg-warning-soft' ?> text-capitalize"><?= e($order['status']) ?></span></div>
        <div class="text-muted mt-2">Gateway: <strong class="text-capitalize"><?= e($order['payment_gateway'] ?? '—') ?></strong></div>
        <div class="text-muted">Transaction: <code><?= e($order['transaction_id'] ?? '—') ?></code></div>
        <div class="text-muted mt-2">Customer ID: #<?= (int) $order['user_id'] ?></div>
        <div class="text-muted">Placed: <?= e(date('M j, Y H:i', strtotime($order['created_at']))) ?></div>
      </div>
    </div>
  </div>
</div>
