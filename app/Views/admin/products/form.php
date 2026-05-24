<?php
/** @var array|null $product */
/** @var array $categories */
$isEdit = $product !== null;
$action = $isEdit ? '/admin/products/' . (int) $product['id'] : '/admin/products';
?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
  <div>
    <a href="/admin/products" class="text-muted text-decoration-none small"><i class="fas fa-arrow-left me-1"></i>All products</a>
    <h1 class="fw-bold mb-0"><?= $isEdit ? 'Edit product' : 'New product' ?></h1>
  </div>
</div>

<form action="<?= $action ?>" method="post" enctype="multipart/form-data" class="row g-4">
  <?= csrf() ?>
  <div class="col-12 col-lg-8">
    <div class="oh-card p-4">
      <div class="mb-3">
        <label class="form-label small fw-semibold">Title</label>
        <input type="text" name="title" class="form-control" required value="<?= e($product['title'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Short description</label>
        <input type="text" name="short_desc" class="form-control" required value="<?= e($product['short_desc'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Description</label>
        <textarea name="description" rows="10" class="form-control" required><?= e($product['description'] ?? '') ?></textarea>
        <div class="form-text">Plain text. Blank lines become new paragraphs.</div>
      </div>

      <div class="row g-3">
        <div class="col-12 col-md-6">
          <label class="form-label small fw-semibold">Cover image</label>
          <input type="file" name="cover_image" class="form-control" accept="image/*">
          <?php if (!empty($product['cover_image'])): ?>
            <div class="form-text">Current: <code><?= e($product['cover_image']) ?></code></div>
          <?php endif; ?>
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label small fw-semibold">Digital file (stored securely)</label>
          <input type="file" name="digital_file" class="form-control">
          <?php if (!empty($product['file_path'])): ?>
            <div class="form-text">Current: <code><?= e($product['file_path']) ?></code></div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-4">
    <div class="oh-card p-4 mb-3">
      <h6 class="fw-bold mb-3">Pricing</h6>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Price</label>
        <input type="number" name="price" step="0.01" min="0" class="form-control" required value="<?= e($product['price'] ?? '0.00') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Compare-at price (optional)</label>
        <input type="number" name="compare_price" step="0.01" min="0" class="form-control" value="<?= e($product['compare_price'] ?? '') ?>">
      </div>
    </div>

    <div class="oh-card p-4 mb-3">
      <h6 class="fw-bold mb-3">Organisation</h6>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Category</label>
        <select name="category_id" class="form-select">
          <option value="">Uncategorised</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= (int) $c['id'] ?>" <?= ($product['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>>
              <?= e($c['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Status</label>
        <select name="status" class="form-select">
          <option value="active"   <?= ($product['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
          <option value="inactive" <?= ($product['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
        </select>
      </div>
    </div>

    <button type="submit" class="btn-oh-primary w-100"><?= $isEdit ? 'Update product' : 'Create product' ?></button>
    <a href="/admin/products" class="btn-oh-outline w-100 d-block text-center mt-2">Cancel</a>
  </div>
</form>
