<?php /** @var array $settings */ ?>
<h1 class="fw-bold mb-4">Settings</h1>

<form action="/admin/settings" method="post">
  <?= csrf() ?>
  <div class="row g-4">
    <div class="col-12 col-lg-6">
      <div class="oh-card p-4">
        <h6 class="fw-bold mb-3"><i class="fas fa-palette me-2"></i>Branding</h6>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Site name</label>
          <input type="text" name="site_name" class="form-control" value="<?= e($settings['site_name'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Tagline</label>
          <input type="text" name="site_tagline" class="form-control" value="<?= e($settings['site_tagline'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Footer text</label>
          <input type="text" name="footer_text" class="form-control" value="<?= e($settings['footer_text'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Support email</label>
          <input type="email" name="support_email" class="form-control" value="<?= e($settings['support_email'] ?? '') ?>">
        </div>
      </div>
    </div>

    <div class="col-12 col-lg-6">
      <div class="oh-card p-4">
        <h6 class="fw-bold mb-3"><i class="fas fa-coins me-2"></i>Currency & tax</h6>
        <div class="row g-3">
          <div class="col-6">
            <label class="form-label small fw-semibold">Currency code</label>
            <select name="currency" class="form-select">
              <?php foreach (['USD','EUR','GBP','INR','AUD','CAD'] as $c): ?>
                <option value="<?= $c ?>" <?= ($settings['currency'] ?? '') === $c ? 'selected' : '' ?>><?= $c ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6">
            <label class="form-label small fw-semibold">Tax / VAT %</label>
            <input type="number" step="0.01" min="0" name="tax_percent" class="form-control" value="<?= e($settings['tax_percent'] ?? '0') ?>">
          </div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="oh-card p-4">
        <h6 class="fw-bold mb-3"><i class="fas fa-credit-card me-2"></i>Payment gateways</h6>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Default gateway</label>
          <select name="payment_default" class="form-select" style="max-width:300px;">
            <?php foreach (['stripe','razorpay','paypal'] as $g): ?>
              <option value="<?= $g ?>" <?= ($settings['payment_default'] ?? 'stripe') === $g ? 'selected' : '' ?>><?= strtoupper($g) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="row g-3">
          <div class="col-12 col-md-6">
            <h6 class="fw-bold text-muted text-uppercase small mt-2">Stripe</h6>
            <input type="text" name="stripe_public_key" class="form-control mb-2" placeholder="Publishable key (pk_...)" value="<?= e($settings['stripe_public_key'] ?? '') ?>">
            <input type="password" name="stripe_secret_key" class="form-control" placeholder="Secret key (sk_...)" value="<?= e($settings['stripe_secret_key'] ?? '') ?>">
          </div>
          <div class="col-12 col-md-6">
            <h6 class="fw-bold text-muted text-uppercase small mt-2">Razorpay</h6>
            <input type="text" name="razorpay_key_id" class="form-control mb-2" placeholder="Key ID" value="<?= e($settings['razorpay_key_id'] ?? '') ?>">
            <input type="password" name="razorpay_key_secret" class="form-control" placeholder="Key secret" value="<?= e($settings['razorpay_key_secret'] ?? '') ?>">
          </div>
          <div class="col-12 col-md-6">
            <h6 class="fw-bold text-muted text-uppercase small mt-2">PayPal</h6>
            <input type="text" name="paypal_client_id" class="form-control mb-2" placeholder="Client ID" value="<?= e($settings['paypal_client_id'] ?? '') ?>">
            <input type="password" name="paypal_secret" class="form-control" placeholder="Secret" value="<?= e($settings['paypal_secret'] ?? '') ?>">
          </div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="oh-card p-4">
        <h6 class="fw-bold mb-3"><i class="fas fa-envelope me-2"></i>Email notifications</h6>
        <div class="form-check form-switch mb-2">
          <input class="form-check-input" type="checkbox" name="email_order_confirmation" value="1" <?= !empty($settings['email_order_confirmation']) ? 'checked' : '' ?>>
          <label class="form-check-label small">Send order confirmation emails</label>
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="email_failed_payment" value="1" <?= !empty($settings['email_failed_payment']) ? 'checked' : '' ?>>
          <label class="form-check-label small">Send failed-payment alerts</label>
        </div>
      </div>
    </div>

    <div class="col-12">
      <button type="submit" class="btn-oh-primary"><i class="fas fa-save me-2"></i>Save all settings</button>
    </div>
  </div>
</form>
