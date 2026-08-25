(() => {
  'use strict';

  const body = document.body;
  const header = document.querySelector('[data-header]');
  const navToggle = document.querySelector('.nav-toggle');
  const nav = document.getElementById('site-navigation');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const finishLoading = () => {
    body.classList.remove('is-loading');
    body.classList.add('is-loaded');
  };

  if (document.readyState === 'complete') {
    window.setTimeout(finishLoading, 280);
  } else {
    window.addEventListener('load', () => window.setTimeout(finishLoading, 280), { once: true });
    window.setTimeout(finishLoading, 1800);
  }

  const updateHeader = () => header?.classList.toggle('is-scrolled', window.scrollY > 24);
  updateHeader();
  window.addEventListener('scroll', updateHeader, { passive: true });

  const closeNavigation = () => {
    body.classList.remove('nav-open');
    navToggle?.setAttribute('aria-expanded', 'false');
  };

  navToggle?.addEventListener('click', () => {
    const isOpen = body.classList.toggle('nav-open');
    navToggle.setAttribute('aria-expanded', String(isOpen));
  });

  nav?.addEventListener('click', (event) => {
    if (event.target.closest('a')) closeNavigation();
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && body.classList.contains('nav-open')) {
      closeNavigation();
      navToggle?.focus();
    }
  });

  const reveals = document.querySelectorAll('.reveal');
  if (reducedMotion || !('IntersectionObserver' in window)) {
    reveals.forEach((element) => element.classList.add('is-visible'));
  } else {
    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      });
    }, { rootMargin: '0px 0px -8%', threshold: 0.08 });
    reveals.forEach((element) => revealObserver.observe(element));
  }

  const parallaxElements = document.querySelectorAll('[data-parallax]');
  if (!reducedMotion && parallaxElements.length && window.matchMedia('(min-width: 781px)').matches) {
    let ticking = false;
    const renderParallax = () => {
      const viewport = window.innerHeight;
      parallaxElements.forEach((element) => {
        const rect = element.getBoundingClientRect();
        if (rect.bottom < 0 || rect.top > viewport) return;
        const speed = Number(element.dataset.parallax || 0.08);
        const offset = (rect.top + rect.height / 2 - viewport / 2) * -speed;
        const image = element.querySelector('img') || element;
        image.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0) scale(1.03)`;
      });
      ticking = false;
    };
    window.addEventListener('scroll', () => {
      if (!ticking) {
        window.requestAnimationFrame(renderParallax);
        ticking = true;
      }
    }, { passive: true });
    renderParallax();
  }

  const lightbox = document.querySelector('[data-lightbox-dialog]');
  const lightboxImage = lightbox?.querySelector('[data-lightbox-image]');
  const lightboxCaption = lightbox?.querySelector('[data-lightbox-caption]');
  const lightboxClose = lightbox?.querySelector('[data-lightbox-close]');
  let previousFocus = null;

  const closeLightbox = () => {
    if (!lightbox) return;
    lightbox.hidden = true;
    lightboxImage.removeAttribute('src');
    body.classList.remove('lightbox-open');
    previousFocus?.focus();
  };

  document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-lightbox-src]');
    if (trigger && lightbox) {
      previousFocus = trigger;
      lightboxImage.src = trigger.dataset.lightboxSrc;
      lightboxImage.alt = trigger.dataset.lightboxAlt || '';
      lightboxCaption.textContent = trigger.dataset.lightboxCaption || '';
      lightbox.hidden = false;
      body.classList.add('lightbox-open');
      lightboxClose.focus();
      return;
    }
    if (event.target === lightbox || event.target.closest('[data-lightbox-close]')) closeLightbox();
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && lightbox && !lightbox.hidden) closeLightbox();
  });

  if (!reducedMotion) {
    document.addEventListener('click', (event) => {
      const link = event.target.closest('a');
      if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
      if (link.target === '_blank' || link.hasAttribute('download') || link.href.startsWith('mailto:') || link.href.startsWith('tel:')) return;
      const destination = new URL(link.href, window.location.href);
      if (destination.origin !== window.location.origin || destination.hash || destination.pathname === window.location.pathname) return;
      event.preventDefault();
      body.classList.add('is-leaving');
      window.setTimeout(() => { window.location.href = destination.href; }, 210);
    });
  }
})();
