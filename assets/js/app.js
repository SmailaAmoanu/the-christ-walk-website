// ============================================
// THE CHRIST WALK — SANCTUARY APP (No GSAP Fallback)
// Works with or without GSAP loaded
// ============================================

document.addEventListener('DOMContentLoaded', function() {
  initLoader();
});

function initLoader() {
  const loader = document.getElementById('loader');
  const loaderParticles = document.getElementById('loaderParticles');

  // Only show loader on FIRST visit per session
  // After first load, skip loader entirely for all subsequent page clicks
  if (!loader || sessionStorage.getItem('cw_loaded')) {
    // Hide loader immediately if it exists
    if (loader) { loader.style.display = 'none'; }
    initPage();
    return;
  }

  // Mark as loaded for this session
  sessionStorage.setItem('cw_loaded', 'true');

  // Create loader particles
  if (loaderParticles) {
    for (let i = 0; i < 30; i++) {
      const p = document.createElement('div');
      p.className = 'loader-particle';
      p.style.left = Math.random() * 100 + '%';
      p.style.top = Math.random() * 100 + '%';
      p.style.animationDelay = Math.random() * 2 + 's';
      loaderParticles.appendChild(p);
    }
  }

  // If GSAP is available, use it for fancy animation
  if (typeof gsap !== 'undefined' && typeof gsap.timeline === 'function') {
    const loaderTl = gsap.timeline();
    loaderTl
      .to('.loader-particle', { opacity: 0.6, duration: 1, stagger: 0.03, ease: 'power2.out' })
      .from('.loader-cross', { scale: 0, rotation: -180, duration: 1.5, ease: 'power4.out' }, '-=0.5')
      .to('.loader-text', { opacity: 1, y: 0, duration: 1, ease: 'power3.out' }, '-=0.8')
      .to('.loader-sub', { opacity: 1, y: 0, duration: 0.8, ease: 'power3.out' }, '-=0.5')
      .to('.loader-particle', { opacity: 0, duration: 0.5 }, '+=0.5')
      .to(loader, { opacity: 0, duration: 0.8, ease: 'power2.inOut' })
      .set(loader, { display: 'none' })
      .add(() => initPage(), '-=0.3');
  } else {
    // NO GSAP: Simple CSS fade out after 2 seconds
    setTimeout(function() {
      loader.style.transition = 'opacity 0.8s ease';
      loader.style.opacity = '0';
      setTimeout(function() {
        loader.style.display = 'none';
        initPage();
      }, 800);
    }, 2000);
  }
}

function initPage() {
  const header = document.getElementById('siteHeader');
  if (header) header.classList.add('is-visible');

  // Show hero content
  const heroEyebrow = document.getElementById('heroEyebrow');
  const heroSubtitle = document.getElementById('heroSubtitle');
  const heroLive = document.getElementById('heroLive');
  const heroPortals = document.getElementById('heroPortals');
  const heroScroll = document.getElementById('heroScroll');
  const headerBrand = document.getElementById('headerBrand');

  if (heroEyebrow) { heroEyebrow.style.transition = 'opacity 1s ease'; heroEyebrow.style.opacity = '1'; }
  if (heroSubtitle) { heroSubtitle.style.transition = 'opacity 1s ease, transform 1s ease'; heroSubtitle.style.opacity = '1'; heroSubtitle.style.transform = 'translateY(0)'; }
  if (heroLive) { heroLive.style.transition = 'opacity 0.8s ease'; heroLive.style.opacity = '1'; }
  if (heroPortals) { heroPortals.style.transition = 'opacity 1s ease, transform 1s ease'; heroPortals.style.opacity = '1'; heroPortals.style.transform = 'translateY(0)'; }
  if (heroScroll) { heroScroll.style.transition = 'opacity 0.8s ease'; heroScroll.style.opacity = '1'; }
  if (headerBrand) { headerBrand.style.transition = 'opacity 0.8s ease, transform 0.8s ease'; headerBrand.style.opacity = '1'; headerBrand.style.transform = 'translateY(0)'; }

  // Animate hero title lines
  document.querySelectorAll('.hero-title .line-inner').forEach(function(line, i) {
    setTimeout(function() {
      line.style.transition = 'transform 1.2s cubic-bezier(0.22, 1, 0.36, 1)';
      line.style.transform = 'translateY(0)';
    }, 300 + (i * 150));
  });

  // Animate nav links
  document.querySelectorAll('.main-nav a').forEach(function(link, i) {
    setTimeout(function() {
      link.style.transition = 'opacity 0.6s ease, transform 0.6s ease, color 0.3s ease';
      link.style.opacity = '1';
      link.style.transform = 'translateY(0)';
    }, 700 + (i * 80));
  });

  initHeroParticles();
  initScrollReveals();
  initReadingProgress();
  initHeaderScroll();
  initMobileMenu();
  initAnswerSearch();
  initDarkMode();
  initCookieConsent();
  initCounters();
  initStars();
  initCardTilt();
  initBackToTop();
  initSmoothScroll();
  initArticleNav();
  initLiveSearch();
  initPremiumPagePolish();
}

