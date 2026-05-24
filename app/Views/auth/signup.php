<h4 class="fw-bold text-center mb-1">Create your account</h4>
<p class="text-muted text-center small mb-4">Start collecting digital goodies today</p>

<form action="/signup" method="post">
  <?= csrf() ?>
  <div class="mb-3">
    <label class="form-label small fw-semibold">Full name</label>
    <input type="text" name="name" class="form-control" required autofocus value="<?= e(old('name')) ?>">
  </div>
  <div class="mb-3">
    <label class="form-label small fw-semibold">Email address</label>
    <input type="email" name="email" class="form-control" required value="<?= e(old('email')) ?>">
  </div>
  <div class="row g-2 mb-3">
    <div class="col-6">
      <label class="form-label small fw-semibold">Password</label>
      <input type="password" name="password" class="form-control" required minlength="6">
    </div>
    <div class="col-6">
      <label class="form-label small fw-semibold">Confirm</label>
      <input type="password" name="password_confirm" class="form-control" required minlength="6">
    </div>
  </div>
  <button type="submit" class="btn-oh-primary w-100 py-2">Create account</button>
</form>

<div class="text-center text-muted small mt-4">
  Already have an account? <a href="/login" class="fw-semibold">Sign in</a>
</div>
