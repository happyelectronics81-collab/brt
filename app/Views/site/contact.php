<section class="py-4 py-lg-5">
  <div class="container" style="max-width: 880px;">
    <span class="oh-tag mb-2"><i class="fas fa-headset"></i> Support</span>
    <h1 class="fw-bold mb-1">Get in touch</h1>
    <p class="text-muted mb-4">Have a question, feedback, or partnership idea? We'd love to hear from you.</p>
    <div class="row g-4">
      <div class="col-12 col-lg-5">
        <div class="oh-card p-4 h-100">
          <h5 class="fw-bold mb-3">Other ways to reach us</h5>
          <ul class="list-unstyled small">
            <li class="mb-2"><i class="fas fa-envelope me-2 text-primary"></i><?= e(setting('support_email', 'support@ohhyess.test')) ?></li>
            <li class="mb-2"><i class="fas fa-clock me-2 text-warning"></i>We reply within 24 hours, Mon–Fri</li>
            <li><i class="fas fa-circle-question me-2 text-info"></i>Check the <a href="/faq">FAQ</a> for quick answers</li>
          </ul>
        </div>
      </div>
      <div class="col-12 col-lg-7">
        <form action="/contact" method="post" class="oh-card p-4">
          <?= csrf() ?>
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label class="form-label small fw-semibold">Your name</label>
              <input type="text" name="name" class="form-control" required value="<?= e(user()['name'] ?? '') ?>">
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label small fw-semibold">Email</label>
              <input type="email" name="email" class="form-control" required value="<?= e(user()['email'] ?? '') ?>">
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Subject</label>
              <input type="text" name="subject" class="form-control" required>
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Message</label>
              <textarea name="message" rows="5" class="form-control" required></textarea>
            </div>
            <div class="col-12">
              <button class="btn-oh-primary w-100" type="submit"><i class="fas fa-paper-plane me-2"></i>Send message</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
