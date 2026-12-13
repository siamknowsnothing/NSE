<?php
$serviceOptions = ['House cleaning', 'Office cleaning', 'Industrial cleaning', 'Pest control', 'Other'];
?>
<form class="quote-form" id="contact-form" action="<?= e(base_url('lead-submit.php')) ?>" method="post" novalidate>
  <?= csrf_field() ?>
  <input type="hidden" name="type" value="contact">
  <input type="hidden" name="form_rendered_at" value="<?= time() ?>">
  <input type="hidden" name="redirect_to" value="<?= e($_SERVER['REQUEST_URI'] ?? '/') ?>">
  <div class="quote-form__honeypot" aria-hidden="true">
    <label>Leave this empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
  </div>

  <div class="form-row">
    <label for="contact-name">Name<span class="req">*</span></label>
    <input type="text" id="contact-name" name="name" required>
  </div>
  <div class="form-row">
    <label for="contact-phone">Phone<span class="req">*</span></label>
    <input type="tel" id="contact-phone" name="phone" required>
  </div>
  <div class="form-row">
    <label for="contact-email">Email</label>
    <input type="email" id="contact-email" name="email">
  </div>
  <div class="form-row">
    <label for="contact-service">Service</label>
    <select id="contact-service" name="service">
      <option value="">Choose a service</option>
      <?php foreach ($serviceOptions as $option): ?>
        <option value="<?= e($option) ?>"><?= e($option) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="form-row form-row--full">
    <label for="contact-message">Message</label>
    <textarea id="contact-message" name="message" rows="4"></textarea>
  </div>

  <button type="submit" class="btn btn--primary">Send message</button>
</form>
