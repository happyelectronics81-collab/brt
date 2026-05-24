<?php /** @var array $ticket */ ?>
<div class="d-flex align-items-center gap-3 mb-4">
  <a href="/admin/tickets" class="text-muted text-decoration-none small"><i class="fas fa-arrow-left me-1"></i>All tickets</a>
</div>

<div class="row g-4">
  <div class="col-12 col-lg-8">
    <div class="oh-card p-4">
      <div class="d-flex align-items-start justify-content-between mb-3">
        <div>
          <h4 class="fw-bold mb-1"><?= e($ticket['subject']) ?></h4>
          <div class="small text-muted">From <strong><?= e($ticket['name']) ?></strong> (<?= e($ticket['email']) ?>) · <?= e(date('M j, Y H:i', strtotime($ticket['created_at']))) ?></div>
        </div>
        <span class="oh-pill <?= $ticket['status'] === 'open' ? 'bg-warning-soft' : 'bg-success-soft' ?> text-capitalize"><?= e($ticket['status']) ?></span>
      </div>
      <hr class="opacity-25">
      <div class="text-muted" style="white-space:pre-line;"><?= e($ticket['message']) ?></div>

      <?php if (!empty($ticket['response'])): ?>
        <hr class="opacity-25">
        <h6 class="fw-bold mb-2">Your reply</h6>
        <div class="text-muted" style="white-space:pre-line;"><?= e($ticket['response']) ?></div>
      <?php endif; ?>
    </div>
  </div>
  <div class="col-12 col-lg-4">
    <form action="/admin/tickets/<?= (int) $ticket['id'] ?>/reply" method="post" class="oh-card p-4">
      <?= csrf() ?>
      <h6 class="fw-bold mb-3"><i class="fas fa-paper-plane me-2"></i><?= !empty($ticket['response']) ? 'Send another reply' : 'Reply' ?></h6>
      <textarea name="response" class="form-control" rows="6" required placeholder="Write a helpful reply..."></textarea>
      <button class="btn-oh-primary w-100 mt-3" type="submit">Send reply</button>
    </form>
  </div>
</div>
