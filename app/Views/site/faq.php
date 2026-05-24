<?php /** @var array $faqs */ ?>
<section class="py-4 py-lg-5">
  <div class="container" style="max-width: 760px;">
    <span class="oh-tag mb-2"><i class="fas fa-circle-question"></i> FAQ</span>
    <h1 class="fw-bold mb-3">Frequently asked questions</h1>
    <p class="text-muted mb-4">Can't find what you're looking for? <a href="/contact">Contact support</a>.</p>

    <div class="accordion" id="faqAcc">
      <?php foreach ($faqs as $i => $f): ?>
        <div class="accordion-item oh-card mb-2" style="overflow:visible;">
          <h2 class="accordion-header">
            <button class="accordion-button <?= $i === 0 ? '' : 'collapsed' ?>" type="button" data-mdb-collapse-init data-mdb-toggle="collapse" data-mdb-target="#fq<?= $i ?>" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="fq<?= $i ?>">
              <?= e($f['question']) ?>
            </button>
          </h2>
          <div id="fq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-mdb-parent="#faqAcc">
            <div class="accordion-body text-muted"><?= nl2br(e($f['answer'])) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
