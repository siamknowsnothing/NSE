<?php /** @var string $whatsappSuffix optional treatment/service name to prefill WhatsApp text */ $whatsappSuffix = $whatsappSuffix ?? ''; ?>
<div class="floating-actions" aria-label="Quick contact">
  <a class="floating-actions__btn floating-actions__btn--whatsapp" href="<?= e(whatsapp_url($whatsappSuffix)) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
    <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.7-.8-2-.9-.3-.1-.5-.1-.7.1-.2.3-.7.9-.9 1-.2.2-.3.2-.6.1-1.6-.8-2.7-1.4-3.8-3.3-.1-.2 0-.4.1-.5.3-.3.6-.7.8-.9.2-.2.1-.4 0-.6-.1-.2-.7-1.7-1-2.3-.2-.6-.4-.5-.6-.5h-.5c-.2 0-.5.1-.7.3-.2.3-.9 1-.9 2.3 0 1.4 1 2.8 1.1 3 .1.2 1.9 3 4.7 4.1 2.3.9 2.8.7 3.3.6.5-.1 1.7-.7 1.9-1.4.2-.6.2-1.2.2-1.3 0-.1-.1-.2-.4-.3z"/><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l4.9-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2z"/></svg>
  </a>
  <a class="floating-actions__btn floating-actions__btn--call" href="<?= e(tel_url()) ?>" aria-label="Call us">
    <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8c1.4 2.7 3.6 4.9 6.4 6.4l2.1-2.1c.3-.3.7-.4 1.1-.2 1.2.5 2.5.8 3.9.9.6 0 1 .5 1 1V20.5c0 .6-.5 1-1 1C10.5 21.5 2.5 13.5 2.5 3.5c0-.6.5-1 1-1H6.5c.6 0 1 .4 1 1 .1 1.4.4 2.7.9 3.9.1.4 0 .8-.2 1.1l-2.1 2.2z"/></svg>
  </a>
</div>

<div class="mobile-contact-bar" aria-label="Quick contact">
  <a class="mobile-contact-bar__btn mobile-contact-bar__btn--call" href="<?= e(tel_url()) ?>">
    <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8c1.4 2.7 3.6 4.9 6.4 6.4l2.1-2.1c.3-.3.7-.4 1.1-.2 1.2.5 2.5.8 3.9.9.6 0 1 .5 1 1V20.5c0 .6-.5 1-1 1C10.5 21.5 2.5 13.5 2.5 3.5c0-.6.5-1 1-1H6.5c.6 0 1 .4 1 1 .1 1.4.4 2.7.9 3.9.1.4 0 .8-.2 1.1l-2.1 2.2z"/></svg>
    Call
  </a>
  <a class="mobile-contact-bar__btn mobile-contact-bar__btn--whatsapp" href="<?= e(whatsapp_url($whatsappSuffix)) ?>" target="_blank" rel="noopener">
    <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.7-.8-2-.9-.3-.1-.5-.1-.7.1-.2.3-.7.9-.9 1-.2.2-.3.2-.6.1-1.6-.8-2.7-1.4-3.8-3.3-.1-.2 0-.4.1-.5.3-.3.6-.7.8-.9.2-.2.1-.4 0-.6-.1-.2-.7-1.7-1-2.3-.2-.6-.4-.5-.6-.5h-.5c-.2 0-.5.1-.7.3-.2.3-.9 1-.9 2.3 0 1.4 1 2.8 1.1 3 .1.2 1.9 3 4.7 4.1 2.3.9 2.8.7 3.3.6.5-.1 1.7-.7 1.9-1.4.2-.6.2-1.2.2-1.3 0-.1-.1-.2-.4-.3z"/><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l4.9-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2z"/></svg>
    WhatsApp
  </a>
</div>