function initHeroParticles() {
  const container = document.getElementById('heroParticles');
  if (!container) return;
  for (let i = 0; i < 50; i++) {
    const p = document.createElement('div');
    p.className = 'hero-particle';
    p.style.left = Math.random() * 100 + '%';
    p.style.top = Math.random() * 100 + '%';
    container.appendChild(p);

    // Simple CSS animation fallback
    p.style.animation = 'float-up ' + (3 + Math.random() * 4) + 's linear infinite';
    p.style.animationDelay = Math.random() * 5 + 's';
  }
}

function initScrollReveals() {
  // Use IntersectionObserver for scroll reveals (no GSAP needed)
  const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };

  const revealObserver = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting) {
        entry.target.style.transition = 'opacity 1s cubic-bezier(0.22, 1, 0.36, 1), transform 1s cubic-bezier(0.22, 1, 0.36, 1)';
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0) translateX(0) scale(1)';
        revealObserver.unobserve(entry.target);
      }
    });
  }, observerOptions);

  document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale').forEach(function(el) {
    revealObserver.observe(el);
  });

  // Stagger items
  const staggerObserver = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting) {
        const items = entry.target.querySelectorAll('.stagger-item');
        items.forEach(function(item, i) {
          setTimeout(function() {
            item.style.transition = 'opacity 0.8s cubic-bezier(0.22, 1, 0.36, 1), transform 0.8s cubic-bezier(0.22, 1, 0.36, 1)';
            item.style.opacity = '1';
            item.style.transform = 'translateY(0)';
          }, i * 120);
        });
        staggerObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('#pillarsGrid, #answersGrid, #devotionalsGrid, #youthGrid').forEach(function(grid) {
    staggerObserver.observe(grid);
  });

  // Handle reveal-up elements (public pages)
  document.querySelectorAll('.reveal-up').forEach(function(el) {
    el.style.transition = 'opacity 0.8s cubic-bezier(0.22, 1, 0.36, 1), transform 0.8s cubic-bezier(0.22, 1, 0.36, 1)';
    const revealUpObserver = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
          revealUpObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });
    revealUpObserver.observe(el);
  });
}

function initReadingProgress() {
  const progressBar = document.getElementById('readingProgress');
  if (!progressBar) return;
  window.addEventListener('scroll', function() {
    const scrollTop = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    progressBar.style.width = docHeight > 0 ? (scrollTop / docHeight) * 100 + '%' : '0%';
  }, { passive: true });
}

function initHeaderScroll() {
  const header = document.getElementById('siteHeader');
  if (!header) return;
  window.addEventListener('scroll', function() {
    header.classList.toggle('is-scrolled', window.scrollY > 50);
  }, { passive: true });
}

function initMobileMenu() {
  const mobileToggle = document.getElementById('mobileToggle');
  const mobilePanel = document.getElementById('mobilePanel');
  if (!mobileToggle || !mobilePanel) return;
  function setMobileMenu(open) {
    mobilePanel.classList.toggle('open', open);
    mobileToggle.setAttribute('aria-expanded', open);
    document.body.classList.toggle('menu-open', open);
  }

  mobileToggle.addEventListener('click', function() {
    setMobileMenu(!mobilePanel.classList.contains('open'));
  });

  mobilePanel.querySelectorAll('a').forEach(function(link) {
    link.addEventListener('click', function() { setMobileMenu(false); });
  });
}


