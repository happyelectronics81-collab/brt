<?php
/** @var array $items */
/** @var array $totals */
/** @var string $gateway */
/** @var array $gateways */
?>
<section class="py-4 py-lg-5">
  <div class="container">
    <h1 class="fw-bold mb-4">Checkout</h1>
    <div class="row g-4">
      <div class="col-12 col-lg-7">
        <form action="/checkout" method="post" class="oh-card p-4">
          <?= csrf() ?>
          <h5 class="fw-bold mb-3"><i class="fas fa-credit-card me-2"></i>Payment method</h5>
          <div class="d-grid gap-2 mb-4">
            <?php foreach ($gateways as $g): ?>
              <label class="oh-card p-3 d-flex align-items-center gap-3" style="cursor:pointer;">
                <input type="radio" name="gateway" value="<?= e($g) ?>" <?= $gateway === $g ? 'checked' : '' ?> class="form-check-input mt-0">
                <span class="oh-pill bg-info-soft text-uppercase"><?= e($g) ?></span>
                <span class="text-muted small">
                  <?php
                    echo match ($g) {
                      'stripe' => 'Credit / debit card via Stripe',
                      'razorpay' => 'UPI / Net banking / cards via Razorpay',
                      'paypal' => 'Pay with PayPal balance or card',
                      default => 'Configured by admin',
                    };
                  ?>
                </span>
              </label>
            <?php endforeach; ?>
          </div>

          <div class="oh-card p-3 mb-4" style="background: rgba(99,102,241,.06); border-style: dashed;">
            <div class="d-flex gap-2 align-items-start">
              <i class="fas fa-circle-info text-primary mt-1"></i>
              <div class="small">
                <strong>Demo mode.</strong> No real payment is taken — the order will be marked paid for testing purposes.
                In production, Stripe Checkout / Razorpay / PayPal SDKs are wired up using the keys configured in
                <a href="/admin/settings">Admin → Settings</a>.
              </div>
            </div>
          </div>

          <h5 class="fw-bold mb-3"><i class="fas fa-receipt me-2"></i>Order items</h5>
          <?php foreach ($items as $row): $p = $row['product']; ?>
            <div class="d-flex justify-content-between border-bottom py-2">
              <span><?= e($p['title']) ?> × <?= (int) $row['quantity'] ?></span>
              <span><?= money($row['line_total']) ?></span>
            </div>
          <?php endforeach; ?>

          <button type="submit" class="btn-oh-primary w-100 mt-4 py-3">
            <i class="fas fa-lock me-2"></i>Pay <?= money($totals['total']) ?>
          </button>
        </form>
      </div>

      <div class="col-12 col-lg-5">
        <div class="oh-summary">
          <h5 class="fw-bold mb-3">Order summary</h5>
          <div class="d-flex justify-content-between mb-2"><span class="text-muted">Subtotal</span><span><?= money($totals['subtotal']) ?></span></div>
          <?php if (!empty($totals['discount'])): ?>
            <div class="d-flex justify-content-between mb-2 text-success"><span>Discount</span><span>-<?= money($totals['discount']) ?></span></div>
          <?php endif; ?>
          <?php if (!empty($totals['tax'])): ?>
            <div class="d-flex justify-content-between mb-2"><span class="text-muted">Tax</span><span><?= money($totals['tax']) ?></span></div>
          <?php endif; ?>
          <hr class="opacity-25">
          <div class="d-flex justify-content-between fw-bold"><span>Total</span><span class="oh-price"><?= money($totals['total']) ?></span></div>

          <ul class="list-unstyled small text-muted mt-4 mb-0">
            <li class="mb-2"><i class="fas fa-shield-halved me-2 text-success"></i>SSL-encrypted checkout</li>
            <li class="mb-2"><i class="fas fa-bolt me-2 text-warning"></i>Instant access after payment</li>
            <li><i class="fas fa-rotate me-2 text-info"></i>14-day money-back guarantee</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>
