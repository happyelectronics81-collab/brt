<?php /** @var string $token */ ?>
<h4 class="fw-bold text-center mb-1">Reset your password</h4>
<p class="text-muted text-center small mb-4">Choose a new password</p>

<form action="/reset" method="post">
  <?= csrf() ?>
  <input type="hidden" name="token" value="<?= e($token) ?>">
  <div class="mb-3">
    <label class="form-label small fw-semibold">New password</label>
    <input type="password" name="password" class="form-control" required minlength="6" autofocus>
  </div>
  <div class="mb-3">
    <label class="form-label small fw-semibold">Confirm new password</label>
    <input type="password" name="password_confirm" class="form-control" required minlength="6">
  </div>
  <button class="btn-oh-primary w-100 py-2" type="submit">Update password</button>
</form>
