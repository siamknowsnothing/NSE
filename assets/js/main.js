document.addEventListener('DOMContentLoaded', function () {
  var siteHeader = document.getElementById('siteHeader');
  if (siteHeader) {
    var onScroll = function () {
      siteHeader.classList.toggle('is-scrolled', window.scrollY > 8);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  // Analytics-ready: fire GA4 events for the three actions that matter most (only does
  // anything once gtag() exists, i.e. once a GA4 Measurement ID is set in admin/Settings).
  function trackEvent(name, params) {
    if (typeof window.gtag === 'function') {
      window.gtag('event', name, params || {});
    }
  }
  document.addEventListener('click', function (e) {
    var link = e.target.closest('a[href]');
    if (!link) { return; }
    if (link.href.indexOf('tel:') === 0) {
      trackEvent('call_click', { link_url: link.href });
    } else if (link.href.indexOf('wa.me') !== -1) {
      trackEvent('whatsapp_click', { link_url: link.href });
    }
  });
  document.querySelectorAll('.quote-form, .contact-form').forEach(function (form) {
    form.addEventListener('submit', function () {
      trackEvent('form_submit', { form_id: form.id || form.className });
    });
  });

  var toggle = document.getElementById('navToggle');
  var nav = document.getElementById('siteNav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    nav.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.focus();
      }
    });
  }

  document.querySelectorAll('.submenu-toggle').forEach(function (btn) {
    var li = btn.closest('.has-submenu');
    btn.addEventListener('click', function () {
      var open = li.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    li.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && li.classList.contains('is-open')) {
        li.classList.remove('is-open');
        btn.setAttribute('aria-expanded', 'false');
        btn.focus();
      }
    });
  });

  var galleryDataEl = document.getElementById('workGalleryData');
  var lightbox = document.getElementById('workLightbox');
  if (galleryDataEl && lightbox) {
    var galleryItems = JSON.parse(galleryDataEl.textContent);
    var lightboxImg = lightbox.querySelector('.lightbox__image');
    var lightboxCaption = lightbox.querySelector('.lightbox__caption');
    var currentIndex = 0;
    var lastTrigger = null;

    function showSlide(index) {
      currentIndex = (index + galleryItems.length) % galleryItems.length;
      var item = galleryItems[currentIndex];
      lightboxImg.src = item.src;
      lightboxImg.alt = item.alt;
      lightboxCaption.textContent = item.caption;
    }

    function openLightbox(index, trigger) {
      lastTrigger = trigger || null;
      showSlide(index);
      lightbox.hidden = false;
      document.body.style.overflow = 'hidden';
      lightbox.querySelector('[data-lightbox-close]').focus();
    }

    function closeLightbox() {
      lightbox.hidden = true;
      document.body.style.overflow = '';
      if (lastTrigger) {
        lastTrigger.focus();
      }
    }

    document.querySelectorAll('[data-gallery-index]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        openLightbox(parseInt(btn.getAttribute('data-gallery-index'), 10), btn);
      });
    });

    lightbox.querySelector('[data-lightbox-close]').addEventListener('click', closeLightbox);
    lightbox.querySelector('[data-lightbox-prev]').addEventListener('click', function () {
      showSlide(currentIndex - 1);
    });
    lightbox.querySelector('[data-lightbox-next]').addEventListener('click', function () {
      showSlide(currentIndex + 1);
    });
    lightbox.addEventListener('click', function (e) {
      if (e.target === lightbox) {
        closeLightbox();
      }
    });
    document.addEventListener('keydown', function (e) {
      if (lightbox.hidden) {
        return;
      }
      if (e.key === 'Escape') {
        closeLightbox();
      } else if (e.key === 'ArrowLeft') {
        showSlide(currentIndex - 1);
      } else if (e.key === 'ArrowRight') {
        showSlide(currentIndex + 1);
      }
    });
  }

  var clientsGrid = document.getElementById('clientsGrid');
  var showAllBtn = document.getElementById('showAllClientsBtn');
  if (showAllBtn && clientsGrid) {
    showAllBtn.addEventListener('click', function () {
      clientsGrid.classList.add('show-all');
      showAllBtn.hidden = true;
    });
  }
  var clientSearch = document.getElementById('clientSearch');
  if (clientSearch && clientsGrid) {
    var clientCards = clientsGrid.querySelectorAll('.client-card');
    clientSearch.addEventListener('input', function () {
      var query = clientSearch.value.trim().toLowerCase();
      if (query === '') {
        clientsGrid.classList.remove('filtering');
        clientCards.forEach(function (card) { card.classList.remove('client-card--match'); });
        return;
      }
      clientsGrid.classList.add('filtering');
      clientCards.forEach(function (card) {
        var match = (card.getAttribute('data-client-name') || '').indexOf(query) !== -1;
        card.classList.toggle('client-card--match', match);
      });
    });
  }

  // ---- Hero video (§4 of HOMEPAGE-REDESIGN.md): poster always shows first. Runs
  // independently of the decorative-motion gate below, since a visible pause/play
  // control and tap-to-play must work even under prefers-reduced-motion. The desktop
  // swoosh hero (#heroVideo) and the mobile curved-frame hero (#heroVideoMobile) are
  // two separate <video> elements (only one is ever visible at a time, per CSS), each
  // wired up the same way.
  document.querySelectorAll('#heroVideo, #heroVideoMobile').forEach(function (heroVideo) {
    var frame = heroVideo.closest('.hero__video-wrap, .hero__media-mobile-frame');
    var toggleBtn = frame ? frame.querySelector('.hero__video-toggle') : null;
    var tapBtn = frame ? frame.querySelector('.hero__video-tap') : null;
    var sourcesLoaded = false;
    var userPaused = false;

    function loadSources() {
      if (sourcesLoaded) { return; }
      sourcesLoaded = true;
      heroVideo.querySelectorAll('source[data-src]').forEach(function (src) {
        src.src = src.getAttribute('data-src');
      });
      heroVideo.load();
    }

    function connectionAllowsAutoplay() {
      var conn = navigator.connection || navigator.webkitConnection || navigator.mozConnection;
      if (conn) {
        if (conn.saveData) { return false; }
        if (conn.effectiveType && /2g/.test(conn.effectiveType)) { return false; }
      }
      return true;
    }

    function setPlayingUI(playing) {
      if (toggleBtn) {
        toggleBtn.setAttribute('aria-label', playing ? 'Pause video' : 'Play video');
        toggleBtn.innerHTML = playing
          ? '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14"></rect><rect x="14" y="5" width="4" height="14"></rect></svg>'
          : '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"></path></svg>';
      }
      if (tapBtn) { tapBtn.hidden = playing; }
    }
    setPlayingUI(false);

    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var isMobile = window.matchMedia('(max-width: 767px)').matches;
    var canAutoplay = !reducedMotion && !isMobile && connectionAllowsAutoplay();

    if ('IntersectionObserver' in window) {
      var videoObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) { return; }
          videoObserver.unobserve(entry.target);
          loadSources();
          if (canAutoplay && !userPaused) {
            heroVideo.play().then(function () { setPlayingUI(true); }).catch(function () { setPlayingUI(false); });
          }
        });
      }, { threshold: 0.25 });
      videoObserver.observe(heroVideo);
    }

    function playVideo() {
      loadSources();
      userPaused = false;
      heroVideo.play().then(function () { setPlayingUI(true); }).catch(function () { setPlayingUI(false); });
    }
    function pauseVideo() {
      userPaused = true;
      heroVideo.pause();
      setPlayingUI(false);
    }
    if (toggleBtn) {
      toggleBtn.addEventListener('click', function () {
        if (heroVideo.paused) { playVideo(); } else { pauseVideo(); }
      });
    }
    if (tapBtn) {
      tapBtn.addEventListener('click', playVideo);
    }
  });

  // ---- "Our work" gallery video tile: lazy-loaded, plays only while in view. ----
  var tileVideo = document.querySelector('[data-work-tile-video]');
  if (tileVideo && 'IntersectionObserver' in window) {
    var tileReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var tileConn = navigator.connection || navigator.webkitConnection || navigator.mozConnection;
    var tileSaveData = !!(tileConn && (tileConn.saveData || (tileConn.effectiveType && /2g/.test(tileConn.effectiveType))));
    if (!tileReducedMotion && !tileSaveData) {
      var tileLoaded = false;
      var tileObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            if (!tileLoaded) {
              tileLoaded = true;
              tileVideo.src = tileVideo.getAttribute('data-src-webm');
              var mp4 = document.createElement('source');
              mp4.src = tileVideo.getAttribute('data-src-mp4');
              mp4.type = 'video/mp4';
              tileVideo.appendChild(mp4);
              tileVideo.muted = true;
              tileVideo.playsInline = true;
              tileVideo.loop = true;
            }
            tileVideo.play().catch(function () {});
          } else if (tileLoaded) {
            tileVideo.pause();
          }
        });
      }, { threshold: 0.4 });
      tileObserver.observe(tileVideo);
    }
  }

  if (!document.documentElement.classList.contains('js')) {
    // header.php's inline script decided against motion (reduced-motion, or no
    // IntersectionObserver): leave every element in its plain, visible-by-default state.
    return;
  }

  // Count-up stats: the real number is already in the markup (visible with no JS); this
  // only replaces it with an animated count from 0 while motion is active.
  var statEls = document.querySelectorAll('.profile-stat[data-count-to]');
  if (statEls.length) {
    var statObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) { return; }
        statObserver.unobserve(entry.target);
        var target = parseInt(entry.target.getAttribute('data-count-to'), 10) || 0;
        var numEl = entry.target.querySelector('strong');
        var start = null;
        var duration = 900;
        function step(ts) {
          if (start === null) { start = ts; }
          var progress = Math.min((ts - start) / duration, 1);
          numEl.textContent = Math.round(progress * target).toString();
          if (progress < 1) { requestAnimationFrame(step); }
        }
        requestAnimationFrame(step);
      });
    }, { threshold: 0.4 });
    statEls.forEach(function (el) { statObserver.observe(el); });
  }

  // Floating WhatsApp/Call circles (desktop, §L): hidden while the hero/page-hero is
  // in view, shown once the visitor scrolls past it. The default CSS state (no .js,
  // which also covers prefers-reduced-motion since header.php never adds .js there)
  // is always visible, so this only ever hides-then-reveals, never hides for good.
  var floatingActions = document.querySelector('.floating-actions');
  var heroSection = document.querySelector('.hero, .page-hero');
  if (floatingActions) {
    if (heroSection && 'IntersectionObserver' in window) {
      var heroObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          floatingActions.classList.toggle('is-visible', !entry.isIntersecting);
        });
      }, { threshold: 0, rootMargin: '-80px 0px 0px 0px' });
      heroObserver.observe(heroSection);
    } else {
      floatingActions.classList.add('is-visible');
    }
  }

  // .hero__media is excluded: it holds the LCP hero image/video, and fading it in from
  // opacity:0 would delay when the browser can count it as painted. .hero__copy has its
  // own dedicated CSS entrance (eyebrow -> H1 -> text -> buttons stagger, see style.css)
  // instead of the generic scroll-reveal, since it's always in view on first paint.
  var revealTargets = document.querySelectorAll(
    '.section > .container > *, .page-hero .container > *'
  );
  if (revealTargets.length === 0) {
    return;
  }
  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-revealed');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
  revealTargets.forEach(function (el) {
    // Already in the viewport on load: mark it revealed immediately, with no
    // opacity:0 starting frame, instead of waiting for the observer's first tick.
    var rect = el.getBoundingClientRect();
    var alreadyVisible = rect.top < window.innerHeight && rect.bottom > 0;
    el.classList.add('reveal-on-scroll');
    if (alreadyVisible) {
      el.classList.add('is-revealed');
    } else {
      observer.observe(el);
    }
  });
});
