/**
 * Offline browser regressions for the two branch themes.
 * Run with Playwright and Chromium available: node --test tests/theme-navigation-layout.test.js
 * Set CHROMIUM_PATH to use an existing headless executable.
 */
const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const { chromium } = require('playwright');

function fixture(branch, post) {
  const assets = path.join(__dirname, '..', branch + '-pharmacy-theme', 'assets');
  const read = name => fs.readFileSync(path.join(assets, name), 'utf8');
  const css = ['globals', branch + '-nav', 'pharmacy-first', 'blood-testing', 'blog']
    .map(name => read('css/' + name + '.css')).join('\n');
  const groups = ['Weight Loss', 'Travel'].map((label, i) => `
    <div class="${branch}-mobile-accordion">
      <button class="${branch}-mobile-accordion-btn">${label}</button>
      <div class="${branch}-mobile-accordion-content"><a href="#test">${i ? 'Advice' : 'Free Consultation'}</a></div>
    </div>`).join('');
  const long = 'LongHeading'.repeat(18);
  return `<!doctype html><meta charset="utf-8">
    <style>${css}
      /* Simulate the third party catalogue rules loaded after the theme. */
      .tsbt-search { display:flex }
      .tsbt-search input { min-width:280px }
      .tsbt-list { display:grid; grid-template-columns:repeat(auto-fill,minmax(320px,1fr)) }
      .tsbt-card-head { display:flex }
    </style>
    <body class="postid-${post}">
      <button id="behind">Outside</button>
      <div class="${branch}-top-actions"><button id="${branch}-search-btn">Search</button></div>
      <button class="${branch}-mobile-toggle" id="${branch}-mobile-btn">Menu</button>
      <div class="${branch}-mobile-menu" id="${branch}-mobile-menu">
        <a href="/">Home</a>${groups}
      </div>
      <div id="at-pharmacy-front-desk"></div>
      <main class="section-container">
        <div class="pharmfirst-process-visual"><div class="pharmfirst-process-visual-glow"></div></div>
        <div class="bt-featured-grid"><div class="bt-featured-name">${long}</div></div>
        <div id="blood-test-catalogue" style="padding:16px">
          <div class="tsbt-search"><input type="search"></div>
          <div class="tsbt-list"><div class="tsbt-card"><div class="tsbt-card-head">
            <span>ABC</span><h3 class="tsbt-name">${long}</h3>
          </div></div></div>
        </div>
        <div class="article-content">
          <h2>${long}</h2>
          <figure class="wp-block-table"><table>
            <thead><tr><th>Test</th><th>Details</th><th>Code</th></tr></thead>
            <tbody><tr><td>Profile</td><td><a href="#ref">${long}</a></td><td>ABC</td></tr></tbody>
          </table></figure>
        </div>
      </main>
      <script>${read('js/' + branch + '-nav.js')}</script></body>`;
}

for (const [branch, post] of [['denton', 810], ['bowland', 752]]) {
  test(branch + ' navigation, search and narrow pages', async t => {
    const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH });
    t.after(() => browser.close());
    const page = await browser.newPage({ hasTouch: true, offline: true });
    const html = fixture(branch, post);
    await page.route('**/*', route => route.request().resourceType() === 'document'
      ? route.fulfill({ contentType: 'text/html', body: html }) : route.abort());
    await page.goto('https://example.test/');
    const key = name => page.keyboard.press(name);
    const focused = selector => page.locator(selector).evaluate(el => document.activeElement === el);
    const button = '#' + branch + '-mobile-btn';
    const search = '#' + branch + '-search-btn';
    const input = '#' + branch + '-search-input';
    const groups = page.locator('.' + branch + '-mobile-accordion-btn');
    const resize = width => page.setViewportSize({ width, height: 800 });

    for (const width of [320, 390, 768, 1280]) {
      await resize(width);
      assert.equal(await page.evaluate(() => document.documentElement.scrollWidth), width);
      assert.equal(await page.evaluate(() => [
        '.pharmfirst-process-visual', '.tsbt-search', '.tsbt-list', '.tsbt-card-head',
        '.bt-featured-grid', '.wp-block-table', '.article-content'
      ].every(selector => {
        const box = document.querySelector(selector);
        return box.scrollWidth <= box.clientWidth + 1;
      })), true, 'content fits its column at ' + width);
    }

    await resize(320);
    await page.tap(button);
    // The widget may finish loading while the drawer is already open.
    await page.evaluate(() => {
      document.querySelector('#at-pharmacy-front-desk').attachShadow({ mode: 'open' }).innerHTML =
        '<style>:host{display:block}</style><button id="help">Help</button>';
    });
    await page.waitForSelector('a[href="/"]:focus');
    assert.equal(await page.isVisible('#help'), false);
    await key('Tab');
    assert.equal(await groups.first().getAttribute('aria-expanded'), 'false');
    await key('Tab');
    assert.equal(await page.evaluate(() => document.activeElement.textContent), 'Travel');
    await key('Shift+Tab');
    await key('Enter');
    assert.equal(await groups.first().getAttribute('aria-expanded'), 'true');
    await key('Tab');
    assert.equal(await page.evaluate(() => document.activeElement.textContent), 'Free Consultation');
    await groups.first().evaluate(el => el.click());
    assert.equal(await groups.first().evaluate(el => el === document.activeElement), true);
    await key('Escape');
    assert.equal(await focused(button), true);
    assert.equal(await page.locator('#help:visible').count(), 1);
    await page.tap(button);
    await page.tap(button);
    assert.equal(await page.locator('#help:visible').count(), 1);

    await resize(1280);
    await page.focus(search);
    await key('Enter');
    assert.equal(await focused(input), true);
    await page.evaluate(() => document.querySelector('#behind').focus());
    assert.equal(await focused(input), true);
    for (const direction of ['Tab', 'Shift+Tab']) {
      const cycle = direction === 'Tab' ? ['submit', 'close', 'input'] : ['close', 'submit', 'input'];
      for (const control of [...cycle, ...cycle]) {
        await key(direction);
        assert.equal(await focused('.' + branch + '-search-' + control), true);
      }
    }
    await key('Escape');
    assert.equal(await focused(search), true);
    await key('Enter');
    await page.tap('#' + branch + '-search-close');
    assert.equal(await focused(search), true);
    await key('Enter');
    await resize(320);
    await key('Escape');
    assert.equal(await focused(button), true);

    await resize(1280);
    for (const [term, result] of [
      ['  PhArMaCy FiRsT  ', '/pharmacy-first/'],
      ['NHS Services', '/nhs-services/'],
      ['Pharmacy First advice', branch === 'bowland' ? '/nhs-services/' : '/pharmacy-first/'],
      ['unmapped keyword', '/?s=unmapped+keyword']
    ]) {
      await page.tap(search);
      await page.fill(input, term);
      await Promise.all([page.waitForEvent('framenavigated'), key('Enter')]);
      await page.waitForLoadState();
      assert.equal(page.url(), 'https://example.test' + result);
    }
  });
}
