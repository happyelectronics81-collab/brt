<h4 class="fw-bold text-center mb-1">Welcome back</h4>
<p class="text-muted text-center small mb-4">Sign in to your ohhyess account</p>

<form action="/login" method="post">
  <?= csrf() ?>
  <div class="mb-3">
    <label class="form-label small fw-semibold">Email address</label>
    <input type="email" name="email" class="form-control" required autofocus value="<?= e(old('email')) ?>">
  </div>
  <div class="mb-2">
    <label class="form-label small fw-semibold">Password</label>
    <input type="password" name="password" class="form-control" required minlength="6">
  </div>
  <div class="d-flex justify-content-end mb-3">
    <a href="/forgot" class="small">Forgot password?</a>
  </div>
  <button type="submit" class="btn-oh-primary w-100 py-2">Sign in</button>
</form>

<div class="text-center text-muted small mt-4">
  New to ohhyess? <a href="/signup" class="fw-semibold">Create an account</a>
</div>

<div class="text-center small mt-3 oh-card p-2" style="background: rgba(99,102,241,.06);">
  <strong>Demo:</strong> admin@ohhyess.test / admin123 &middot; demo@ohhyess.test / demo1234
</div>
