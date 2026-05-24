<?php /** @var array $orders */ ?>
<h1 class="fw-bold mb-4">Orders</h1>
<div class="oh-card p-3 p-lg-4">
  <?php if (empty($orders)): ?>
    <p class="text-muted">No orders yet.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Gateway</th><th>Transaction</th><th>Status</th><th>Date</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($orders as $o): ?>
            <?php $pill = ['paid' => 'bg-success-soft', 'pending' => 'bg-warning-soft', 'refunded' => 'bg-info-soft', 'failed' => 'bg-danger-soft'][$o['status']] ?? 'bg-info-soft'; ?>
            <tr>
              <td><code><?= e($o['order_number']) ?></code></td>
              <td class="small">
                <div class="fw-semibold"><?= e($o['user_name']) ?></div>
                <div class="text-muted" style="font-size:.78rem;"><?= e($o['user_email']) ?></div>
              </td>
              <td><strong><?= money($o['total'], $o['currency']) ?></strong></td>
              <td class="small text-capitalize"><?= e($o['payment_gateway'] ?? '—') ?></td>
              <td class="small text-muted" style="max-width: 150px; overflow:hidden; text-overflow: ellipsis; white-space: nowrap;"><code><?= e($o['transaction_id'] ?? '—') ?></code></td>
              <td><span class="oh-pill <?= $pill ?> text-capitalize"><?= e($o['status']) ?></span></td>
              <td class="small text-muted"><?= e(date('M j, H:i', strtotime($o['created_at']))) ?></td>
              <td class="text-end"><a href="/admin/orders/<?= (int) $o['id'] ?>" class="btn-oh-outline btn-sm">View</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
