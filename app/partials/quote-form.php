<?php
/** @var string $formId unique id so a page can have more than one instance */
/** @var string $defaultService optional preselected service name, e.g. a treatment name */
$formId = $formId ?? 'quote-form';
$defaultService = $defaultService ?? '';
$serviceOptions = ['Pest control', 'Termite treatment', 'Factory/industrial cleaning', 'Office cleaning', 'Home cleaning', 'Water tank cleaning', 'Carpet & sofa cleaning', 'Other'];
?>
<form class="quote-form" id="<?= e($formId) ?>" action="<?= e(base_url('lead-submit.php')) ?>" method="post" novalidate>
  <?= csrf_field() ?>
  <input type="hidden" name="type" value="quote">
  <input type="hidden" name="form_rendered_at" value="<?= time() ?>">
  <input type="hidden" name="redirect_to" value="<?= e($_SERVER['REQUEST_URI'] ?? '/') ?>">
  <div class="quote-form__honeypot" aria-hidden="true">
    <label>Leave this empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
  </div>

  <div class="form-row">
    <label for="<?= e($formId) ?>-name">Name<span class="req">*</span></label>
    <input type="text" id="<?= e($formId) ?>-name" name="name" required>
  </div>
  <div class="form-row">
    <label for="<?= e($formId) ?>-phone">Phone<span class="req">*</span></label>
    <input type="tel" id="<?= e($formId) ?>-phone" name="phone" required>
  </div>
  <div class="form-row">
    <label for="<?= e($formId) ?>-service">Service<span class="req">*</span></label>
    <select id="<?= e($formId) ?>-service" name="service" required>
      <option value="">Choose a service</option>
      <?php foreach ($serviceOptions as $option): ?>
        <option value="<?= e($option) ?>" <?= $option === $defaultService ? 'selected' : '' ?>><?= e($option) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="form-row">
    <label for="<?= e($formId) ?>-date">Preferred date (optional)</label>
    <input type="date" id="<?= e($formId) ?>-date" name="preferred_date">
  </div>
  <div class="form-row">
    <label for="<?= e($formId) ?>-time">Preferred time</label>
    <input type="time" id="<?= e($formId) ?>-time" name="preferred_time">
  </div>

  <button type="submit" class="btn btn--primary">Book now</button>
</form>
