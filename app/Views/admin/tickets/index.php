<?php /** @var array $tickets */ ?>
<h1 class="fw-bold mb-4">Support tickets</h1>
<div class="oh-card p-3 p-lg-4">
  <?php if (empty($tickets)): ?>
    <p class="text-muted">No tickets yet.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Subject</th><th>From</th><th>Status</th><th>Received</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($tickets as $t): ?>
            <?php $pill = ['open' => 'bg-warning-soft', 'answered' => 'bg-success-soft', 'closed' => 'bg-info-soft'][$t['status']] ?? 'bg-info-soft'; ?>
            <tr>
              <td><a class="text-reset text-decoration-none fw-semibold" href="/admin/tickets/<?= (int) $t['id'] ?>"><?= e($t['subject']) ?></a></td>
              <td class="small">
                <div class="fw-semibold"><?= e($t['name']) ?></div>
                <div class="text-muted" style="font-size:.78rem;"><?= e($t['email']) ?></div>
              </td>
              <td><span class="oh-pill <?= $pill ?> text-capitalize"><?= e($t['status']) ?></span></td>
              <td class="small text-muted"><?= e(date('M j, H:i', strtotime($t['created_at']))) ?></td>
              <td class="text-end"><a href="/admin/tickets/<?= (int) $t['id'] ?>" class="btn-oh-outline btn-sm">Open</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
