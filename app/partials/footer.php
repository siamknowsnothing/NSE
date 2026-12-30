</main>

<footer class="site-footer">
  <div class="site-footer__wave" aria-hidden="true">
    <svg viewBox="0 0 1440 60" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0,32 C240,70 480,0 720,18 C960,36 1200,64 1440,20 L1440,60 L0,60 Z" fill="#082C4C"></path>
    </svg>
  </div>
  <div class="container site-footer__inner">
    <div class="site-footer__brand">
      <a href="<?= e(base_url('/')) ?>" class="site-footer__logo-card" aria-label="NS Ecological Services home">
        <img src="<?= e(base_url(setting('logo_full_path', 'assets/img/brand/logo-full.png'))) ?>" alt="NS Ecological Services" width="150" height="143">
      </a>
      <?php if ($footerDesc = trim((string) setting('footer_description'))): ?>
        <p class="site-footer__desc"><?= e($footerDesc) ?></p>
      <?php endif; ?>
      <p class="site-footer__license"><?= e(setting('trade_license_text')) ?></p>
    </div>

    <div class="site-footer__col">
      <h2>Services</h2>
      <ul>
        <li><a href="<?= e(base_url('pest-control')) ?>">Pest control</a></li>
        <li><a href="<?= e(base_url('treatments')) ?>">Treatments</a></li>
        <li><a href="<?= e(base_url('cleaning-service')) ?>">Cleaning service</a></li>
        <li><a href="<?= e(base_url('company-profile')) ?>">Company Profile</a></li>
      </ul>
    </div>

    <div class="site-footer__col">
      <h2>Contact</h2>
      <ul>
        <li><a href="mailto:<?= e(setting('email_contact')) ?>"><?= e(setting('email_contact')) ?></a></li>
        <li><a href="<?= e(tel_url()) ?>"><?= e(setting('phone_chattogram_2')) ?></a></li>
        <li><a href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener"><?= e(setting('phone_chattogram_1')) ?></a></li>
        <?php if (setting('facebook_url')): ?>
          <li><a href="<?= e(setting('facebook_url')) ?>" target="_blank" rel="noopener">Facebook</a></li>
        <?php endif; ?>
      </ul>
    </div>

    <div class="site-footer__col">
      <h2>Offices</h2>
      <ul class="site-footer__offices">
        <li><strong>Chattogram:</strong> <?= e(setting('address_chattogram')) ?></li>
        <li><strong>Dhaka:</strong> <?= e(setting('address_dhaka')) ?></li>
      </ul>
    </div>
  </div>

  <div class="site-footer__bottom container">
    <p>&copy; <?= date('Y') ?> NS Ecological Services. All Rights Reserved.</p>
    <div class="site-footer__bottom-links">
      <a href="<?= e(base_url('privacy')) ?>">Privacy</a>
      <a class="site-footer__admin-link" href="<?= e(base_url('admin/')) ?>">Admin</a>
    </div>
  </div>
</footer>

<?php include __DIR__ . '/floating-buttons.php'; ?>

<script src="<?= e(base_url('assets/js/main.js')) ?>" defer></script>
</body>
</html>
