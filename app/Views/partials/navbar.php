<?php $p = $_SERVER['REQUEST_URI'] ?? '/'; ?>
<nav class="oh-navbar navbar navbar-expand-lg sticky-top">
  <div class="container px-3 px-lg-4">
    <a class="navbar-brand d-flex align-items-center gap-2" href="/">
      <img src="/assets/img/logo.svg" alt="ohhyess" width="32" height="32">
      <span><?= e(setting('site_name', 'ohhyess')) ?></span>
    </a>

    <div class="d-flex align-items-center gap-2 ms-auto oh-desktop-nav">
      <ul class="navbar-nav d-flex flex-row gap-3 me-3 mb-0">
        <li class="nav-item"><a class="nav-link" href="/products">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="/faq">FAQ</a></li>
        <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
      </ul>
      <button type="button" class="oh-theme-toggle" data-theme-toggle title="Toggle theme">
        <i class="fas fa-moon" data-theme-icon></i><span data-theme-label>Dark</span>
      </button>
      <a class="btn-oh-outline btn-sm position-relative ms-2 d-inline-flex align-items-center gap-1" href="/cart">
        <i class="fas fa-cart-shopping"></i> Cart
        <?php $cc = cart_count(); if ($cc): ?>
          <span class="badge rounded-pill text-bg-danger position-absolute top-0 start-100 translate-middle"><?= (int) $cc ?></span>
        <?php endif; ?>
      </a>
      <?php if (user()): ?>
        <div class="dropdown ms-2">
          <button class="oh-theme-toggle dropdown-toggle" data-mdb-toggle="dropdown">
            <i class="fas fa-user-circle"></i>
            <span class="ms-1"><?= e(explode(' ', user()['name'])[0]) ?></span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="/account"><i class="fas fa-user me-2"></i>Profile</a></li>
            <li><a class="dropdown-item" href="/account/orders"><i class="fas fa-box me-2"></i>My orders</a></li>
            <?php if (\App\Core\Auth::isAdmin()): ?>
              <li><a class="dropdown-item" href="/admin"><i class="fas fa-user-shield me-2"></i>Admin</a></li>
            <?php endif; ?>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form action="/logout" method="post" class="px-3">
                <?= csrf() ?>
                <button class="dropdown-item p-0 d-inline" type="submit"><i class="fas fa-right-from-bracket me-2"></i>Sign out</button>
              </form>
            </li>
          </ul>
        </div>
      <?php else: ?>
        <a class="btn-oh-outline btn-sm" href="/login">Sign in</a>
        <a class="btn-oh-primary btn-sm" href="/signup">Sign up</a>
      <?php endif; ?>
    </div>

    <div class="oh-appbar d-flex align-items-center gap-2 ms-auto">
      <button type="button" class="oh-theme-toggle" data-theme-toggle aria-label="Toggle theme">
        <i class="fas fa-moon" data-theme-icon></i><span data-theme-label class="d-none">Dark</span>
      </button>
      <a class="oh-theme-toggle position-relative" href="/cart" aria-label="Cart">
        <i class="fas fa-cart-shopping"></i>
        <?php $cc = cart_count(); if ($cc): ?>
          <span class="badge rounded-pill text-bg-danger position-absolute top-0 start-100 translate-middle" style="font-size:.6rem;"><?= (int) $cc ?></span>
        <?php endif; ?>
      </a>
      <?php if (!user()): ?>
        <a class="btn-oh-primary btn-sm" href="/login">Sign in</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