function initAnswerSearch() {
  const searchInput = document.getElementById('answerSearch');
  const answerCards = document.querySelectorAll('.answer-card');
  const filterPills = document.querySelectorAll('.filter-pill');
  const emptyState = document.querySelector('[data-empty-state]');
  let activeFilter = 'all';
  const activePill = document.querySelector('.filter-pill.active');
  if (activePill) activeFilter = activePill.dataset.filter || 'all';

  function applyFilters() {
    const term = (searchInput && searchInput.value || '').trim().toLowerCase();
    let visibleCount = 0;
    answerCards.forEach(function(card) {
      const category = card.dataset.category || '';
      const searchData = card.dataset.search || '';
      const categoryMatch = activeFilter === 'all' || category === activeFilter;
      const termMatch = term === '' || searchData.includes(term);
      const visible = categoryMatch && termMatch;
      card.style.display = visible ? 'block' : 'none';
      if (visible) visibleCount++;
    });
    if (emptyState) emptyState.hidden = visibleCount > 0;
  }

  if (searchInput) searchInput.addEventListener('input', applyFilters);
  filterPills.forEach(function(pill) {
    pill.addEventListener('click', function() {
      filterPills.forEach(function(p) { p.classList.remove('active'); });
      pill.classList.add('active');
      activeFilter = pill.dataset.filter || 'all';
      applyFilters();
    });
  });

  applyFilters();
}

function initDarkMode() {
  const themeToggle = document.getElementById('themeToggle');
  if (!themeToggle) return;
  if (localStorage.getItem('cw_theme') === 'dark') {
    document.documentElement.setAttribute('data-theme', 'dark');
  }
  themeToggle.addEventListener('click', function() {
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    if (isDark) {
      document.documentElement.removeAttribute('data-theme');
      localStorage.setItem('cw_theme', 'light');
    } else {
      document.documentElement.setAttribute('data-theme', 'dark');
      localStorage.setItem('cw_theme', 'dark');
    }
  });
}

function initCookieConsent() {
  const cookieConsent = document.getElementById('cookieConsent');
  if (!cookieConsent) return;
  if (!localStorage.getItem('cw_cookie_choice')) {
    cookieConsent.hidden = false;
    setTimeout(function() { cookieConsent.classList.add('is-visible'); }, 100);
  }
}

function acceptCookie() {
  localStorage.setItem('cw_cookie_choice', 'accepted');
  var cookieConsent = document.getElementById('cookieConsent');
  if (cookieConsent) {
    cookieConsent.classList.remove('is-visible');
    setTimeout(function() { cookieConsent.hidden = true; }, 500);
  }
}

function dismissCookie() {
  localStorage.setItem('cw_cookie_choice', 'dismissed');
  var cookieConsent = document.getElementById('cookieConsent');
  if (cookieConsent) {
    cookieConsent.classList.remove('is-visible');
    setTimeout(function() { cookieConsent.hidden = true; }, 500);
  }
}

