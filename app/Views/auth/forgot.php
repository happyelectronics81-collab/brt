<h4 class="fw-bold text-center mb-1">Forgot your password?</h4>
<p class="text-muted text-center small mb-4">We'll email you a reset link.</p>

<form action="/forgot" method="post">
  <?= csrf() ?>
  <div class="mb-3">
    <label class="form-label small fw-semibold">Email address</label>
    <input type="email" name="email" class="form-control" required autofocus>
  </div>
  <button class="btn-oh-primary w-100 py-2" type="submit">Send reset link</button>
</form>
<div class="text-center text-muted small mt-4">
  Remembered it? <a href="/login" class="fw-semibold">Sign in</a>
</div>
