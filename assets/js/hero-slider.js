/* ============================================
   HERO ANIMATIONS (Fixed Image - No Slider)
   ============================================ */

(function() {
  'use strict';

  // Animate hero elements on load
  function animateHero() {
    const eyebrow = document.getElementById('heroEyebrow');
    const title = document.getElementById('heroTitle');
    const subtitle = document.getElementById('heroSubtitle');
    const live = document.getElementById('heroLive');
    const portals = document.getElementById('heroPortals');
    const scroll = document.getElementById('heroScroll');

    const delays = [0, 200, 400, 600, 800, 1200];
    const elements = [eyebrow, title, subtitle, live, portals, scroll];

    elements.forEach((el, i) => {
      if (!el) return;
      setTimeout(() => {
        el.style.transition = 'opacity 0.8s cubic-bezier(0.22, 1, 0.36, 1), transform 0.8s cubic-bezier(0.22, 1, 0.36, 1)';
        el.style.opacity = '1';
        el.style.transform = 'translateY(0)';
      }, delays[i]);
    });

    // Animate title lines
    if (title) {
      const lines = title.querySelectorAll('.line-inner');
      lines.forEach((line, i) => {
        setTimeout(() => {
          line.style.transition = 'transform 1s cubic-bezier(0.22, 1, 0.36, 1)';
          line.style.transform = 'translateY(0)';
        }, 300 + (i * 150));
      });
    }
  }

  // Init when DOM ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', animateHero);
  } else {
    animateHero();
  }
})();
