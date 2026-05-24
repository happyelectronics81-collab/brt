<?php /** @var array $orders */ ?>
<section class="py-4 py-lg-5">
  <div class="container">
    <div class="row g-4">
      <aside class="col-12 col-lg-3">
        <?= \App\Core\View::partial('account_sidebar') ?>
      </aside>
      <div class="col-12 col-lg-9">
        <h1 class="fw-bold mb-4">My orders</h1>
        <?php if (empty($orders)): ?>
          <div class="oh-empty">
            <div class="display-emoji">📦</div>
            <h4 class="mt-2">No orders yet</h4>
            <p class="mb-3">When you purchase a product, it'll show up here.</p>
            <a href="/products" class="btn-oh-primary">Browse products</a>
          </div>
        <?php else: ?>
          <div class="oh-card p-2 p-md-3">
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead>
                  <tr>
                    <th>Order #</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($orders as $o): ?>
                    <?php
                      $status = $o['status'];
                      $pillCls = match ($status) {
                        'paid' => 'bg-success-soft',
                        'pending' => 'bg-warning-soft',
                        'refunded' => 'bg-info-soft',
                        default => 'bg-danger-soft',
                      };
                    ?>
                    <tr>
                      <td><code><?= e($o['order_number']) ?></code></td>
                      <td><?= e(date('M j, Y', strtotime($o['created_at']))) ?></td>
                      <td><strong><?= money($o['total'], $o['currency']) ?></strong></td>
                      <td><span class="oh-pill <?= $pillCls ?> text-capitalize"><?= e($status) ?></span></td>
                      <td class="text-end">
                        <a href="/account/orders/<?= (int) $o['id'] ?>" class="btn-oh-outline btn-sm"><i class="fas fa-eye me-1"></i>View</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
