<?php /** @var string $_content */ ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? (setting('site_name','ohhyess') . ' — Sign in')) ?></title>
  <link rel="icon" type="image/svg+xml" href="/favicon.svg">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/mdb-ui-kit@7.3.0/css/mdb.min.css">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.5.1/css/all.css">
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
  <style>
    body { padding-bottom: 0; }
    .oh-auth-wrap {
      min-height: 100vh;
      display: flex; align-items: center; justify-content: center;
      padding: 2rem 1rem;
      background:
        radial-gradient(circle at 10% 0%, rgba(99,102,241,.22), transparent 45%),
        radial-gradient(circle at 90% 100%, rgba(6,182,212,.22), transparent 50%),
        var(--oh-bg);
    }
    .oh-auth-card { width: 100%; max-width: 460px; }
  </style>
</head>
<body>
  <div class="oh-auth-wrap">
    <div class="oh-card oh-auth-card oh-fade">
      <div class="text-center pt-4 pb-2">
        <a href="/" class="text-decoration-none">
          <img src="/assets/img/logo.svg" alt="ohhyess" width="44" height="44">
          <div class="navbar-brand mt-2" style="font-size:1.4rem;">ohhyess</div>
        </a>
      </div>
      <div class="p-4">
        <?= $_content ?>
      </div>
      <div class="text-center pb-4">
        <a href="/" class="text-muted small">← Back to site</a>
      </div>
    </div>
  </div>
  <?= \App\Core\View::partial('flashes') ?>
  <script src="https://cdn.jsdelivr.net/npm/mdb-ui-kit@7.3.0/js/mdb.umd.min.js"></script>
  <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
