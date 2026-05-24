<?php $p = $_SERVER['REQUEST_URI'] ?? '/account'; ?>
<div class="oh-card p-3">
  <div class="d-flex align-items-center gap-2 p-2 mb-2">
    <div style="width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#06b6d4);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;">
      <?= e(strtoupper(substr(user()['name'], 0, 1))) ?>
    </div>
    <div class="small">
      <div class="fw-bold"><?= e(user()['name']) ?></div>
      <div class="text-muted" style="font-size:.78rem;"><?= e(user()['email']) ?></div>
    </div>
  </div>
  <a class="oh-sidebar-link <?= $p === '/account' ? 'active' : '' ?>" href="/account"><i class="fas fa-user"></i> Profile</a>
  <a class="oh-sidebar-link <?= str_starts_with($p, '/account/orders') ? 'active' : '' ?>" href="/account/orders"><i class="fas fa-box"></i> My orders</a>
  <?php if (\App\Core\Auth::isAdmin()): ?>
    <a class="oh-sidebar-link" href="/admin"><i class="fas fa-user-shield"></i> Admin dashboard</a>
  <?php endif; ?>
  <form action="/logout" method="post" class="mt-2">
    <?= csrf() ?>
    <button class="oh-sidebar-link w-100 text-start border-0 bg-transparent" type="submit"><i class="fas fa-right-from-bracket"></i> Sign out</button>
  </form>
</div>
