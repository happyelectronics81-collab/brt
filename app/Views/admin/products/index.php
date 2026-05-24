<?php /** @var array $products */ ?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
  <h1 class="fw-bold mb-0">Products</h1>
  <a href="/admin/products/new" class="btn-oh-primary"><i class="fas fa-plus me-1"></i>New product</a>
</div>

<div class="oh-card p-3 p-lg-4">
  <?php if (empty($products)): ?>
    <p class="text-muted">No products yet. <a href="/admin/products/new">Create one</a>.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Title</th><th>Category</th><th>Price</th><th>Status</th><th>Popularity</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($products as $p): ?>
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <div style="width:36px;height:36px;border-radius:8px;background:linear-gradient(135deg,rgba(99,102,241,.15),rgba(6,182,212,.15));display:flex;align-items:center;justify-content:center;"><i class="fas fa-box text-primary"></i></div>
                  <div>
                    <a class="fw-bold text-reset text-decoration-none" href="/admin/products/<?= (int) $p['id'] ?>/edit"><?= e($p['title']) ?></a>
                    <div class="text-muted small">/<?= e($p['slug']) ?></div>
                  </div>
                </div>
              </td>
              <td class="small"><?= e($p['category_name'] ?? '—') ?></td>
              <td><strong><?= money($p['price']) ?></strong></td>
              <td><span class="oh-pill <?= $p['status'] === 'active' ? 'bg-success-soft' : 'bg-danger-soft' ?> text-capitalize"><?= e($p['status']) ?></span></td>
              <td><?= (int) $p['popularity'] ?></td>
              <td class="text-end">
                <a href="/products/<?= e($p['slug']) ?>" target="_blank" class="btn btn-light btn-sm"><i class="fas fa-eye"></i></a>
                <a href="/admin/products/<?= (int) $p['id'] ?>/edit" class="btn btn-light btn-sm"><i class="fas fa-pen"></i></a>
                <form action="/admin/products/<?= (int) $p['id'] ?>/delete" method="post" class="d-inline" onsubmit="return confirm('Delete this product?');">
                  <?= csrf() ?>
                  <button class="btn btn-light btn-sm text-danger" type="submit"><i class="fas fa-trash"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
