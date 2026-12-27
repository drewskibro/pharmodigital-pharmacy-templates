// Run with node --test tests/blood-calendar-arrival.test.js. No provider or network needed.
const test = require('node:test');
const assert = require('node:assert/strict');
const { readFileSync } = require('node:fs');
const { getEventListeners } = require('node:events');
const path = require('node:path');
const vm = require('node:vm');

const fragment = '#blood-testing-calendar';
for (const branch of ['bowland', 'denton']) {
  const assets = path.join(__dirname, '..', branch + '-pharmacy-theme', 'assets');
  const source = readFileSync(path.join(assets, 'js/blood-testing.js'), 'utf8');

  test(branch + ' leaves the catalogue offset separate and hides the unused selection control', () => {
    const css = readFileSync(path.join(assets, 'css/blood-testing.css'), 'utf8');
    assert.match(css, /#blood-testing-calendar\s*\{\s*scroll-margin-top:\s*0;/);
    assert.match(css, /@media\s*\(min-width:\s*1024px\)\s*\{\s*#blood-testing-calendar\s*\{\s*scroll-margin-top:\s*0\.75rem;/);
    assert.doesNotMatch(css, /#blood-test-catalogue\s*,\s*#blood-testing-calendar/);
    assert.match(css, /\.bt-booking-selected\[hidden\]\s*\{\s*display:\s*none;/);
  });

  // Model the catalogue's busy flag and the following paint separately so a
  // visitor can interrupt either stage. No booking frame is necessary.
  function visit(hash = fragment, type = 'navigate') {
    const scrolls = [];
    const calendar = { scrollIntoView({ behavior, block }) { scrolls.push([behavior, block]); } };
    const list = { busy: 'true', getAttribute(name) { if (name === 'aria-busy') return this.busy; } };
    const elements = { 'tsbt-list': list, 'blood-testing-calendar': calendar };
    const body = {};
    const document = Object.assign(new EventTarget(), {
      body, activeElement: body, querySelectorAll: () => [], getElementById: id => elements[id] || null
    });
    let frame, observer;
    const window = Object.assign(new EventTarget(), {
      location: { hash }, performance: { getEntriesByType: () => [{ type }] },
      requestAnimationFrame(callback) { frame = callback; return 1; },
      cancelAnimationFrame(id) { if (id === 1) frame = null; }
    });
    class MutationObserver {
      constructor(callback) { this.callback = callback; }
      observe(target, options) {
        assert.equal(target, list);
        assert.ok(options.attributeFilter.includes('aria-busy'));
        observer = this;
      }
      disconnect() { observer = null; }
    }
    vm.runInNewContext(source, { document, window, MutationObserver });
    return {
      scrolls, window, document,
      busy(value) { list.busy = value; observer?.callback(); },
      paint() { const callback = frame; frame = null; callback?.(); },
      stopped() {
        assert.ok(!observer && !frame);
        assert.equal(getEventListeners(window, 'wheel').length, 0);
      }
    };
  }

  test(branch + ' corrects only the first completed catalogue render on a fresh calendar link', () => {
    const page = visit();
    page.busy('true');
    page.paint();
    page.busy('false');
    assert.deepEqual(page.scrolls, []);
    page.paint();
    page.stopped();
    page.busy('true');
    page.busy('false');
    page.paint();
    assert.deepEqual(page.scrolls, [['instant', 'start']]);
    assert.equal(page.document.activeElement, page.document.body);
  });

  test(branch + ' leaves normal visits, other links, reloads and history restoration alone', () => {
    for (const page of [visit(''), visit('#blood-test-catalogue'), visit(fragment, 'reload'), visit(fragment, 'back_forward')]) {
      page.stopped();
      page.window.location.hash = fragment;
      page.busy('false');
      page.paint();
      assert.deepEqual(page.scrolls, []);
    }
  });

  test(branch + ' yields to visitor input or navigation before the results or the paint', () => {
    for (const event of ['wheel', 'touchstart', 'pointerdown', 'keydown', 'click', 'focusin', 'hashchange', 'popstate', 'pagehide']) {
      for (const rendered of [true, false]) {
        const page = visit();
        if (rendered) page.busy('false');
        page.window.dispatchEvent(new Event(event));
        page.busy('false');
        page.paint();
        assert.deepEqual(page.scrolls, [], event);
        page.stopped();
      }
    }
  });

  test(branch + ' rechecks the fragment and existing focus at paint time', () => {
    for (const changed of ['fragment', 'focus']) {
      const page = visit();
      page.busy('false');
      if (changed === 'fragment') page.window.location.hash = '';
      else page.document.activeElement = {};
      page.paint();
      page.stopped();
      assert.deepEqual(page.scrolls, []);
    }
  });
}
