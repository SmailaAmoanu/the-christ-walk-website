document.addEventListener('DOMContentLoaded', () => {
  const body = document.body;
  const mobileToggle = document.querySelector('[data-mobile-toggle]');
  const mobilePanel = document.querySelector('[data-mobile-panel]');

  if (mobileToggle && mobilePanel) {
    const closeMenu = () => {
      mobilePanel.classList.remove('open');
      body.classList.remove('menu-open');
      mobileToggle.setAttribute('aria-expanded', 'false');
      mobileToggle.setAttribute('aria-label', 'Open menu');
    };

    const openMenu = () => {
      mobilePanel.classList.add('open');
      body.classList.add('menu-open');
      mobileToggle.setAttribute('aria-expanded', 'true');
      mobileToggle.setAttribute('aria-label', 'Close menu');
    };

    mobileToggle.addEventListener('click', () => {
      const isOpen = mobilePanel.classList.contains('open');
      if (isOpen) {
        closeMenu();
      } else {
        openMenu();
      }
    });

    document.addEventListener('click', (event) => {
      const clickedInsideMenu = mobilePanel.contains(event.target);
      const clickedToggle = mobileToggle.contains(event.target);
      if (!clickedInsideMenu && !clickedToggle) {
        closeMenu();
      }
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        closeMenu();
      }
    });

    mobilePanel.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        closeMenu();
      });
    });
  }

  const header = document.querySelector('.site-header');
  const syncHeader = () => {
    if (!header) return;
    header.classList.toggle('is-scrolled', window.scrollY > 12);
  };
  syncHeader();
  window.addEventListener('scroll', syncHeader, { passive: true });

  const revealItems = document.querySelectorAll('.reveal-up');
  const io = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        io.unobserve(entry.target);
      }
    });
  }, { threshold: 0.14 });
  revealItems.forEach((item) => io.observe(item));

  const heroStage = document.querySelector('.hero-stage-image');
  if (heroStage) {
    window.addEventListener('scroll', () => {
      const y = Math.min(window.scrollY * 0.04, 18);
      heroStage.style.transform = `scale(1.02) translateY(${y}px)`;
    }, { passive: true });
  }


  const heroSlider = document.querySelector('[data-hero-slider]');
  if (heroSlider) {
    const slides = Array.from(heroSlider.querySelectorAll('[data-hero-slide]'));
    const dots = Array.from(heroSlider.querySelectorAll('[data-hero-dot]'));
    const prevBtn = heroSlider.querySelector('[data-hero-prev]');
    const nextBtn = heroSlider.querySelector('[data-hero-next]');
    let activeIndex = slides.findIndex((slide) => slide.classList.contains('is-active'));
    if (activeIndex < 0) activeIndex = 0;
    let sliderTimer = null;

    const showSlide = (index) => {
      slides.forEach((slide, i) => {
        slide.classList.toggle('is-active', i === index);
      });
      dots.forEach((dot, i) => {
        dot.classList.toggle('is-active', i === index);
        dot.setAttribute('aria-pressed', i === index ? 'true' : 'false');
      });
      activeIndex = index;
    };

    const nextSlide = () => {
      showSlide((activeIndex + 1) % slides.length);
    };

    const prevSlide = () => {
      showSlide((activeIndex - 1 + slides.length) % slides.length);
    };

    const restartSlider = () => {
      if (sliderTimer) window.clearInterval(sliderTimer);
      sliderTimer = window.setInterval(nextSlide, 5000);
    };

    prevBtn?.addEventListener('click', () => {
      prevSlide();
      restartSlider();
    });

    nextBtn?.addEventListener('click', () => {
      nextSlide();
      restartSlider();
    });

    dots.forEach((dot, index) => {
      dot.addEventListener('click', () => {
        showSlide(index);
        restartSlider();
      });
    });

    heroSlider.addEventListener('mouseenter', () => {
      if (sliderTimer) window.clearInterval(sliderTimer);
    });

    heroSlider.addEventListener('mouseleave', () => {
      restartSlider();
    });

    showSlide(activeIndex);
    restartSlider();
  }

  const searchInput = document.querySelector('[data-answer-search]');
  const cards = Array.from(document.querySelectorAll('[data-answer-card]'));
  const emptyState = document.querySelector('[data-empty-state]');
  const filterButtons = document.querySelectorAll('[data-filter]');
  let activeFilter = 'all';

  const applyFilters = () => {
    const term = (searchInput?.value || '').trim().toLowerCase();
    let visibleCount = 0;
    cards.forEach((card) => {
      const category = card.dataset.category || '';
      const searchHaystack = card.dataset.search || '';
      const categoryMatch = activeFilter === 'all' || category === activeFilter;
      const termMatch = term === '' || searchHaystack.includes(term);
      const show = categoryMatch && termMatch;
      card.hidden = !show;
      if (show) visibleCount += 1;
    });
    if (emptyState) {
      emptyState.hidden = visibleCount !== 0;
    }
  };

  if (searchInput) {
    searchInput.addEventListener('input', applyFilters);
  }

  filterButtons.forEach((button) => {
    button.addEventListener('click', () => {
      filterButtons.forEach((item) => item.classList.remove('active'));
      button.classList.add('active');
      activeFilter = button.dataset.filter || 'all';
      applyFilters();
    });
  });

  applyFilters();



  const liveSearchGroups = Array.from(document.querySelectorAll('.live-search-shell')).map((shell) => ({
    shell,
    input: shell.querySelector('[data-live-search-input]'),
    results: shell.querySelector('[data-live-search-results]')
  })).filter((group) => group.input && group.results);

  liveSearchGroups.forEach((group) => {
    let liveSearchTimer = null;
    const endpoint = group.input.dataset.liveEndpoint || 'actions/live_search.php';
    const scope = group.input.dataset.liveScope || 'all';

    const closeLiveSearch = () => {
      group.results.hidden = true;
      group.results.innerHTML = '';
    };

    const renderLiveSearchItems = (items) => {
      if (!items.length) {
        group.results.innerHTML = '<div class="live-search-empty">No matching results yet. Try a different word.</div>';
        group.results.hidden = false;
        return;
      }

      group.results.innerHTML = items.map((item) => `
        <a class="live-search-item" href="${item.url}">
          <div class="live-search-item-top">
            <strong>${item.title}</strong>
            <span>${item.type}</span>
          </div>
          <p>${item.text || item.meta || ''}</p>
        </a>
      `).join('');
      group.results.hidden = false;
    };

    closeLiveSearch();

    group.input.addEventListener('input', () => {
      const query = group.input.value.trim();
      window.clearTimeout(liveSearchTimer);

      if (query.length < 2) {
        closeLiveSearch();
        return;
      }

      liveSearchTimer = window.setTimeout(() => {
        const url = `${endpoint}?q=${encodeURIComponent(query)}&scope=${encodeURIComponent(scope)}`;
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
          .then((response) => response.json())
          .then((data) => {
            renderLiveSearchItems(Array.isArray(data.items) ? data.items : []);
          })
          .catch(() => {
            group.results.innerHTML = '<div class="live-search-empty">Search could not load right now. Please try again.</div>';
            group.results.hidden = false;
          });
      }, 180);
    });

    group.input.addEventListener('focus', () => {
      if (group.input.value.trim().length >= 2 && group.results.innerHTML.trim() !== '') {
        group.results.hidden = false;
      }
    });

    document.addEventListener('click', (event) => {
      if (!group.shell.contains(event.target)) {
        closeLiveSearch();
      }
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        closeLiveSearch();
      }
    });
  });

  const cookieBanner = document.querySelector('[data-cookie-consent]');
  if (cookieBanner) {
    const acceptBtn = cookieBanner.querySelector('[data-cookie-accept]');
    const dismissBtn = cookieBanner.querySelector('[data-cookie-dismiss]');
    const key = 'cw_cookie_choice';
    const saved = window.localStorage.getItem(key);

    if (!saved) {
      cookieBanner.hidden = false;
      window.setTimeout(() => cookieBanner.classList.add('is-visible'), 40);
    }

    const closeBanner = (value) => {
      window.localStorage.setItem(key, value);
      cookieBanner.classList.remove('is-visible');
      window.setTimeout(() => { cookieBanner.hidden = true; }, 220);
    };

    acceptBtn?.addEventListener('click', () => closeBanner('accepted'));
    dismissBtn?.addEventListener('click', () => closeBanner('dismissed'));
  }

  const successDialog = document.querySelector('[data-success-redirect]');
  if (successDialog) {
    const counter = successDialog.querySelector('[data-success-counter]');
    const target = successDialog.dataset.successRedirect || '/';
    let seconds = parseInt(successDialog.dataset.successSeconds || '4', 10);
    if (counter) {
      counter.textContent = String(seconds);
    }
    const timer = window.setInterval(() => {
      seconds -= 1;
      if (counter && seconds >= 0) {
        counter.textContent = String(seconds);
      }
      if (seconds <= 0) {
        window.clearInterval(timer);
        window.location.href = target;
      }
    }, 1000);
  }
});
