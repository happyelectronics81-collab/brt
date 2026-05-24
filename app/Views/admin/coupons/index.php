<?php /** @var array $coupons */ ?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
  <h1 class="fw-bold mb-0">Coupons</h1>
  <a href="/admin/coupons/new" class="btn-oh-primary"><i class="fas fa-plus me-1"></i>New coupon</a>
</div>

<div class="oh-card p-3 p-lg-4">
  <?php if (empty($coupons)): ?>
    <p class="text-muted">No coupons yet.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Used / Limit</th><th>Expires</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($coupons as $c): ?>
            <tr>
              <td><span class="oh-pill bg-info-soft"><i class="fas fa-tag me-1"></i><code><?= e($c['code']) ?></code></span></td>
              <td class="text-capitalize"><?= e($c['type']) ?></td>
              <td><strong><?= $c['type'] === 'percent' ? number_format((float) $c['value'], 0) . '%' : money($c['value']) ?></strong></td>
              <td class="small"><?= (int) $c['used_count'] ?> / <?= $c['usage_limit'] !== null ? (int) $c['usage_limit'] : '∞' ?></td>
              <td class="small text-muted"><?= $c['expires_at'] ? e(date('M j, Y', strtotime($c['expires_at']))) : '—' ?></td>
              <td class="text-end">
                <form action="/admin/coupons/<?= (int) $c['id'] ?>/delete" method="post" class="d-inline" onsubmit="return confirm('Delete coupon?');">
                  <?= csrf() ?>
                  <button class="btn btn-light btn-sm text-danger" type="submit"><i class="fas fa-trash"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
