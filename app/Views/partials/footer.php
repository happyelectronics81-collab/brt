<footer class="oh-footer">
  <div class="container">
    <div class="row g-4 align-items-start">
      <div class="col-12 col-lg-5">
        <div class="d-flex align-items-center gap-2 mb-2">
          <img src="/assets/img/logo.svg" alt="" width="32" height="32">
          <span class="navbar-brand mb-0"><?= e(setting('site_name', 'ohhyess')) ?></span>
        </div>
        <p class="text-muted mb-3"><?= e(setting('site_tagline', 'Premium digital products. Instant downloads.')) ?></p>
        <div class="d-flex gap-3 text-muted">
          <a href="#" class="text-reset"><i class="fab fa-twitter"></i></a>
          <a href="#" class="text-reset"><i class="fab fa-github"></i></a>
          <a href="#" class="text-reset"><i class="fab fa-instagram"></i></a>
          <a href="#" class="text-reset"><i class="fab fa-linkedin"></i></a>
        </div>
      </div>
      <div class="col-6 col-lg-2">
        <h6 class="fw-bold mb-3">Explore</h6>
        <ul class="list-unstyled">
          <li><a class="text-reset text-decoration-none" href="/products">All products</a></li>
          <li><a class="text-reset text-decoration-none" href="/products?category=templates">Templates</a></li>
          <li><a class="text-reset text-decoration-none" href="/products?category=ebooks">eBooks</a></li>
          <li><a class="text-reset text-decoration-none" href="/products?category=plugins">Plugins</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-2">
        <h6 class="fw-bold mb-3">Help</h6>
        <ul class="list-unstyled">
          <li><a class="text-reset text-decoration-none" href="/faq">FAQ</a></li>
          <li><a class="text-reset text-decoration-none" href="/contact">Contact us</a></li>
          <li><a class="text-reset text-decoration-none" href="/account/orders">Downloads</a></li>
        </ul>
      </div>
      <div class="col-12 col-lg-3">
        <h6 class="fw-bold mb-3">Newsletter</h6>
        <p class="text-muted small">Get notified about new releases and discounts.</p>
        <form action="/contact" method="post" class="d-flex gap-2">
          <?= csrf() ?>
          <input type="email" name="email" placeholder="you@example.com" class="form-control" required>
          <button class="btn-oh-primary" type="submit"><i class="fas fa-paper-plane"></i></button>
        </form>
      </div>
    </div>
    <hr class="my-4 opacity-25">
    <div class="text-center text-muted small"><?= e(setting('footer_text', '© ' . date('Y') . ' ohhyess')) ?></div>
  </div>
</footer>
