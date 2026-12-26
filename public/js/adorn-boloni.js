(function () {
  'use strict';

  /* ========================================================================
     1. Fixed Header, Split 50/50 Mega-Dropdowns, Search Drawer & Mobile Menu
     ======================================================================== */
  const header = document.querySelector('header.Header');
  const navItems = document.querySelectorAll('header.Header .right-box nav > ul > li');
  const searchWrap = document.querySelector('header.Header .right-box .search');
  const searchBtn = document.querySelector('header.Header .right-box .search .search-btn');
  const searchInput = document.querySelector('#TopKey');
  const mobileMenuBtn = document.querySelector('.rightMenuBtn');
  const navEl = document.querySelector('header.Header .right-box nav');
  const topBtn = document.querySelector('.floatRight .Top');

  const isDesktop = () => window.innerWidth >= 1025;

  // Mega-dropdown hover on desktop + preview image swap
  navItems.forEach((li) => {
    if (li.classList.contains('noarr')) {
      return;
    }

    let leaveTimer = null;

    li.addEventListener('mouseenter', () => {
      if (!isDesktop()) return;
      clearTimeout(leaveTimer);
      navItems.forEach((other) => {
        if (other !== li) other.classList.remove('onli');
      });
      li.classList.add('onli');
    });

    li.addEventListener('mouseleave', () => {
      if (!isDesktop()) return;
      leaveTimer = setTimeout(() => {
        li.classList.remove('onli');
      }, 120);
    });

    // Dynamic preview image switching inside .NavPull
    const previewImg = li.querySelector('.Imgtab .img-frame img');
    const previewCap = li.querySelector('.Imgtab .img-caption');
    if (previewImg) {
      li.querySelectorAll('.Navtab a[data-preview]').forEach((link) => {
        link.addEventListener('mouseenter', () => {
          const src = link.getAttribute('data-preview');
          const cap = link.getAttribute('data-caption') || link.textContent.trim();
          if (src && previewImg.src !== src) {
            previewImg.style.opacity = '0.35';
            setTimeout(() => {
              previewImg.src = src;
              if (previewCap) previewCap.textContent = cap;
              previewImg.style.opacity = '1';
            }, 130);
          }
        });
      });
    }

    // Mobile accordion toggle on chevron click
    const arrow = li.querySelector(':scope > span .arr');
    if (arrow) {
      arrow.addEventListener('click', (e) => {
        if (isDesktop()) return;
        e.preventDefault();
        e.stopPropagation();
        li.classList.toggle('onli');
      });
    }
  });

  // Search drawer toggle
  if (searchBtn && searchWrap) {
    searchBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      searchWrap.classList.toggle('on');
      if (searchWrap.classList.contains('on') && searchInput) {
        setTimeout(() => searchInput.focus(), 100);
      }
    });

    document.addEventListener('click', (e) => {
      if (searchWrap.classList.contains('on') && !searchWrap.contains(e.target)) {
        searchWrap.classList.remove('on');
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && searchWrap.classList.contains('on')) {
        searchWrap.classList.remove('on');
      }
    });
  }

  // Mobile hamburger toggle
  if (mobileMenuBtn && navEl) {
    mobileMenuBtn.addEventListener('click', () => {
      mobileMenuBtn.classList.toggle('active');
      navEl.classList.toggle('on');
      document.body.style.overflow = navEl.classList.contains('on') ? 'hidden' : '';
    });

    navEl.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        if (!isDesktop()) {
          mobileMenuBtn.classList.remove('active');
          navEl.classList.remove('on');
          document.body.style.overflow = '';
        }
      });
    });
  }

  /* ========================================================================
     2. Subpage Column Banner 5-Second Scale-Settle & WOW Scroll Reveal
     ======================================================================== */
  document.querySelectorAll('.column-banner').forEach((banner) => {
    requestAnimationFrame(() => {
      requestAnimationFrame(() => banner.classList.add('on'));
    });
  });

  const setupWowObserver = (elements, rootEl) => {
    if (!elements.length) return;
    if ('IntersectionObserver' in window) {
      const obs = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              const el = entry.target;
              const delay = el.getAttribute('data-wow-delay');
              if (delay) {
                el.style.animationDelay = delay;
              }
              el.classList.add('animated');
              obs.unobserve(el);
            }
          });
        },
        { root: rootEl || null, threshold: 0.08, rootMargin: '0px 0px -30px 0px' }
      );
      elements.forEach((el) => obs.observe(el));
    } else {
      elements.forEach((el) => el.classList.add('animated'));
    }
  };

  const autoHeightScrollRoot = document.querySelector('#fullpage .fp-section.fp-auto-height');
  const allWow = Array.from(document.querySelectorAll('.wow'));
  if (allWow.length > 0) {
    if (autoHeightScrollRoot) {
      const insideAuto = allWow.filter((el) => autoHeightScrollRoot.contains(el));
      const outsideAuto = allWow.filter((el) => !autoHeightScrollRoot.contains(el));
      setupWowObserver(outsideAuto, null);
      setupWowObserver(insideAuto, autoHeightScrollRoot);
    } else {
      setupWowObserver(allWow, null);
    }
  }

  /* ========================================================================
     3. Homepage Full-Page Scroll-Snap Engine (fullPage.js Behavior)
     ======================================================================== */
  const fullpage = document.querySelector('#fullpage');
  if (fullpage) {
    const track = fullpage.querySelector('.fp-track');
    const sections = Array.from(fullpage.querySelectorAll('.fp-section'));
    const navDots = Array.from(document.querySelectorAll('#fp-nav a'));
    const downBtn = document.querySelector('.downarr');

    let currentIndex = 0;
    let isAnimating = false;
    let wheelCooldown = null;

    const animateCounters = (sectionEl) => {
      const counters = sectionEl.querySelectorAll('.counter[data-num]');
      if (!counters.length) return;

      counters.forEach((el) => {
        const target = parseInt(el.getAttribute('data-num'), 10) || 0;
        const suffix = el.getAttribute('data-suffix') || '';
        const duration = 1200;
        const startTime = performance.now();

        const tick = (now) => {
          const progress = Math.min((now - startTime) / duration, 1);
          const eased = 1 - Math.pow(1 - progress, 3);
          el.textContent = Math.round(target * eased) + suffix;
          if (progress < 1) {
            requestAnimationFrame(tick);
          } else {
            el.textContent = target + suffix;
          }
        };
        requestAnimationFrame(tick);
      });
    };

    const setActiveSection = (index) => {
      currentIndex = Math.max(0, Math.min(sections.length - 1, index));

      sections.forEach((sec, i) => {
        if (i === currentIndex) {
          sec.classList.remove('active');
          void sec.offsetWidth;
          sec.classList.add('active');
        } else {
          sec.classList.remove('active');
        }
      });

      navDots.forEach((dot, i) => {
        dot.classList.toggle('active', i === currentIndex);
      });

      if (track) {
        track.style.transform = `translate3d(0, -${currentIndex * 100}%, 0)`;
      }

      if (header) {
        header.classList.toggle('bg', currentIndex > 0);
      }

      if (topBtn) {
        topBtn.classList.toggle('cd-is-visible', currentIndex > 0);
      }

      // Trigger visible .wow elements inside Section 8 when snapping into it
      if (sections[currentIndex].classList.contains('fp-auto-height')) {
        sections[currentIndex].querySelectorAll('.wow').forEach((el) => {
          const rect = el.getBoundingClientRect();
          if (rect.top < window.innerHeight * 0.96) {
            const delay = el.getAttribute('data-wow-delay');
            if (delay) el.style.animationDelay = delay;
            el.classList.add('animated');
          }
        });
      }

      animateCounters(sections[currentIndex]);
    };

    const goToSection = (index) => {
      if (index === currentIndex || isAnimating) return;
      if (index < 0 || index >= sections.length) return;

      isAnimating = true;
      sections[index].scrollTop = 0;
      setActiveSection(index);

      clearTimeout(wheelCooldown);
      wheelCooldown = setTimeout(() => {
        isAnimating = false;
      }, 820);
    };

    // Expose globally for hash navigation & external triggers
    window.boloniGoToSection = goToSection;

    const isOverlayOpen = () => {
      return Boolean(
        document.querySelector('.boloni-modal.active, .boloni-modal.show') ||
          (navEl && navEl.classList.contains('on'))
      );
    };

    const canScrollInternally = (sec, directionDown) => {
      if (!sec) return false;
      const hasOverflow = sec.scrollHeight > sec.clientHeight + 6;
      if (!hasOverflow) return false;
      if (directionDown) {
        return sec.scrollTop + sec.clientHeight < sec.scrollHeight - 6;
      }
      return sec.scrollTop > 6;
    };

    // Resolve initial URL hash (e.g. /#contact, /#products)
    const resolveHash = (hash) => {
      if (!hash) return false;
      const targetId = hash.replace(/^#/, '');
      const targetEl = document.getElementById(targetId);
      if (!targetEl) return false;

      const idx = sections.findIndex((sec) => sec === targetEl || sec.contains(targetEl));
      if (idx !== -1) {
        setActiveSection(idx);
        if (targetEl !== sections[idx]) {
          setTimeout(() => {
            targetEl.scrollIntoView({ behavior: 'smooth' });
          }, 420);
        }
        return true;
      }
      return false;
    };

    // Left vertical dot navigation
    navDots.forEach((dot, i) => {
      dot.addEventListener('click', (e) => {
        e.preventDefault();
        goToSection(i);
      });
    });

    if (downBtn) {
      downBtn.addEventListener('click', () => goToSection(1));
    }

    if (topBtn) {
      topBtn.addEventListener('click', (e) => {
        e.preventDefault();
        sections.forEach((s) => {
          s.scrollTop = 0;
        });
        goToSection(0);
      });
    }

    // Intercept in-page hash links on homepage
    document.querySelectorAll('a[href*="#"]').forEach((link) => {
      link.addEventListener('click', (e) => {
        const href = link.getAttribute('href') || '';
        const hashIdx = href.indexOf('#');
        if (hashIdx === -1) return;
        const pathPart = href.slice(0, hashIdx);
        const hashPart = href.slice(hashIdx);
        if (
          pathPart === '' ||
          pathPart === '/' ||
          pathPart === window.location.origin + '/' ||
          pathPart === window.location.href.split('#')[0]
        ) {
          if (resolveHash(hashPart)) {
            e.preventDefault();
            history.replaceState(null, '', hashPart);
          }
        }
      });
    });

    // Wheel / trackpad snapping on ALL screen sizes (respecting scrollable sections)
    window.addEventListener(
      'wheel',
      (e) => {
        if (isOverlayOpen()) return;

        const activeSec = sections[currentIndex];
        const delta = e.deltaY;
        if (Math.abs(delta) < 12) return;

        const goingDown = delta > 0;
        if (canScrollInternally(activeSec, goingDown)) {
          return;
        }

        e.preventDefault();
        if (goingDown) {
          goToSection(currentIndex + 1);
        } else {
          goToSection(currentIndex - 1);
        }
      },
      { passive: false }
    );

    // Touch swipe snapping for tablets & mobile phones (respecting scrollable sections)
    let touchStartY = 0;
    let touchStartX = 0;
    let touchTracking = false;

    fullpage.addEventListener(
      'touchstart',
      (e) => {
        if (isOverlayOpen() || e.touches.length !== 1) return;
        touchStartY = e.touches[0].clientY;
        touchStartX = e.touches[0].clientX;
        touchTracking = true;
      },
      { passive: true }
    );

    fullpage.addEventListener(
      'touchmove',
      (e) => {
        if (!touchTracking || isOverlayOpen() || e.touches.length !== 1) return;
        const dy = e.touches[0].clientY - touchStartY;
        const dx = e.touches[0].clientX - touchStartX;
        if (Math.abs(dx) > Math.abs(dy)) return;

        const activeSec = sections[currentIndex];
        const goingDown = dy < 0;
        if (!canScrollInternally(activeSec, goingDown)) {
          e.preventDefault();
        }
      },
      { passive: false }
    );

    fullpage.addEventListener(
      'touchend',
      (e) => {
        if (!touchTracking || isOverlayOpen() || !e.changedTouches.length) return;
        touchTracking = false;

        const dy = e.changedTouches[0].clientY - touchStartY;
        const dx = e.changedTouches[0].clientX - touchStartX;
        if (Math.abs(dx) > Math.abs(dy) || Math.abs(dy) < 42) return;

        const activeSec = sections[currentIndex];
        const goingDown = dy < 0;
        if (canScrollInternally(activeSec, goingDown)) {
          return;
        }

        if (goingDown) {
          goToSection(currentIndex + 1);
        } else {
          goToSection(currentIndex - 1);
        }
      },
      { passive: true }
    );

    // Keyboard navigation on ALL screen sizes
    document.addEventListener('keydown', (e) => {
      if (isOverlayOpen()) return;
      const tag = (document.activeElement && document.activeElement.tagName) || '';
      if (['INPUT', 'TEXTAREA', 'SELECT'].includes(tag)) return;

      const activeSec = sections[currentIndex];
      if (e.key === 'ArrowDown' || e.key === 'PageDown') {
        if (canScrollInternally(activeSec, true)) return;
        e.preventDefault();
        goToSection(currentIndex + 1);
      } else if (e.key === 'ArrowUp' || e.key === 'PageUp') {
        if (canScrollInternally(activeSec, false)) return;
        e.preventDefault();
        goToSection(currentIndex - 1);
      } else if (e.key === 'Home') {
        e.preventDefault();
        goToSection(0);
      } else if (e.key === 'End') {
        e.preventDefault();
        goToSection(sections.length - 1);
      }
    });

    window.addEventListener('resize', () => {
      if (track) {
        track.style.transform = `translate3d(0, -${currentIndex * 100}%, 0)`;
      }
    });

    // Init homepage (trigger first section entrance after initial paint)
    if (!resolveHash(window.location.hash)) {
      requestAnimationFrame(() => {
        setActiveSection(0);
      });
    }

    // Hero background slider (.HomeBan)
    const heroSlides = Array.from(document.querySelectorAll('.HomeBan .item'));
    const heroDots = Array.from(document.querySelectorAll('.HomeBan .hero-dot'));
    if (heroSlides.length > 1) {
      let heroIdx = 0;
      const showHeroSlide = (idx) => {
        heroIdx = (idx + heroSlides.length) % heroSlides.length;
        heroSlides.forEach((s, i) => s.classList.toggle('slick-current', i === heroIdx));
        heroDots.forEach((d, i) => d.classList.toggle('active', i === heroIdx));
      };
      heroDots.forEach((d, i) => d.addEventListener('click', () => showHeroSlide(i)));
      setInterval(() => showHeroSlide(heroIdx + 1), 6500);
    }
  } else {
    // Non-homepage scroll listener for header bg & floatRight TOP button
    const onSubpageScroll = () => {
      const scrolled = window.scrollY > 120;
      if (header) header.classList.toggle('bg', scrolled);
      if (topBtn) topBtn.classList.toggle('cd-is-visible', scrolled);
    };
    window.addEventListener('scroll', onSubpageScroll, { passive: true });
    onSubpageScroll();

    if (topBtn) {
      topBtn.addEventListener('click', (e) => {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }
  }

  /* ========================================================================
     4. Reusable Boloni Sliders (.boloni-slider)
     ======================================================================== */
  document.querySelectorAll('.boloni-slider').forEach((slider) => {
    const track = slider.querySelector('.boloni-slider-track');
    const slides = slider.querySelectorAll('.boloni-slider-slide');
    const prevBtn = slider.querySelector('.prev');
    const nextBtn = slider.querySelector('.next');
    const dots = slider.querySelectorAll('.boloni-slider-dots button');
    if (!track || slides.length <= 1) return;

    let idx = 0;
    const update = (newIdx) => {
      idx = (newIdx + slides.length) % slides.length;
      track.style.transform = `translate3d(-${idx * 100}%, 0, 0)`;
      dots.forEach((d, i) => d.classList.toggle('active', i === idx));
    };

    if (prevBtn) prevBtn.addEventListener('click', () => update(idx - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => update(idx + 1));
    dots.forEach((d, i) => d.addEventListener('click', () => update(i)));
  });

  /* ========================================================================
     5. Reusable AJAX Quote Form Handler
     ======================================================================== */
  document.querySelectorAll('form[data-ajax-quote]').forEach((form) => {
    const submitBtn = form.querySelector('button[type="submit"]');
    const feedbackEl = form.parentElement ? form.parentElement.querySelector('[data-quote-feedback]') : null;

    form.addEventListener('submit', async (e) => {
      if (!window.fetch) return;
      e.preventDefault();

      const originalHtml = submitBtn ? submitBtn.innerHTML : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span>Submitting...</span>';
      }
      if (feedbackEl) {
        feedbackEl.style.display = 'none';
      }

      try {
        const res = await fetch(form.action, {
          method: 'POST',
          headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
          },
          body: new FormData(form),
        });
        const data = await res.json();

        if (res.ok && data.success) {
          form.reset();
          if (feedbackEl) {
            feedbackEl.className = 'form-alert success';
            feedbackEl.style.display = 'block';
            feedbackEl.textContent = data.message || 'Your quote request has been received.';
          }
        } else {
          let err = data.message || 'Please check the required fields and try again.';
          if (data.errors) {
            err = Object.values(data.errors).flat().join(' ');
          }
          if (feedbackEl) {
            feedbackEl.className = 'form-alert error';
            feedbackEl.style.display = 'block';
            feedbackEl.textContent = err;
          }
        }
      } catch (error) {
        form.submit();
        return;
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalHtml;
        }
      }
    });
  });
})();
