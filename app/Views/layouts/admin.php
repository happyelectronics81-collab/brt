<?php /** @var string $_content */ ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? (setting('site_name','ohhyess') . ' Admin')) ?></title>
  <link rel="icon" type="image/svg+xml" href="/favicon.svg">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/mdb-ui-kit@7.3.0/css/mdb.min.css">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.5.1/css/all.css">
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
  <style>
    body { padding-bottom: 0; }
    @media (max-width: 991.98px) {
      .oh-sidebar { min-height: auto; padding: .5rem; }
      .oh-sidebar .oh-sidebar-link { padding: .5rem .65rem; }
    }
  </style>
</head>
<body>
  <nav class="oh-navbar navbar navbar-expand-lg sticky-top">
    <div class="container-fluid px-3 px-lg-4">
      <a class="navbar-brand d-flex align-items-center gap-2" href="/admin">
        <img src="/assets/img/logo.svg" alt="ohhyess" width="32" height="32">
        <span>ohhyess <span class="text-muted fw-normal small">admin</span></span>
      </a>
      <div class="d-flex align-items-center gap-2 ms-auto">
        <button type="button" class="oh-theme-toggle" data-theme-toggle>
          <i class="fas fa-moon" data-theme-icon></i><span data-theme-label>Dark</span>
        </button>
        <a href="/" class="btn btn-oh-outline btn-sm d-none d-md-inline-flex">
          <i class="fas fa-arrow-up-right-from-square me-1"></i> View site
        </a>
        <div class="dropdown">
          <button class="oh-theme-toggle dropdown-toggle" data-mdb-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-user-shield"></i>
            <span class="d-none d-md-inline ms-1"><?= e(user()['name'] ?? 'Admin') ?></span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="/account"><i class="fas fa-user me-2"></i>Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form action="/logout" method="post" class="px-3">
                <?= csrf() ?>
                <button class="dropdown-item p-0" type="submit"><i class="fas fa-right-from-bracket me-2"></i>Sign out</button>
              </form>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </nav>

  <div class="container-fluid">
    <div class="row g-0">
      <aside class="oh-sidebar col-12 col-lg-2">
        <?php $p = $_SERVER['REQUEST_URI'] ?? '/admin'; ?>
        <a class="oh-sidebar-link <?= str_starts_with($p, '/admin') && !str_contains($p, '/admin/') ? 'active' : '' ?>" href="/admin"><i class="fas fa-gauge-high"></i> Dashboard</a>
        <a class="oh-sidebar-link <?= str_starts_with($p, '/admin/products') ? 'active' : '' ?>" href="/admin/products"><i class="fas fa-box-open"></i> Products</a>
        <a class="oh-sidebar-link <?= str_starts_with($p, '/admin/orders') ? 'active' : '' ?>" href="/admin/orders"><i class="fas fa-receipt"></i> Orders</a>
        <a class="oh-sidebar-link <?= str_starts_with($p, '/admin/users') ? 'active' : '' ?>" href="/admin/users"><i class="fas fa-users"></i> Users</a>
        <a class="oh-sidebar-link <?= str_starts_with($p, '/admin/coupons') ? 'active' : '' ?>" href="/admin/coupons"><i class="fas fa-tags"></i> Coupons</a>
        <a class="oh-sidebar-link <?= str_starts_with($p, '/admin/tickets') ? 'active' : '' ?>" href="/admin/tickets"><i class="fas fa-life-ring"></i> Support</a>
        <a class="oh-sidebar-link <?= str_starts_with($p, '/admin/faqs') ? 'active' : '' ?>" href="/admin/faqs"><i class="fas fa-circle-question"></i> FAQs</a>
        <a class="oh-sidebar-link <?= str_starts_with($p, '/admin/reports') ? 'active' : '' ?>" href="/admin/reports"><i class="fas fa-chart-line"></i> Reports</a>
        <a class="oh-sidebar-link <?= str_starts_with($p, '/admin/settings') ? 'active' : '' ?>" href="/admin/settings"><i class="fas fa-sliders"></i> Settings</a>
      </aside>

      <div class="col-12 col-lg-10">
        <div class="p-3 p-lg-4 oh-fade">
          <?= $_content ?>
        </div>
      </div>
    </div>
  </div>

  <?= \App\Core\View::partial('flashes') ?>
  <script src="https://cdn.jsdelivr.net/npm/mdb-ui-kit@7.3.0/js/mdb.umd.min.js"></script>
  <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
