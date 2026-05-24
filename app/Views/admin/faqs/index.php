<?php /** @var array $faqs */ ?>
<h1 class="fw-bold mb-4">FAQs</h1>

<div class="row g-4">
  <div class="col-12 col-lg-4">
    <form action="/admin/faqs" method="post" class="oh-card p-4">
      <?= csrf() ?>
      <h6 class="fw-bold mb-3"><i class="fas fa-plus me-2"></i>New FAQ</h6>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Question</label>
        <input type="text" name="question" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Answer</label>
        <textarea name="answer" rows="4" class="form-control" required></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Position</label>
        <input type="number" name="position" class="form-control" min="0" value="0">
      </div>
      <button class="btn-oh-primary w-100" type="submit">Add FAQ</button>
    </form>
  </div>
  <div class="col-12 col-lg-8">
    <?php if (empty($faqs)): ?>
      <div class="oh-empty"><h4>No FAQs yet</h4><p class="mb-0">Add your first FAQ using the form on the left.</p></div>
    <?php else: ?>
      <?php foreach ($faqs as $f): ?>
        <details class="oh-card p-3 mb-2" <?= ($_GET['edit'] ?? null) == $f['id'] ? 'open' : '' ?>>
          <summary class="fw-bold" style="cursor:pointer;"><?= e($f['question']) ?></summary>
          <form action="/admin/faqs/<?= (int) $f['id'] ?>/update" method="post" class="mt-3">
            <?= csrf() ?>
            <div class="mb-3">
              <label class="form-label small fw-semibold">Question</label>
              <input type="text" name="question" class="form-control" required value="<?= e($f['question']) ?>">
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold">Answer</label>
              <textarea name="answer" rows="4" class="form-control" required><?= e($f['answer']) ?></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold">Position</label>
              <input type="number" name="position" class="form-control" min="0" value="<?= (int) $f['position'] ?>">
            </div>
            <div class="d-flex gap-2">
              <button class="btn-oh-primary" type="submit">Save</button>
            </div>
          </form>
          <form action="/admin/faqs/<?= (int) $f['id'] ?>/delete" method="post" class="mt-2" onsubmit="return confirm('Delete this FAQ?');">
            <?= csrf() ?>
            <button class="btn btn-link text-danger p-0 small" type="submit">Delete</button>
          </form>
        </details>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>
