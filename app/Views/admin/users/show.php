<?php
/** @var array $user */
/** @var array $purchases */
?>
<div class="d-flex align-items-center gap-3 mb-4">
  <a href="/admin/users" class="text-muted text-decoration-none small"><i class="fas fa-arrow-left me-1"></i>All users</a>
</div>

<div class="row g-4">
  <div class="col-12 col-lg-4">
    <div class="oh-card p-4 text-center">
      <div class="mx-auto" style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#06b6d4);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:1.6rem;">
        <?= e(strtoupper(substr($user['name'], 0, 1))) ?>
      </div>
      <h4 class="fw-bold mt-3 mb-0"><?= e($user['name']) ?></h4>
      <div class="text-muted small"><?= e($user['email']) ?></div>
      <div class="d-flex justify-content-center gap-2 mt-3">
        <span class="oh-pill <?= $user['role'] === 'admin' ? 'bg-warning-soft' : ($user['role'] === 'editor' ? 'bg-info-soft' : 'bg-success-soft') ?> text-capitalize"><?= e($user['role']) ?></span>
        <?php if ((int) $user['is_blocked'] === 1): ?>
          <span class="oh-pill bg-danger-soft">Blocked</span>
        <?php else: ?>
          <span class="oh-pill bg-success-soft">Active</span>
        <?php endif; ?>
      </div>
      <div class="small text-muted mt-3">Joined <?= e(date('M j, Y', strtotime($user['created_at']))) ?></div>
    </div>
  </div>

  <div class="col-12 col-lg-8">
    <div class="oh-card p-3 p-lg-4">
      <h6 class="fw-bold mb-3">Purchase history</h6>
      <?php if (empty($purchases)): ?>
        <p class="text-muted small mb-0">No paid orders yet.</p>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Order #</th><th>Total</th><th>Date</th><th></th></tr></thead>
            <tbody>
              <?php foreach ($purchases as $o): ?>
                <tr>
                  <td><code><?= e($o['order_number']) ?></code></td>
                  <td><strong><?= money($o['total'], $o['currency']) ?></strong></td>
                  <td class="small text-muted"><?= e(date('M j, Y H:i', strtotime($o['created_at']))) ?></td>
                  <td class="text-end"><a href="/admin/orders/<?= (int) $o['id'] ?>" class="btn-oh-outline btn-sm">View</a></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
