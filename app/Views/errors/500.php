<?php /** @var string $message */ ?>
<section class="py-5">
  <div class="container text-center" style="max-width: 520px;">
    <div class="display-1 fw-bold oh-gradient-text">500</div>
    <h3 class="fw-bold">Something went wrong</h3>
    <p class="text-muted"><?= e($message ?? "Don't worry — we've been notified.") ?></p>
    <a href="/" class="btn-oh-primary mt-3">Back to home</a>
  </div>
</section>