function initCounters() {
  document.querySelectorAll('[data-count]').forEach(function(counter) {
    const target = parseInt(counter.dataset.count);
    if (!target) return;

    const countObserver = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          const start = performance.now();
          function update(currentTime) {
            const elapsed = currentTime - start;
            const progress = Math.min(elapsed / 2000, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            counter.textContent = Math.floor(eased * target).toLocaleString();
            if (progress < 1) requestAnimationFrame(update);
          }
          requestAnimationFrame(update);
          countObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    countObserver.observe(counter);
  });
}

function initStars() {
  const starfield = document.getElementById('starfield');
  if (!starfield) return;
  for (let i = 0; i < 60; i++) {
    const star = document.createElement('div');
    star.className = 'star';
    star.style.left = Math.random() * 100 + '%';
    star.style.top = Math.random() * 100 + '%';
    star.style.animationDelay = Math.random() * 3 + 's';
    star.style.animationDuration = (2 + Math.random() * 3) + 's';
    starfield.appendChild(star);
  }
}

function initCardTilt() {
  document.querySelectorAll('.portal, .pillar-card, .answer-card, .devotional-card').forEach(function(card) {
    card.addEventListener('mousemove', function(e) {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      const centerX = rect.width / 2;
      const centerY = rect.height / 2;
      card.style.transform = 'perspective(1000px) rotateX(' + ((y - centerY) / 25) + 'deg) rotateY(' + ((centerX - x) / 25) + 'deg) translateY(-4px)';
    });
    card.addEventListener('mouseleave', function() { card.style.transform = ''; });
  });
}

function initBackToTop() {
  // Create back-to-top button if it doesn't exist
  let backToTop = document.getElementById('backToTop');
  if (!backToTop) {
    backToTop = document.createElement('button');
    backToTop.id = 'backToTop';
    backToTop.className = 'back-to-top';
    backToTop.setAttribute('aria-label', 'Back to top');
    backToTop.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 15l-6-6-6 6"/></svg>';
    document.body.appendChild(backToTop);
  }

  backToTop.addEventListener('click', function() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  window.addEventListener('scroll', function() {
    backToTop.classList.toggle('is-visible', window.scrollY > 500);
  }, { passive: true });
}

function initSmoothScroll() {
  function getHeaderOffset() {
    const header = document.getElementById('siteHeader');
    return (header ? header.getBoundingClientRect().height : 0) + 18;
  }

  function getTargetFromHash(hash) {
    if (!hash || hash === '#') return null;
    try {
      return document.querySelector(decodeURIComponent(hash));
    } catch (error) {
      return document.querySelector(hash);
    }
  }

  function scrollToTarget(target, smooth) {
    if (!target) return;
    const top = target.getBoundingClientRect().top + window.pageYOffset - getHeaderOffset();
    window.scrollTo({ top: Math.max(top, 0), behavior: smooth ? 'smooth' : 'auto' });
  }

  document.querySelectorAll('a[href*="#"]').forEach(function(link) {
    link.addEventListener('click', function(e) {
      const rawHref = this.getAttribute('href') || '';
      if (!rawHref || rawHref === '#') return;

      const url = new URL(rawHref, window.location.href);
      if (url.pathname !== window.location.pathname || url.search !== window.location.search) {
        return;
      }

      const target = getTargetFromHash(url.hash);
      if (!target) return;

      e.preventDefault();
      if (history.pushState) {
        history.pushState(null, '', url.hash);
      }
      scrollToTarget(target, true);
    });
  });

  if (window.location.hash) {
    const target = getTargetFromHash(window.location.hash);
    if (target) {
      setTimeout(function() { scrollToTarget(target, true); }, 180);
    }
  }
}

function initArticleNav() {
  // Add hover effects to article nav cards
  document.querySelectorAll('.article-nav-card').forEach(function(card) {
    card.addEventListener('mouseenter', function() {
      this.style.transform = 'translateY(-4px)';
    });
    card.addEventListener('mouseleave', function() {
      this.style.transform = '';
    });
  });
}


function initLiveSearch() {
  const groups = Array.from(document.querySelectorAll('.live-search-shell')).map(function(shell) {
    return {
      shell: shell,
      form: shell.tagName && shell.tagName.toLowerCase() === 'form' ? shell : shell.closest('form'),
      input: shell.querySelector('[data-live-search-input]'),
      results: shell.querySelector('[data-live-search-results]'),
      submit: shell.querySelector('button[type="submit"], .btn-gold')
    };
  }).filter(function(group) {
    return group.input && group.results;
  });

  function escapeHtml(value) {
    return String(value || '').replace(/[&<>'"]/g, function(char) {
      return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' })[char];
    });
  }

  function trimText(value, limit) {
    const text = String(value || '').replace(/\s+/g, ' ').trim();
    if (text.length <= limit) return text;
    return text.slice(0, limit - 1).trim() + '…';
  }

  function getLiveSearchAncestors(shell) {
    const nodes = [];
    let node = shell.parentElement;
    while (node && node !== document.body) {
      if (node.classList && (
        node.classList.contains('section') ||
        node.classList.contains('simple-page-hero') ||
        node.classList.contains('answers-toolbar') ||
        node.classList.contains('answers-header') ||
        node.classList.contains('simple-hero-copy') ||
        node.classList.contains('container')
      )) {
        nodes.push(node);
      }
      node = node.parentElement;
    }
    return nodes;
  }

  function buildClearButton() {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'live-search-clear';
    button.setAttribute('aria-label', 'Clear search');
    button.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>';
    return button;
  }

  groups.forEach(function(group) {
    let timer = null;
    let lastQuery = '';
    let activeController = null;
    const endpoint = group.input.dataset.liveEndpoint || '/actions/live_search.php';
    const scope = group.input.dataset.liveScope || 'all';
    const ancestors = getLiveSearchAncestors(group.shell);

    group.shell.classList.add('live-search-ready');
    if (group.submit) group.shell.classList.add('has-submit-button');
    ancestors.forEach(function(node) { node.classList.add('has-live-search'); });
    group.results.setAttribute('role', 'listbox');
    group.results.setAttribute('aria-label', 'Search suggestions');

    let clearButton = group.shell.querySelector('.live-search-clear');
    if (!clearButton) {
      clearButton = buildClearButton();
      if (group.submit && group.submit.parentNode === group.shell) {
        group.shell.insertBefore(clearButton, group.submit);
      } else {
        group.shell.appendChild(clearButton);
      }
    }

    function updateClearButton() {
      clearButton.hidden = group.input.value.trim() === '';
    }

    function setSearchOpen(open) {
      group.shell.classList.toggle('is-live-search-open', open);
      ancestors.forEach(function(node) { node.classList.toggle('search-open', open); });
    }

    function closeResults() {
      group.results.hidden = true;
      group.results.classList.remove('is-open');
      group.results.innerHTML = '';
      setSearchOpen(false);
    }

    function openResults() {
      group.results.hidden = false;
      window.requestAnimationFrame(function() {
        group.results.classList.add('is-open');
      });
      setSearchOpen(true);
    }

    function renderStatus(message) {
      group.results.innerHTML = '<div class="live-search-empty">' + escapeHtml(message) + '</div>';
      openResults();
    }

    function renderItems(items, query) {
      if (query !== lastQuery) return;

      if (!items.length) {
        renderStatus('No matching suggestions yet. Try another word.');
        return;
      }

      group.results.innerHTML = items.map(function(item) {
        const url = String(item.url || '#');
        const type = item.type || 'Result';
        const text = trimText(item.text || item.meta || '', 120);
        const meta = trimText(item.meta || '', 80);
        return '<a class="live-search-item" role="option" href="' + escapeHtml(url) + '">' +
          '<span class="live-search-type">' + escapeHtml(type) + '</span>' +
          '<span class="live-search-content">' +
            '<strong>' + escapeHtml(item.title || 'Untitled') + '</strong>' +
            (text ? '<small>' + escapeHtml(text) + '</small>' : '') +
            (meta ? '<em>' + escapeHtml(meta) + '</em>' : '') +
          '</span>' +
          '<span class="live-search-view">View</span>' +
        '</a>';
      }).join('');
      openResults();
    }

    function fetchSuggestions() {
      const query = group.input.value.trim();
      lastQuery = query;
      updateClearButton();
      window.clearTimeout(timer);

      if (activeController) {
        activeController.abort();
        activeController = null;
      }

      if (query.length < 2) {
        closeResults();
        return;
      }

      timer = window.setTimeout(function() {
        renderStatus('Searching…');
        activeController = typeof AbortController !== 'undefined' ? new AbortController() : null;
        const separator = endpoint.indexOf('?') === -1 ? '?' : '&';
        const url = endpoint + separator + 'q=' + encodeURIComponent(query) + '&scope=' + encodeURIComponent(scope);
        fetch(url, {
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          signal: activeController ? activeController.signal : undefined
        })
          .then(function(response) { return response.json(); })
          .then(function(data) { renderItems(Array.isArray(data.items) ? data.items : [], query); })
          .catch(function(error) {
            if (error && error.name === 'AbortError') return;
            renderStatus('Search could not load right now. Please try again.');
          });
      }, 160);
    }

    function clearSearch() {
      const inputName = group.input.getAttribute('name');
      const currentUrl = new URL(window.location.href);
      const hadSearchParam = inputName && currentUrl.searchParams.has(inputName);

      group.input.value = '';
      updateClearButton();
      closeResults();
      group.input.dispatchEvent(new Event('input', { bubbles: true }));

      if (hadSearchParam) {
        currentUrl.searchParams.delete(inputName);
        if (!currentUrl.hash && group.form && group.form.getAttribute('action') && group.form.getAttribute('action').includes('#')) {
          currentUrl.hash = group.form.getAttribute('action').split('#')[1] ? '#' + group.form.getAttribute('action').split('#')[1] : '';
        }
        window.location.href = currentUrl.toString();
        return;
      }

      group.input.focus();
    }

    closeResults();
    updateClearButton();

    group.input.addEventListener('input', fetchSuggestions);
    group.input.addEventListener('focus', function() {
      updateClearButton();
      if (group.input.value.trim().length >= 2 && group.results.innerHTML.trim() !== '') {
        openResults();
      }
    });

    clearButton.addEventListener('click', clearSearch);

    if (group.form) {
      group.form.addEventListener('submit', function(event) {
        if (group.input.value.trim() !== '') return;
        const inputName = group.input.getAttribute('name');
        if (!inputName) return;
        const currentUrl = new URL(window.location.href);
        if (!currentUrl.searchParams.has(inputName)) return;
        event.preventDefault();
        currentUrl.searchParams.delete(inputName);
        window.location.href = currentUrl.toString();
      });
    }

    group.results.addEventListener('click', function(event) {
      const item = event.target.closest('a');
      if (item) closeResults();
    });

    document.addEventListener('click', function(event) {
      if (!group.shell.contains(event.target)) {
        closeResults();
      }
    });

    document.addEventListener('keydown', function(event) {
      if (event.key === 'Escape') {
        closeResults();
        group.input.blur();
      }
    });
  });
}


function initPremiumPagePolish() {
  const page = document.querySelector('.cw-premium-page');
  if (!page) return;

  // Highlight sticky page navigation links as the visitor moves through sections.
  const anchorLinks = Array.from(document.querySelectorAll('.page-anchor-inner a[href^="#"]'));
  const sections = anchorLinks
    .map(function(link) {
      const target = document.querySelector(link.getAttribute('href'));
      return target ? { link: link, target: target } : null;
    })
    .filter(Boolean);

  if (sections.length && 'IntersectionObserver' in window) {
    const sectionObserver = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (!entry.isIntersecting) return;
        sections.forEach(function(item) {
          item.link.classList.toggle('is-active', item.target === entry.target);
        });
      });
    }, { rootMargin: '-35% 0px -55% 0px', threshold: 0.01 });

    sections.forEach(function(item) { sectionObserver.observe(item.target); });
  }

  // Add a subtle pointer glow to premium cards on desktop only.
  if (window.matchMedia('(pointer: fine)').matches) {
    document.querySelectorAll('.premium-feature-card, .premium-belief-card, .premium-content-card, .premium-family-card, .youth-route-card').forEach(function(card) {
      card.addEventListener('mousemove', function(event) {
        const rect = card.getBoundingClientRect();
        const x = ((event.clientX - rect.left) / rect.width) * 100;
        const y = ((event.clientY - rect.top) / rect.height) * 100;
        card.style.backgroundImage = 'radial-gradient(circle at ' + x + '% ' + y + '%, rgba(201, 162, 39, 0.12), transparent 34%)';
      });
      card.addEventListener('mouseleave', function() {
        card.style.backgroundImage = '';
      });
    });
  }
}

// Add CSS animation for hero particles (fallback)
const style = document.createElement('style');
style.textContent = `
  @keyframes float-up {
    0% { transform: translateY(0) translateX(0); opacity: 0.4; }
    100% { transform: translateY(-200px) translateX(50px); opacity: 0; }
  }
`;
document.head.appendChild(style);
