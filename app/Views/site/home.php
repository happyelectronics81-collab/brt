<?php
/** @var array $featured */
/** @var array $testimonials */
/** @var array $faqs */
?>
<section class="oh-hero">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-7">
        <span class="oh-tag mb-3"><i class="fas fa-sparkles"></i> Curated digital products</span>
        <h1 class="mb-3">
          Discover & instantly download<br>
          <span class="oh-gradient-text">premium digital products.</span>
        </h1>
        <p class="lead text-muted mb-4" style="max-width:560px;">
          Templates, eBooks, plugins, design assets, and courses — handpicked from creators who care about quality.
          One-click checkout. Instant access. Lifetime updates.
        </p>
        <div class="d-flex flex-wrap gap-2">
          <a href="/products" class="btn-oh-primary"><i class="fas fa-compass me-2"></i>Explore products</a>
          <a href="#featured" class="btn-oh-outline">See what's new</a>
        </div>
        <div class="d-flex align-items-center gap-4 mt-4 text-muted small flex-wrap">
          <div><i class="fas fa-shield-halved me-1 text-success"></i> Secure checkout</div>
          <div><i class="fas fa-bolt me-1 text-warning"></i> Instant downloads</div>
          <div><i class="fas fa-rotate me-1 text-info"></i> Lifetime updates</div>
        </div>
      </div>
      <div class="col-lg-5 d-none d-lg-block">
        <div class="position-relative">
          <div class="oh-card p-4" style="transform: rotate(-3deg);">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div style="width:42px;height:42px;border-radius:12px;background:linear-gradient(135deg,#6366f1,#06b6d4);"></div>
              <div>
                <div class="fw-bold">Aurora Landing Kit</div>
                <div class="small text-muted">Templates · MDBootstrap</div>
              </div>
            </div>
            <div class="d-flex align-items-center justify-content-between">
              <span class="oh-price">$29</span>
              <span class="oh-pill bg-success-soft"><i class="fas fa-circle-check me-1"></i>Bestseller</span>
            </div>
          </div>
          <div class="oh-card p-4 mt-3" style="transform: rotate(2deg) translateX(20px);">
            <div class="d-flex align-items-center gap-3 mb-2">
              <div style="width:42px;height:42px;border-radius:12px;background:linear-gradient(135deg,#fbbf24,#ef4444);"></div>
              <div>
                <div class="fw-bold">Mastering Indie SaaS</div>
                <div class="small text-muted">eBook · 200 pages</div>
              </div>
            </div>
            <div class="d-flex align-items-center justify-content-between">
              <span class="oh-price">$19</span>
              <span class="oh-pill bg-info-soft"><i class="fas fa-fire me-1"></i>Trending</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="featured" class="py-5">
  <div class="container">
    <div class="d-flex align-items-end justify-content-between mb-4">
      <div>
        <span class="oh-tag mb-2"><i class="fas fa-star"></i> Featured</span>
        <h2 class="fw-bold mb-0">Latest & greatest</h2>
      </div>
      <a href="/products" class="btn-oh-outline btn-sm d-none d-md-inline-flex">View all <i class="fas fa-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-3 g-md-4">
      <?php foreach ($featured as $p): ?>
        <div class="col-12 col-sm-6 col-lg-4">
          <?= \App\Core\View::partial('product_card', ['product' => $p]) ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="py-5" style="background: var(--oh-card);">
  <div class="container">
    <div class="row g-4">
      <div class="col-12 col-md-4">
        <div class="text-center">
          <div class="oh-pill bg-info-soft d-inline-flex" style="width:56px;height:56px;align-items:center;justify-content:center;font-size:1.5rem;">
            <i class="fas fa-bolt"></i>
          </div>
          <h5 class="mt-3 fw-bold">Instant access</h5>
          <p class="text-muted">Pay once and get your secure download link within seconds.</p>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="text-center">
          <div class="oh-pill bg-success-soft d-inline-flex" style="width:56px;height:56px;align-items:center;justify-content:center;font-size:1.5rem;">
            <i class="fas fa-shield-heart"></i>
          </div>
          <h5 class="mt-3 fw-bold">14-day money back</h5>
          <p class="text-muted">Not what you expected? Get a full refund — no questions asked.</p>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="text-center">
          <div class="oh-pill bg-warning-soft d-inline-flex" style="width:56px;height:56px;align-items:center;justify-content:center;font-size:1.5rem;">
            <i class="fas fa-rotate"></i>
          </div>
          <h5 class="mt-3 fw-bold">Lifetime updates</h5>
          <p class="text-muted">All purchases include free updates for the life of the product.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if (!empty($testimonials)): ?>
<section class="py-5">
  <div class="container">
    <div class="text-center mb-4">
      <span class="oh-tag mb-2"><i class="fas fa-quote-left"></i> Testimonials</span>
      <h2 class="fw-bold">Loved by creators worldwide</h2>
    </div>
    <div class="row g-4">
      <?php foreach ($testimonials as $t): ?>
        <div class="col-12 col-md-4">
          <div class="oh-card p-4 h-100">
            <i class="fas fa-quote-left text-muted mb-3"></i>
            <p class="mb-3"><?= e($t['quote']) ?></p>
            <div class="d-flex align-items-center gap-3 mt-auto">
              <div style="width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#06b6d4);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;">
                <?= e(strtoupper(substr($t['name'], 0, 1))) ?>
              </div>
              <div>
                <div class="fw-bold small"><?= e($t['name']) ?></div>
                <div class="text-muted" style="font-size:.78rem;"><?= e($t['role'] ?? '') ?></div>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($faqs)): ?>
<section class="py-5" style="background: var(--oh-card);">
  <div class="container" style="max-width: 760px;">
    <div class="text-center mb-4">
      <span class="oh-tag mb-2"><i class="fas fa-circle-question"></i> FAQ</span>
      <h2 class="fw-bold">Common questions</h2>
    </div>
    <div class="accordion" id="faqAcc">
      <?php foreach ($faqs as $i => $f): ?>
        <div class="accordion-item oh-card mb-2" style="overflow:visible;">
          <h2 class="accordion-header">
            <button class="accordion-button <?= $i === 0 ? '' : 'collapsed' ?>" type="button" data-mdb-collapse-init data-mdb-toggle="collapse" data-mdb-target="#faq<?= $i ?>" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="faq<?= $i ?>">
              <?= e($f['question']) ?>
            </button>
          </h2>
          <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-mdb-parent="#faqAcc">
            <div class="accordion-body text-muted"><?= nl2br(e($f['answer'])) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="py-5">
  <div class="container">
    <div class="oh-card p-4 p-md-5 text-center" style="background: linear-gradient(135deg, rgba(99,102,241,.12), rgba(6,182,212,.12)); border: 1px solid rgba(99,102,241,.25);">
      <h3 class="fw-bold mb-2">Ready to dive in?</h3>
      <p class="text-muted mb-4">Find the perfect digital product for your next launch.</p>
      <a href="/products" class="btn-oh-primary">Explore products <i class="fas fa-arrow-right ms-2"></i></a>
    </div>
  </div>
</section>
