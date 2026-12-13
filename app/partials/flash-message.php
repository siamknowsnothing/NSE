<?php
$lead = $_GET['lead'] ?? '';
if ($lead === 'sent'): ?>
  <div class="flash flash--success" role="status">
    <p>Thanks — we've got your request. Our team will get back to you shortly.</p>
    <a class="btn btn--whatsapp btn--small" href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener">Message us on WhatsApp now</a>
  </div>
<?php elseif ($lead === 'invalid'): ?>
  <div class="flash flash--error" role="alert"><p>Please fill in your name and phone number and try again.</p></div>
<?php elseif ($lead === 'ratelimited'): ?>
  <div class="flash flash--error" role="alert"><p>Please wait a little before sending another request, or message us directly on WhatsApp.</p></div>
<?php endif; ?>
