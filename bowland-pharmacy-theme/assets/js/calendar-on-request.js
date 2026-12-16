/* Keep the original frame and its live src. Only a booking action releases srcdoc. */
(function () {
  'use strict';
  var embed = 'https://embed.acuityscheduling.com/js/embed.js';
  var waiting = [], ready = false;

  function safe(fn) {
    return function (event) {
      try { fn(event); } catch (ignore) { /* The panel link also works on its own. */ }
    };
  }

  // One loader for the whole page, including calendars without an original embed tag.
  function withEmbed(release) {
    if (ready) { release(); return; }
    waiting.push(release);
    if (waiting.length > 1) return;
    function finish() {
      if (ready) return;
      ready = true;
      while (waiting.length) waiting.shift()();
    }
    window.setTimeout(finish, 2500);
    try {
      var held = document.querySelector('script[data-calendar-embed="' + embed + '"]');
      var script = document.createElement('script');
      script.onload = script.onerror = finish;
      script.src = held ? held.getAttribute('data-calendar-embed') : embed;
      document.head.appendChild(script);
    } catch (ignore) { finish(); }
  }

  function calendar(frame) {
    var section = frame.closest('section, #booking-widget, [id$="-calendar"], #pharmfirst-book, #certificate-appointments');
    var opening = false, focus = false, observer, card;

    function measure() {
      if (card && frame.hasAttribute('data-calendar-hold')) {
        var height = Math.ceil(card.getBoundingClientRect().height);
        if (height > 0) frame.style.setProperty('--calendar-panel-height', height + 'px');
      }
    }

    function release() {
      if (observer) observer.disconnect();
      frame.removeEventListener('load', bind);
      window.removeEventListener('resize', resize);
      frame.style.removeProperty('--calendar-panel-height');
      frame.removeAttribute('data-calendar-hold');
      var replaced = false;
      try {
        // Load the calendar in the panel's place in the history, so the first Back still leaves the page.
        frame.contentWindow.location.replace(frame.src);
        replaced = !!window.MutationObserver;
      } catch (ignore) { /* Removing srcdoc below loads it instead. */ }
      if (replaced) {
        // srcdoc stays until a page script picks another calendar. Removing it then loads that address, as before.
        new window.MutationObserver(function (records, watcher) {
          watcher.disconnect();
          frame.removeAttribute('srcdoc');
        }).observe(frame, { attributes: true, attributeFilter: ['src'] });
      } else {
        frame.removeAttribute('srcdoc');
      }
      frame.dispatchEvent(new Event('calendar-open'));
      if (focus) frame.focus({ preventScroll: true });
    }

    function open(fromPanel) {
      if (fromPanel) focus = true;
      if (opening || !frame.hasAttribute('data-calendar-hold')) return;
      opening = true;
      withEmbed(safe(release));
    }

    var resize = safe(measure);
    var bind = safe(function () {
      var doc = frame.contentDocument;
      // The panel link was followed before this script ran. Reload it here at full size with embed.js.
      if (!doc) { open(false); return; }
      var panel = doc.querySelector('main');
      if (!panel || card === panel) return;
      card = panel;
      card.querySelector('a').addEventListener('click', safe(function (event) {
        if (modified(event)) return;
        open(true);
        event.preventDefault();
      }));
      measure();
      if (window.ResizeObserver) {
        observer = new window.ResizeObserver(resize);
        observer.observe(card);
      }
    });
    frame.addEventListener('load', bind);
    window.addEventListener('resize', resize);
    bind();

    function covers(target) {
      if (!target || /^(main|content|main-content|wp--skip-link--target)$/i.test(target.id)) return false;
      if (target === frame) return true;
      // On the referral pages the heading directly precedes the iframe in the main page section.
      if (target === frame.previousElementSibling && /^H[1-6]$/.test(target.tagName)) return true;
      return section && !section.matches('.default-page-section') && section.contains(target);
    }
    return { open: open, covers: covers, section: section };
  }

  function modified(event) {
    return event.button > 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey;
  }

  // These two Book controls otherwise land at the top of a service page.
  function markBookLinks() {
    var links = document.querySelectorAll('a.revslider-btn-primary, .wph-srow a.bk');
    Array.prototype.forEach.call(links, function (link) {
      if (link.origin !== location.origin || link.hash || !/^\s*book\b/i.test(link.textContent)) return;
      if (/^\/travel-clinic(?:-manchester)?\/?$/.test(link.pathname)) link.hash = 'travel-health-calendar';
      if (/^\/medical-cannabis\/?$/.test(link.pathname)) link.hash = 'booking-widget';
    });
  }

  function init() {
    markBookLinks();
    var frames = document.querySelectorAll('iframe[data-calendar-hold][srcdoc]');
    if (!frames.length) return;
    var calendars = Array.prototype.map.call(frames, calendar);

    function request(target) {
      var found = false;
      calendars.forEach(function (item) {
        if (item.covers(target)) {
          found = true;
          // Let inline handlers and delegated choosers finish writing src first.
          window.setTimeout(safe(function () { item.open(false); }), 0);
        }
      });
      return found;
    }

    function byId(id) {
      return id && request(document.getElementById(id));
    }

    function byHash(hash) {
      return hash && byId(decodeURIComponent(hash.slice(1)));
    }

    function click(event) {
      if (modified(event)) return;
      var control = event.target.closest('a, button, [data-wph-panel], [onclick]');
      if (!control) return;
      if (byId(control.getAttribute('data-wph-panel'))) return;
      if (control.matches('[data-route]')) { request(control); return; }
      if (control.matches('[data-book-code], #bt-help-choosing, #bt-help-choosing-top, .bt-featured-btn, #bt-booking-selected')) {
        byId('blood-testing-calendar');
        return;
      }
      if (control.matches('.pharmfirst-condition-book[data-acuity-type]')) {
        byId('pharmfirst-book');
        return;
      }
      if (/\b(?:scrollToBooking|switchBookingAge|switchBookingFormat)\s*\(/.test(control.getAttribute('onclick') || '')) {
        byId('booking-widget');
        return;
      }
      // A different query can select another appointment on the server. Only the destination opens it.
      if (control.hash && control.origin === location.origin && control.pathname === location.pathname &&
          control.search === location.search && (!control.target || control.target === '_self')) {
        byHash(control.hash);
      }
    }

    document.addEventListener('click', safe(click), true);
    document.addEventListener('change', safe(function (event) {
      if (event.target.matches('.wph-quick select')) request(event.target);
    }), true);
    window.addEventListener('hashchange', safe(function () { byHash(location.hash); }));

    // A precise fragment wins over a general marker on the two calendar page.
    if (byHash(location.hash)) return;
    var params = new URLSearchParams(location.search);
    var book = /^\/book-appointment\/?$/.test(location.pathname);
    var referrer = book && document.referrer && new URL(document.referrer);
    var internal = referrer && referrer.origin === location.origin &&
      referrer.pathname.replace(/\/$/, '') !== location.pathname.replace(/\/$/, '');
    // The Pharmacy Help chat marks its booking links with ath_fd=booking and sends no referrer.
    var marked = book && (params.get('yf_from') || params.get('booking') || params.get('ath_fd') === 'booking');
    if (params.get('via') || params.get('service') || params.get('appointmentType') ||
        params.get('appointmentType[]') || marked || internal) {
      if (params.get('via') === 'sc' && byId('certificate-appointments')) return;
      calendars[0].open(false);
    } else if (params.get('booking')) {
      calendars.forEach(function (item) {
        if (item.section && item.section.matches('.wph-quick')) item.open(false);
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', safe(init));
  } else {
    safe(init)();
  }
})();
