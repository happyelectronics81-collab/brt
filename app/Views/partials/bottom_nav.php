<?php $p = $_SERVER['REQUEST_URI'] ?? '/'; ?>
<nav class="oh-bottom-nav d-lg-none">
  <a href="/" class="<?= $p === '/' ? 'active' : '' ?>">
    <i class="fas fa-house"></i><span>Home</span>
  </a>
  <a href="/products" class="<?= str_starts_with($p, '/products') ? 'active' : '' ?>">
    <i class="fas fa-shop"></i><span>Products</span>
  </a>
  <a href="/cart" class="<?= str_starts_with($p, '/cart') || str_starts_with($p, '/checkout') ? 'active' : '' ?>">
    <i class="fas fa-cart-shopping"></i><span>Cart</span>
    <?php $cc = cart_count(); if ($cc): ?><span class="oh-badge"><?= (int) $cc ?></span><?php endif; ?>
  </a>
  <a href="<?= user() ? '/account' : '/login' ?>" class="<?= str_starts_with($p, '/account') || str_starts_with($p, '/login') ? 'active' : '' ?>">
    <i class="fas fa-user"></i><span>Profile</span>
  </a>
</nav>
