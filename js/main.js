document.addEventListener('DOMContentLoaded', function () {
  var nav = document.getElementById('site-nav');
  var mobileMenu = document.getElementById('mobile-menu');
  var mobileToggle = document.getElementById('mobile-menu-toggle');
  var iconMenu = document.getElementById('icon-menu');
  var iconClose = document.getElementById('icon-close');

  /* =============================================
   * 1. Navbar scroll behavior
   * ============================================= */
  var lastScroll = 0;
  var ticking = false;

  function handleScroll() {
    if (!nav) return;
    var scrollY = window.scrollY;

    if (scrollY > 50) {
      nav.classList.add('scrolled');
    } else {
      nav.classList.remove('scrolled');
    }

    // Auto-hide navbar on scroll down, show on scroll up (desktop only)
    if (window.innerWidth >= 768) {
      if (scrollY > lastScroll && scrollY > 200) {
        nav.style.transform = 'translateY(-100%)';
      } else {
        nav.style.transform = 'translateY(0)';
      }
    } else {
      nav.style.transform = 'translateY(0)';
    }
    lastScroll = scrollY;
  }

  window.addEventListener('scroll', function () {
    if (!ticking) {
      window.requestAnimationFrame(function () {
        handleScroll();
        ticking = false;
      });
      ticking = true;
    }
  });
  handleScroll();

  /* =============================================
   * 2. Mobile menu toggle
   * ============================================= */
  if (mobileToggle && mobileMenu) {
    mobileToggle.setAttribute('aria-expanded', 'false');
    mobileToggle.setAttribute('aria-controls', 'mobile-menu');
    mobileToggle.setAttribute('aria-label', 'Toggle mobile menu');
    mobileMenu.setAttribute('aria-hidden', 'true');

    function getFocusable() {
      return Array.prototype.slice.call(
        mobileMenu.querySelectorAll('a[href], button:not([disabled]), input:not([disabled])')
      );
    }

    function openMobileMenu() {
      mobileMenu.classList.remove('hidden');
      mobileMenu.classList.add('mobile-menu-open');
      document.body.style.overflow = 'hidden';
      if (iconMenu && iconClose) {
        iconMenu.classList.add('hidden');
        iconClose.classList.remove('hidden');
      }
      mobileToggle.setAttribute('aria-expanded', 'true');
      mobileMenu.setAttribute('aria-hidden', 'false');
      // Focus first interactive item
      var focusable = getFocusable();
      if (focusable.length) focusable[0].focus();
    }

    function closeMobileMenu(restoreFocus) {
      mobileMenu.classList.add('hidden');
      mobileMenu.classList.remove('mobile-menu-open');
      document.body.style.overflow = '';
      if (iconMenu && iconClose) {
        iconMenu.classList.remove('hidden');
        iconClose.classList.add('hidden');
      }
      mobileToggle.setAttribute('aria-expanded', 'false');
      mobileMenu.setAttribute('aria-hidden', 'true');
      if (restoreFocus) mobileToggle.focus();
    }

    mobileToggle.addEventListener('click', function () {
      var isOpen = !mobileMenu.classList.contains('hidden');
      if (isOpen) {
        closeMobileMenu(true);
      } else {
        openMobileMenu();
      }
    });

    // Close menu when clicking any link inside
    var mobileLinks = mobileMenu.querySelectorAll('a, button');
    mobileLinks.forEach(function (link) {
      link.addEventListener('click', function () {
        closeMobileMenu(false);
      });
    });

    // Keyboard handling: Escape closes; Tab cycles within the menu (basic focus trap)
    document.addEventListener('keydown', function (e) {
      if (mobileMenu.classList.contains('hidden')) return;
      if (e.key === 'Escape') {
        closeMobileMenu(true);
        return;
      }
      if (e.key === 'Tab') {
        var focusable = getFocusable();
        if (!focusable.length) return;
        var first = focusable[0];
        var last = focusable[focusable.length - 1];
        if (e.shiftKey && document.activeElement === first) {
          e.preventDefault();
          last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
          e.preventDefault();
          first.focus();
        }
      }
    });

    // Close mobile menu on resize to desktop
    window.addEventListener('resize', function () {
      if (window.innerWidth >= 768 && !mobileMenu.classList.contains('hidden')) {
        closeMobileMenu(false);
      }
    });
  }

  /* =============================================
   * 3. Smooth scroll for anchor links
   * ============================================= */
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      var targetId = this.getAttribute('href');
      if (targetId === '#' || !targetId) return;
      var target = document.getElementById(targetId.slice(1));
      if (target) {
        e.preventDefault();
        var navHeight = nav ? nav.offsetHeight : 0;
        var targetPos = target.getBoundingClientRect().top + window.scrollY - navHeight - 20;
        window.scrollTo({ top: targetPos, behavior: 'smooth' });
      }
    });
  });

  /* =============================================
   * 4. Scroll-triggered animations (Intersection Observer)
   * ============================================= */
  var animateEls = document.querySelectorAll('[data-animate]');
  if (animateEls.length > 0 && 'IntersectionObserver' in window) {
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            var delay = entry.target.getAttribute('data-animate-delay') || '0';
            entry.target.style.transitionDelay = delay + 'ms';
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.15, rootMargin: '0px 0px -50px 0px' }
    );
    animateEls.forEach(function (el) {
      observer.observe(el);
    });
  }

  /* =============================================
   * 5. Countdown logic (configured in WordPress)
   * ============================================= */
  var countdownConfig = (window.SanctuaryChurch && window.SanctuaryChurch.nextService) || {};
  var serviceWeekday = Number.isFinite(Number(countdownConfig.weekday)) ? Number(countdownConfig.weekday) : 0;
  var serviceHour = Number.isFinite(Number(countdownConfig.hour)) ? Number(countdownConfig.hour) : 10;
  var serviceMinute = Number.isFinite(Number(countdownConfig.minute)) ? Number(countdownConfig.minute) : 0;
  var serviceTimeZone = countdownConfig.timeZone || (window.Intl ? Intl.DateTimeFormat().resolvedOptions().timeZone : 'UTC');
  var weekdayIndex = { Sun: 0, Mon: 1, Tue: 2, Wed: 3, Thu: 4, Fri: 5, Sat: 6 };

  function getZonedParts(date, timeZone) {
    var formatter = new Intl.DateTimeFormat('en-US', {
      timeZone: timeZone,
      weekday: 'short',
      year: 'numeric',
      month: 'numeric',
      day: 'numeric',
      hour: 'numeric',
      minute: 'numeric',
      second: 'numeric',
      hourCycle: 'h23'
    });
    var values = {};
    formatter.formatToParts(date).forEach(function (part) {
      if (part.type !== 'literal') values[part.type] = part.value;
    });

    return {
      weekday: weekdayIndex[values.weekday],
      year: Number(values.year),
      month: Number(values.month),
      day: Number(values.day),
      hour: Number(values.hour),
      minute: Number(values.minute),
      second: Number(values.second)
    };
  }

  function zonedTimeToDate(year, month, day, hour, minute, second, timeZone) {
    var date = new Date(Date.UTC(year, month - 1, day, hour, minute, second));

    for (var i = 0; i < 3; i += 1) {
      var parts = getZonedParts(date, timeZone);
      var wanted = Date.UTC(year, month - 1, day, hour, minute, second);
      var actual = Date.UTC(parts.year, parts.month - 1, parts.day, parts.hour, parts.minute, parts.second);
      date = new Date(date.getTime() + wanted - actual);
    }

    return date;
  }

  function addDaysToZonedDate(parts, days) {
    var date = new Date(Date.UTC(parts.year, parts.month - 1, parts.day + days, 12, 0, 0));
    return {
      year: date.getUTCFullYear(),
      month: date.getUTCMonth() + 1,
      day: date.getUTCDate()
    };
  }

  function calculateTimeLeft() {
    var now = new Date();
    var target;

    try {
      var current = getZonedParts(now, serviceTimeZone);
      var daysUntilService = (serviceWeekday - current.weekday + 7) % 7;
      var serviceDate = addDaysToZonedDate(current, daysUntilService);
      target = zonedTimeToDate(serviceDate.year, serviceDate.month, serviceDate.day, serviceHour, serviceMinute, 0, serviceTimeZone);

      if (target <= now) {
        serviceDate = addDaysToZonedDate(current, daysUntilService + 7);
        target = zonedTimeToDate(serviceDate.year, serviceDate.month, serviceDate.day, serviceHour, serviceMinute, 0, serviceTimeZone);
      }
    } catch (err) {
      target = new Date(now.getTime());
      var currentDay = now.getDay();
      var daysUntilServiceFallback = (serviceWeekday - currentDay + 7) % 7;
      target.setDate(now.getDate() + daysUntilServiceFallback);
      target.setHours(serviceHour, serviceMinute, 0, 0);

      if (target <= now) {
        target.setDate(target.getDate() + 7);
      }
    }

    var difference = target - now;
    var days = Math.floor(difference / (1000 * 60 * 60 * 24));
    var hours = Math.floor((difference / (1000 * 60 * 60)) % 24);
    var minutes = Math.floor((difference / (1000 * 60)) % 60);
    var seconds = Math.floor((difference / 1000) % 60);

    return { days: days, hours: hours, minutes: minutes, seconds: seconds };
  }

  function renderCountdown() {
    var time = calculateTimeLeft();
    var daysEl = document.getElementById('countdown-days');
    var hoursEl = document.getElementById('countdown-hours');
    var minutesEl = document.getElementById('countdown-minutes');
    var secondsEl = document.getElementById('countdown-seconds');

    function padZero(n) { return n < 10 ? '0' + n : String(n); }

    if (daysEl) daysEl.textContent = padZero(time.days);
    if (hoursEl) hoursEl.textContent = padZero(time.hours);
    if (minutesEl) minutesEl.textContent = padZero(time.minutes);
    if (secondsEl) secondsEl.textContent = padZero(time.seconds);
  }

  renderCountdown();
  setInterval(renderCountdown, 1000);

  /* =============================================
   * 6. Back to top button
   * ============================================= */
  var backToTop = document.getElementById('back-to-top');
  if (backToTop) {
    window.addEventListener('scroll', function () {
      if (window.scrollY > 600) {
        backToTop.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-4');
        backToTop.classList.add('opacity-100', 'translate-y-0');
      } else {
        backToTop.classList.add('opacity-0', 'pointer-events-none', 'translate-y-4');
        backToTop.classList.remove('opacity-100', 'translate-y-0');
      }
    });
    backToTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* =============================================
   * 7. Initialize Lucide icons
   * ============================================= */
  if (window.lucide && typeof window.lucide.createIcons === 'function') {
    window.lucide.createIcons();
  }
});
