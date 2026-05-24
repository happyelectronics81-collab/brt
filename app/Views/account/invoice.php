<?php
/** @var array $order */
/** @var array $items */
/** @var array $user */
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Invoice <?= e($order['order_number']) ?></title>
  <style>
    body { font-family: 'Inter', sans-serif; color: #0f172a; padding: 40px; max-width: 760px; margin: auto; }
    .header { display:flex; justify-content:space-between; align-items:flex-start; border-bottom:2px solid #e5e7eb; padding-bottom:20px; margin-bottom:30px; }
    .brand { font-size: 1.6rem; font-weight: 800; background: linear-gradient(135deg, #6366f1, #06b6d4); -webkit-background-clip: text; -webkit-text-fill-color: transparent;}
    table { width:100%; border-collapse: collapse; margin-top: 20px; }
    th, td { padding: 10px; border-bottom: 1px solid #e5e7eb; text-align: left; }
    th { font-size: .8rem; text-transform: uppercase; color:#64748b; }
    .totals { margin-top: 20px; width: 320px; margin-left: auto; }
    .totals div { display:flex; justify-content:space-between; padding: 4px 0; }
    .totals .grand { border-top: 2px solid #e5e7eb; margin-top: 8px; padding-top: 8px; font-size: 1.2rem; font-weight: 800; }
    .muted { color: #64748b; font-size: .9rem; }
    @media print { .noprint { display: none; } }
  </style>
</head>
<body>
  <div class="header">
    <div>
      <div class="brand"><?= e(setting('site_name', 'ohhyess')) ?></div>
      <div class="muted"><?= e(setting('site_tagline', 'Premium digital products')) ?></div>
    </div>
    <div style="text-align:right;">
      <div><strong>Invoice</strong></div>
      <div class="muted"><?= e($order['order_number']) ?></div>
      <div class="muted"><?= e(date('M j, Y', strtotime($order['created_at']))) ?></div>
    </div>
  </div>

  <div style="display:flex; justify-content:space-between; gap:20px;">
    <div>
      <div class="muted">Billed to</div>
      <strong><?= e($user['name']) ?></strong><br>
      <span class="muted"><?= e($user['email']) ?></span>
    </div>
    <div style="text-align:right;">
      <div class="muted">Status</div>
      <strong style="text-transform:uppercase;color:#10b981;"><?= e($order['status']) ?></strong>
      <div class="muted" style="margin-top:6px;">Payment: <?= e($order['payment_gateway'] ?? '—') ?></div>
      <div class="muted">Txn: <?= e($order['transaction_id'] ?? '—') ?></div>
    </div>
  </div>

  <table>
    <thead>
      <tr><th>Item</th><th style="text-align:right;">Qty</th><th style="text-align:right;">Price</th><th style="text-align:right;">Total</th></tr>
    </thead>
    <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td><?= e($it['title']) ?></td>
          <td style="text-align:right;"><?= (int) $it['quantity'] ?></td>
          <td style="text-align:right;"><?= money($it['price'], $order['currency']) ?></td>
          <td style="text-align:right;"><?= money($it['price'] * $it['quantity'], $order['currency']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="totals">
    <div><span>Subtotal</span><span><?= money($order['subtotal'], $order['currency']) ?></span></div>
    <?php if ((float) $order['discount'] > 0): ?>
      <div><span>Discount<?= !empty($order['coupon_code']) ? ' (' . e($order['coupon_code']) . ')' : '' ?></span><span>-<?= money($order['discount'], $order['currency']) ?></span></div>
    <?php endif; ?>
    <?php if ((float) $order['tax'] > 0): ?>
      <div><span>Tax</span><span><?= money($order['tax'], $order['currency']) ?></span></div>
    <?php endif; ?>
    <div class="grand"><span>Total</span><span><?= money($order['total'], $order['currency']) ?></span></div>
  </div>

  <p class="muted" style="text-align:center; margin-top: 40px;">Thank you for your purchase!</p>

  <div class="noprint" style="margin-top:20px; text-align:center;">
    <button onclick="window.print()" style="padding:8px 18px;border-radius:999px;border:none;background:#6366f1;color:#fff;font-weight:600;cursor:pointer;">Print / Save as PDF</button>
  </div>
</body>
</html>
