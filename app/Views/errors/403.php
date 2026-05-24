<?php /** @var string $message */ ?>
<section class="py-5">
  <div class="container text-center" style="max-width: 520px;">
    <div class="display-1 fw-bold oh-gradient-text">403</div>
    <h3 class="fw-bold">Access denied</h3>
    <p class="text-muted"><?= e($message ?? "You don't have permission to view this page.") ?></p>
    <a href="/" class="btn-oh-primary mt-3">Back to home</a>
  </div>
</section>
