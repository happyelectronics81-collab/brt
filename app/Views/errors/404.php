<?php /** @var string $message */ ?>
<section class="py-5">
  <div class="container text-center" style="max-width: 520px;">
    <div class="display-1 fw-bold oh-gradient-text">404</div>
    <h3 class="fw-bold">Page not found</h3>
    <p class="text-muted"><?= e($message ?? "The page you're looking for doesn't exist or was moved.") ?></p>
    <a href="/" class="btn-oh-primary mt-3">Back to home</a>
  </div>
</section>
