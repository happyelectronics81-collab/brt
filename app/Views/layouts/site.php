<?php /** @var string $_content */ ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#6366f1">
  <title><?= e($title ?? (setting('site_name','ohhyess') . ' — Digital Products')) ?></title>
  <link rel="icon" type="image/svg+xml" href="/favicon.svg">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/mdb-ui-kit@7.3.0/css/mdb.min.css">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.5.1/css/all.css">
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body>
  <?= \App\Core\View::partial('navbar') ?>

  <main class="oh-fade">
    <?= $_content ?>
  </main>

  <?= \App\Core\View::partial('footer') ?>
  <?= \App\Core\View::partial('bottom_nav') ?>
  <?= \App\Core\View::partial('flashes') ?>

  <script src="https://cdn.jsdelivr.net/npm/mdb-ui-kit@7.3.0/js/mdb.umd.min.js"></script>
  <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
