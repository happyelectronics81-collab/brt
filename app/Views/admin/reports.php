<?php
/** @var array $daily */
/** @var array $monthly */
/** @var array $top */
/** @var float $revenue */
/** @var float $tax */
?>
<h1 class="fw-bold mb-4">Reports</h1>

<div class="row g-3 mb-4">
  <div class="col-6 col-md-3"><div class="oh-metric"><div class="label">Total revenue</div><div class="value"><?= money($revenue) ?></div></div></div>
  <div class="col-6 col-md-3"><div class="oh-metric"><div class="label">Tax collected</div><div class="value"><?= money($tax) ?></div></div></div>
  <div class="col-6 col-md-3"><div class="oh-metric"><div class="label">Last 30 days</div><div class="value"><?= money(array_sum(array_map(fn($r) => (float) $r['revenue'], $daily))) ?></div></div></div>
  <div class="col-6 col-md-3"><div class="oh-metric"><div class="label">This month</div><div class="value"><?= money((float) ($monthly[0]['revenue'] ?? 0)) ?></div></div></div>
</div>

<div class="row g-4">
  <div class="col-12 col-lg-8">
    <div class="oh-card p-4">
      <h6 class="fw-bold mb-3">Revenue — last 30 days</h6>
      <canvas id="reportDaily" height="120"></canvas>
    </div>
    <div class="oh-card p-4 mt-4">
      <h6 class="fw-bold mb-3">Monthly revenue</h6>
      <canvas id="reportMonthly" height="120"></canvas>
    </div>
  </div>
  <div class="col-12 col-lg-4">
    <div class="oh-card p-4">
      <h6 class="fw-bold mb-3">Top-selling products</h6>
      <?php foreach ($top as $i => $t): ?>
        <div class="d-flex align-items-center gap-2 py-2 border-bottom">
          <div class="oh-pill bg-info-soft" style="width:28px;height:28px;display:flex;align-items:center;justify-content:center;">#<?= $i + 1 ?></div>
          <div class="flex-grow-1 small text-truncate" style="max-width: 180px;"><?= e($t['title']) ?></div>
          <div class="fw-bold small"><?= money($t['revenue']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
  (function () {
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    const grid = isDark ? '#1f2941' : '#eef0f5';
    const txt  = isDark ? '#94a3b8' : '#64748b';

    new Chart(document.getElementById('reportDaily'), {
      type: 'bar',
      data: {
        labels: <?= json_encode(array_map(fn($r) => $r['d'], $daily)) ?>,
        datasets: [{ label: 'Revenue', data: <?= json_encode(array_map(fn($r) => (float) $r['revenue'], $daily)) ?>, backgroundColor: '#6366f1', borderRadius: 6 }]
      },
      options: { plugins: { legend: { display: false }}, scales: { x: { grid: { color: grid }, ticks: { color: txt }}, y: { grid: { color: grid }, ticks: { color: txt, callback: v => '$' + v }}}}
    });

    const months = <?= json_encode(array_reverse($monthly)) ?>;
    new Chart(document.getElementById('reportMonthly'), {
      type: 'line',
      data: {
        labels: months.map(m => m.m),
        datasets: [{ label: 'Revenue', data: months.map(m => parseFloat(m.revenue)), borderColor: '#06b6d4', tension: .35, fill: true, backgroundColor: 'rgba(6,182,212,.12)', borderWidth: 2.5 }]
      },
      options: { plugins: { legend: { display: false }}, scales: { x: { grid: { color: grid }, ticks: { color: txt }}, y: { grid: { color: grid }, ticks: { color: txt, callback: v => '$' + v }}}}
    });
  })();
</script>
