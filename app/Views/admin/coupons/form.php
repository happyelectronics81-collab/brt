<div class="d-flex align-items-center gap-3 mb-4">
  <a href="/admin/coupons" class="text-muted text-decoration-none small"><i class="fas fa-arrow-left me-1"></i>Coupons</a>
</div>
<h1 class="fw-bold mb-4">New coupon</h1>

<form action="/admin/coupons" method="post" class="row g-4">
  <?= csrf() ?>
  <div class="col-12 col-lg-8">
    <div class="oh-card p-4">
      <div class="row g-3">
        <div class="col-12 col-md-6">
          <label class="form-label small fw-semibold">Code</label>
          <input type="text" name="code" class="form-control text-uppercase" required placeholder="e.g. SUMMER25">
        </div>
        <div class="col-6 col-md-3">
          <label class="form-label small fw-semibold">Type</label>
          <select name="type" class="form-select">
            <option value="percent">Percent (%)</option>
            <option value="flat">Flat amount</option>
          </select>
        </div>
        <div class="col-6 col-md-3">
          <label class="form-label small fw-semibold">Value</label>
          <input type="number" step="0.01" name="value" class="form-control" required min="0" value="10">
        </div>
        <div class="col-6 col-md-6">
          <label class="form-label small fw-semibold">Usage limit (optional)</label>
          <input type="number" name="usage_limit" class="form-control" min="0" placeholder="∞ if blank">
        </div>
        <div class="col-6 col-md-6">
          <label class="form-label small fw-semibold">Expires on (optional)</label>
          <input type="date" name="expires_at" class="form-control">
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-lg-4">
    <button type="submit" class="btn-oh-primary w-100">Create coupon</button>
    <a href="/admin/coupons" class="btn-oh-outline w-100 d-block text-center mt-2">Cancel</a>
  </div>
</form>
