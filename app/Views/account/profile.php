<?php /** @var array $user */ ?>
<section class="py-4 py-lg-5">
  <div class="container">
    <div class="row g-4">
      <aside class="col-12 col-lg-3">
        <?= \App\Core\View::partial('account_sidebar') ?>
      </aside>
      <div class="col-12 col-lg-9">
        <h1 class="fw-bold mb-4">My profile</h1>
        <div class="row g-4">
          <div class="col-12 col-lg-6">
            <form action="/account/profile" method="post" class="oh-card p-4">
              <?= csrf() ?>
              <h5 class="fw-bold mb-3"><i class="fas fa-user me-2"></i>Personal info</h5>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Name</label>
                <input type="text" name="name" class="form-control" required value="<?= e($user['name']) ?>">
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" required value="<?= e($user['email']) ?>">
              </div>
              <button class="btn-oh-primary" type="submit">Save changes</button>
            </form>
          </div>
          <div class="col-12 col-lg-6">
            <form action="/account/password" method="post" class="oh-card p-4">
              <?= csrf() ?>
              <h5 class="fw-bold mb-3"><i class="fas fa-key me-2"></i>Change password</h5>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Current password</label>
                <input type="password" name="current_password" class="form-control" required>
              </div>
              <div class="row g-2 mb-3">
                <div class="col-6">
                  <label class="form-label small fw-semibold">New password</label>
                  <input type="password" name="new_password" class="form-control" required minlength="6">
                </div>
                <div class="col-6">
                  <label class="form-label small fw-semibold">Confirm</label>
                  <input type="password" name="new_password_confirm" class="form-control" required minlength="6">
                </div>
              </div>
              <button class="btn-oh-primary" type="submit">Update password</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
