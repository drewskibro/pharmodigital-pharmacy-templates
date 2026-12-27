/**
 * Denton Pharmacy — Three-Tier Navigation
 *
 * Handles:
 * - Scroll effect (shadow + compact mode)
 * - Search overlay with keyword map + WordPress search fallback
 * - Mobile menu toggle
 * - Mobile accordion sections
 * - Escape key to close search/mobile menu
 * - Auto-close mobile menu at desktop breakpoint
 *
 * @package Denton_Pharmacy
 */
document.addEventListener('DOMContentLoaded', function () {
  var nav = document.querySelector('.denton-nav');
  var mobileBtn = document.getElementById('denton-mobile-btn');
  var mobileMenu = document.getElementById('denton-mobile-menu');

  // ── Scroll Effect + Compact on scroll ──
  // Runs regardless of mobile menu presence.
  if (nav) {
    // Hide the header while the visitor scrolls down and bring it back the
    // moment they scroll up, so it is not covering a third of the screen
    // while they read. Never hidden near the top, while the mobile menu or
    // search is open, or while focus is inside the header (keyboard users).
    var lastY = window.scrollY;
    window.addEventListener('scroll', function () {
      var y = window.scrollY;
      nav.classList.toggle('scrolled', y > 10);
      nav.classList.toggle('nav-compact', y > 80);
      var menuOpen = document.body.style.overflow === 'hidden' ||
        (mobileMenu && mobileMenu.classList.contains('active'));
      var hide = y > 400 && y > lastY + 4 && !menuOpen && !nav.contains(document.activeElement);
      if (hide) {
        nav.classList.add('nav-hidden');
      } else if (y < lastY - 4 || y <= 400 || menuOpen) {
        nav.classList.remove('nav-hidden');
      }
      lastY = y;
    }, { passive: true });
    nav.addEventListener('focusin', function () {
      nav.classList.remove('nav-hidden');
    });
  }

  // ── Desktop dropdowns: open on hover, or on click / Enter for keyboard users, and say so ──
  document.querySelectorAll('.denton-menu-item').forEach(function (item) {
    var btn = item.querySelector('button.denton-menu-btn');
    var drop = item.querySelector('.denton-dropdown');
    if (!btn || !drop) return;
    btn.setAttribute('aria-haspopup', 'true');
    btn.setAttribute('aria-expanded', 'false');
    var sync = function () {
      var open = !item.classList.contains('is-closed') &&
        (item.classList.contains('is-open') || item.matches(':hover'));
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    };
    btn.addEventListener('click', function () {
      item.classList.remove('is-closed');
      item.classList.toggle('is-open');
      sync();
    });
    item.addEventListener('mouseenter', function () { item.classList.remove('is-closed'); sync(); });
    item.addEventListener('mouseleave', function () { item.classList.remove('is-open', 'is-closed'); setTimeout(sync, 0); });
    item.addEventListener('focusout', function () {
      setTimeout(function () {
        if (!item.contains(document.activeElement)) item.classList.remove('is-open', 'is-closed');
        sync();
      }, 0);
    });
    item.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        item.classList.remove('is-open');
        item.classList.add('is-closed');
        btn.focus();
        sync();
      }
    });
  });

  // ── Search Overlay (created dynamically so it works on all pages) ──
  var searchBtn = document.getElementById('denton-search-btn');
  if (searchBtn) {
    // Inject overlay HTML into body
    var overlayEl = document.createElement('dialog');
    overlayEl.className = 'denton-search-overlay';
    overlayEl.id = 'denton-search-overlay';
    overlayEl.setAttribute('role', 'dialog');
    overlayEl.setAttribute('aria-modal', 'true');
    overlayEl.setAttribute('aria-label', 'Search');
    overlayEl.innerHTML =
      '<button class="denton-search-close" id="denton-search-close" aria-label="Close search">' +
        '<svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path></svg>' +
        ' Close' +
      '</button>' +
      '<div class="denton-search-inner">' +
        '<span class="denton-search-label">What are you looking for?</span>' +
        '<form class="denton-search-input-row" action="/" method="get">' +
          '<input type="text" class="denton-search-input" id="denton-search-input" name="s" autofocus placeholder="e.g. weight loss, travel vaccines\u2026" autocomplete="off" spellcheck="false" />' +
          '<button type="submit" class="denton-search-submit" aria-label="Submit search">' +
            '<svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>' +
          '</button>' +
        '</form>' +
        '<p class="denton-search-hint"><strong>Popular:</strong> Weight Loss \u00b7 Travel Vaccines \u00b7 Yellow Fever \u00b7 NHS Services \u00b7 Hair Loss</p>' +
      '</div>';
    document.body.appendChild(overlayEl);

    var searchOverlay = overlayEl;
    var searchClose = document.getElementById('denton-search-close');
    var searchInput = document.getElementById('denton-search-input');
    var searchForm = overlayEl.querySelector('.denton-search-input-row');
    var searchSubmit = searchForm.querySelector('button');
    var previousOverflow;

    var openSearch = function () {
      if (searchOverlay.open) return;
      previousOverflow = document.body.style.overflow;
      document.body.style.overflow = 'hidden';
      // The browser makes the rest of the page inert, including new elements.
      searchOverlay.showModal();
    };

    var closeSearch = function () {
      if (!searchOverlay.open) return;
      searchOverlay.close();
      document.body.style.overflow = previousOverflow;
      // Resizing to the phone layout hides the original search button.
      var trigger = searchBtn.getClientRects().length ? searchBtn : mobileBtn;
      if (trigger) trigger.focus();
    };

    // Keep Tab on the three controls even at the browser chrome boundary.
    searchOverlay.addEventListener('keydown', function (e) {
      if (e.key !== 'Tab') return;
      var end = e.shiftKey ? searchClose : searchSubmit;
      if (document.activeElement === end) {
        e.preventDefault();
        (e.shiftKey ? searchSubmit : searchClose).focus();
      }
    });

    searchBtn.addEventListener('click', openSearch);
    if (searchClose) searchClose.addEventListener('click', closeSearch);

    // Close on backdrop click
    searchOverlay.addEventListener('click', function (e) {
      if (e.target === searchOverlay) closeSearch();
    });

    searchOverlay.addEventListener('cancel', function (e) {
      e.preventDefault();
      closeSearch();
    });

    // ── Search: keyword map + WordPress search fallback ──
    if (searchForm) {
      searchForm.addEventListener('submit', function (e) {
        var query = searchInput.value.trim();
        if (!query) {
          e.preventDefault();
          return;
        }

        var lowerQuery = query.toLowerCase();

        // Keyword → page URL map (WordPress permalink paths)
        var searchMap = {
          'weight loss': '/weight-loss/',
          'weight': '/weight-loss/',
          'obesity': '/weight-loss/',
          'travel': '/travel-clinic-manchester/',
          'travel health': '/travel-clinic-manchester/',
          'travel vaccines': '/travel-clinic-manchester/',
          'travel vaccination': '/travel-clinic-manchester/',
          'yellow fever': '/yellow-fever/',
          'typhoid': '/typhoid/',
          'hepatitis': '/hepatitis/',
          'rabies': '/rabies/',
          'brazil': '/travel-brazil/',
          'india': '/travel-india/',
          'thailand': '/travel-thailand/',
          'vietnam': '/travel-vietnam/',
          'kenya': '/travel-kenya/',
          'cape verde': '/travel-cape-verde/',
          'nhs': '/nhs-services/',
          'nhs services': '/nhs-services/',
          'prescriptions': '/nhs-services/',
          'pharmacy first': '/pharmacy-first/',
          'flu': '/nhs-services/',
          'flu jab': '/nhs-services/',
          'hair loss': '/hair-loss/',
          'hair': '/hair-loss/',
          'finasteride': '/hair-loss/',
          'ear wax': '/ear-wax-removal/',
          'ear wax removal': '/ear-wax-removal/',
          'microsuction': '/ear-wax-removal/',
          'book': '/book-appointment/',
          'appointment': '/book-appointment/',
          'consultation': '/book-appointment/',
          'switch': '/switch-provider/',
          'switch provider': '/switch-provider/',
          'register': '/switch-provider/',
          'team': '/team/',
          'about': '/team/',
          'blood test': '/blood-testing/',
          'blood testing': '/blood-testing/',
          'blood': '/blood-testing/',
          'blog': '/health-hub/'
        };

        // Check keyword map for direct page match
        var targetPage = null;
        for (var keyword in searchMap) {
          if (searchMap.hasOwnProperty(keyword) && lowerQuery.indexOf(keyword) !== -1) {
            targetPage = searchMap[keyword];
            break;
          }
        }

        if (targetPage) {
          e.preventDefault();
          window.location.href = targetPage;
        }
        // Otherwise let the form submit naturally to WordPress search (?s=query)
      });
    }
  }

  // ── Mobile Menu ──
  if (!mobileBtn || !mobileMenu) return;

  var mobileIcon = mobileBtn.querySelector('svg');

  // A closed menu must be unreachable by keyboard and screen readers.
  mobileMenu.inert = true;

  var closeMobileMenu = function () {
    mobileMenu.classList.remove('active');
    mobileMenu.inert = true;
    mobileBtn.setAttribute('aria-expanded', 'false');
    if (mobileIcon) {
      mobileIcon.innerHTML = '<path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>';
    }
    document.body.style.overflow = '';
  };

  // ── Mobile Menu Toggle ──
  mobileBtn.addEventListener('click', function () {
    var isExpanded = mobileBtn.getAttribute('aria-expanded') === 'true';
    var opening = !isExpanded;

    mobileMenu.classList.toggle('active', opening);
    mobileMenu.inert = !opening;
    mobileBtn.setAttribute('aria-expanded', String(opening));

    if (opening) {
      if (mobileIcon) {
        mobileIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>';
      }
      document.body.style.overflow = 'hidden';
      // Move keyboard focus into the menu that just opened.
      var firstItem = mobileMenu.querySelector('a, button');
      if (firstItem) {
        setTimeout(function () { firstItem.focus(); }, 50);
      }
    } else {
      closeMobileMenu();
    }
  });

  // ── Accordion Sections ──
  var accordions = mobileMenu.querySelectorAll('.denton-mobile-accordion');
  function setAccordion(group, open) {
    var button = group.querySelector('.denton-mobile-accordion-btn');
    var panel = group.querySelector('.denton-mobile-accordion-content');
    if (!open && panel.contains(document.activeElement)) button.focus();
    group.classList.toggle('open', open);
    button.setAttribute('aria-expanded', String(open));
    panel.inert = !open;
  }

  accordions.forEach(function (group) {
    setAccordion(group, group.classList.contains('open'));
    group.querySelector('.denton-mobile-accordion-btn').addEventListener('click', function () {
      var opening = !group.classList.contains('open');
      accordions.forEach(function (other) {
        setAccordion(other, other === group && opening);
      });
    });
  });

  // ── Close mobile menu on link click ──
  mobileMenu.querySelectorAll('a').forEach(function (link) {
    link.addEventListener('click', closeMobileMenu);
  });

  // ── Close mobile menu on Escape ──
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && mobileMenu.classList.contains('active')) {
      closeMobileMenu();
      mobileBtn.focus();
    }
  });

  // ── Auto-close mobile menu at desktop breakpoint ──
  window.addEventListener('resize', function () {
    if (window.innerWidth >= 1024 && mobileMenu.classList.contains('active')) {
      closeMobileMenu();
    }
  });
});
