<?php
/** @var float $totalRevenue */
/** @var float $totalTax */
/** @var int $totalOrders */
/** @var int $totalUsers */
/** @var int $totalProducts */
/** @var array $daily */
/** @var array $top */
/** @var array $recentOrders */
?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
  <div>
    <h1 class="fw-bold mb-1">Dashboard</h1>
    <p class="text-muted mb-0">Welcome back, <?= e(user()['name']) ?>.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="/admin/products/new" class="btn-oh-primary btn-sm"><i class="fas fa-plus me-1"></i>New product</a>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="oh-metric"><div class="label">Revenue</div><div class="value"><?= money($totalRevenue) ?></div><div class="delta"><i class="fas fa-arrow-trend-up me-1"></i>All-time</div></div></div>
  <div class="col-6 col-lg-3"><div class="oh-metric"><div class="label">Orders</div><div class="value"><?= (int) $totalOrders ?></div><div class="delta"><i class="fas fa-receipt me-1"></i>Paid</div></div></div>
  <div class="col-6 col-lg-3"><div class="oh-metric"><div class="label">Users</div><div class="value"><?= (int) $totalUsers ?></div><div class="delta"><i class="fas fa-users me-1"></i>Registered</div></div></div>
  <div class="col-6 col-lg-3"><div class="oh-metric"><div class="label">Products</div><div class="value"><?= (int) $totalProducts ?></div><div class="delta"><i class="fas fa-box me-1"></i>In catalog</div></div></div>
</div>

<div class="row g-4">
  <div class="col-12 col-lg-8">
    <div class="oh-card p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Sales (last 14 days)</h5>
        <a href="/admin/reports" class="small">Full report <i class="fas fa-arrow-right ms-1"></i></a>
      </div>
      <canvas id="salesChart" height="120"></canvas>
    </div>
  </div>
  <div class="col-12 col-lg-4">
    <div class="oh-card p-4">
      <h5 class="fw-bold mb-3">Top products</h5>
      <?php if (empty($top)): ?>
        <p class="text-muted small">No sales yet.</p>
      <?php else: ?>
        <?php foreach ($top as $t): ?>
          <div class="d-flex align-items-center gap-2 py-2 border-bottom">
            <div style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,rgba(99,102,241,.15),rgba(6,182,212,.15));display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="fas fa-box text-primary"></i>
            </div>
            <div class="flex-grow-1 small">
              <div class="fw-bold text-truncate" style="max-width: 180px;"><?= e($t['title']) ?></div>
              <div class="text-muted" style="font-size:.75rem;"><?= (int) $t['units'] ?> sold · <?= money($t['revenue']) ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-12">
    <div class="oh-card p-3 p-lg-4">
      <h5 class="fw-bold mb-3">Recent orders</h5>
      <?php if (empty($recentOrders)): ?>
        <p class="text-muted small">No orders yet.</p>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Gateway</th><th>Status</th><th>Date</th><th></th></tr></thead>
            <tbody>
              <?php foreach ($recentOrders as $o): ?>
                <?php $pill = ['paid' => 'bg-success-soft', 'pending' => 'bg-warning-soft', 'refunded' => 'bg-info-soft', 'failed' => 'bg-danger-soft'][$o['status']] ?? 'bg-info-soft'; ?>
                <tr>
                  <td><code><?= e($o['order_number']) ?></code></td>
                  <td class="small"><?= e($o['user_email']) ?></td>
                  <td><strong><?= money($o['total'], $o['currency']) ?></strong></td>
                  <td class="small text-capitalize"><?= e($o['payment_gateway'] ?? '—') ?></td>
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
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
  (function () {
    const ctx = document.getElementById('salesChart');
    if (!ctx) return;
    const labels = <?= json_encode(array_map(fn($r) => $r['d'], $daily)) ?>;
    const data   = <?= json_encode(array_map(fn($r) => (float) $r['revenue'], $daily)) ?>;
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    const grid = isDark ? '#1f2941' : '#eef0f5';
    const txt  = isDark ? '#94a3b8' : '#64748b';
    new Chart(ctx, {
      type: 'line',
      data: { labels, datasets: [{
        label: 'Revenue', data, fill: true,
        backgroundColor: 'rgba(99,102,241,0.12)',
        borderColor: '#6366f1', tension: 0.35, pointRadius: 3, pointBackgroundColor: '#6366f1', borderWidth: 2.5
      }]},
      options: {
        plugins: { legend: { display: false }},
        scales: {
          x: { grid: { color: grid }, ticks: { color: txt } },
          y: { grid: { color: grid }, ticks: { color: txt, callback: v => '$' + v }}
        }
      }
    });
  })();
</script>
