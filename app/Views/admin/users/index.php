<?php /** @var array $users */ ?>
<h1 class="fw-bold mb-4">Users</h1>
<div class="oh-card p-3 p-lg-4">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><a class="text-reset text-decoration-none fw-semibold" href="/admin/users/<?= (int) $u['id'] ?>"><?= e($u['name']) ?></a></td>
            <td class="small"><?= e($u['email']) ?></td>
            <td class="text-capitalize"><span class="oh-pill <?= $u['role'] === 'admin' ? 'bg-warning-soft' : ($u['role'] === 'editor' ? 'bg-info-soft' : 'bg-success-soft') ?>"><?= e($u['role']) ?></span></td>
            <td>
              <?php if ((int) $u['is_blocked'] === 1): ?>
                <span class="oh-pill bg-danger-soft">Blocked</span>
              <?php else: ?>
                <span class="oh-pill bg-success-soft">Active</span>
              <?php endif; ?>
            </td>
            <td class="small text-muted"><?= e(date('M j, Y', strtotime($u['created_at']))) ?></td>
            <td class="text-end">
              <a href="/admin/users/<?= (int) $u['id'] ?>" class="btn-oh-outline btn-sm"><i class="fas fa-eye"></i></a>
              <?php if ($u['role'] !== 'admin'): ?>
                <form action="/admin/users/<?= (int) $u['id'] ?>/toggle" method="post" class="d-inline">
                  <?= csrf() ?>
                  <button class="btn-oh-outline btn-sm" type="submit" title="<?= (int) $u['is_blocked'] === 1 ? 'Unblock' : 'Block' ?>">
                    <i class="fas <?= (int) $u['is_blocked'] === 1 ? 'fa-unlock' : 'fa-ban' ?>"></i>
                  </button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
