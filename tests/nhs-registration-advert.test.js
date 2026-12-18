// Run with node --test tests/nhs-registration-advert.test.js. No browser, network or patient data.
const test = require('node:test');
const assert = require('node:assert/strict');
const { readFileSync } = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

const branches = [
  ['bowland', 'bp', 'r27b', '120249733230700408'],
  ['denton', 'dp', 'r27d', '120249733230740408']
];

for (const [branch, prefix, code, advert] of branches) {
  const directory = path.join(__dirname, '..', branch + '-pharmacy-theme');
  const source = readFileSync(path.join(directory, 'assets/js/nhs-prescriptions-register.js'), 'utf8');
  const template = readFileSync(path.join(directory, 'page-templates/page-nhs-prescriptions-register.php'), 'utf8');
  const direct = '?at_ref=' + code;
  const full = direct + '&utm_campaign=120249733230690408&utm_content=' + advert + '&utm_medium=paid_social';

  // Run the deployed form script against a tiny synthetic form and an isolated request sink.
  function visit(search, supportParams = true, instant = '2026-12-18T12:00:00Z') {
    class Clock extends Date {
      constructor(...args) { super(...(args.length ? args : [instant])); }
    }
    let send;
    const sent = [];
    const container = { hidden: true };
    const info = { hidden: true };
    const choice = { checked: false, disabled: true };
    const config = { ajaxurl: 'https://example.test/wp-admin/admin-ajax.php' };
    const window = { location: { search }, [prefix + 'NpregAjax']: config };
    const form = {
      closest: () => null, querySelector: () => null, checkValidity: () => true,
      addEventListener(name, handler) { if (name === 'submit') send = handler; }
    };
    const elements = { 'npreg-form': form, 'npreg-measure': container, 'npreg-measure-choice': choice, 'npreg-measure-info': info };
    const document = { getElementById: id => elements[id] || null };
    class FormData {
      constructor(original) { assert.equal(original, form); this.fields = [['action', prefix + '_npreg_form']]; }
      append(key, value) { this.fields.push([key, value]); }
    }
    class XMLHttpRequest {
      open(method, url) { assert.equal(method, 'POST'); assert.equal(url, config.ajaxurl); }
      send(body) { sent.push(body.fields); }
    }
    vm.runInNewContext(source, { document, window, Date: Clock, URLSearchParams: supportParams ? URLSearchParams : undefined, FormData, XMLHttpRequest });
    assert.equal(sent.length, 0);
    assert.equal(choice.checked, false);
    assert.equal(container.hidden, info.hidden);
    return {
      visible: !container.hidden && !choice.disabled,
      submit(checked, newSearch = search, at = instant) {
        instant = at;
        window.location.search = newSearch;
        choice.checked = checked;
        send({ preventDefault() {} });
        assert.equal(sent.length, 1);
        assert.deepEqual(sent[0].shift(), ['action', prefix + '_npreg_form']);
        return sent[0];
      }
    };
  }

  test(branch + ' starts with an optional, unnamed and disabled checkbox, no automatic request URL', () => {
    const input = template.match(/<input[^>]*id="npreg-measure-choice"[^>]*>/)[0];
    assert.match(input, /type="checkbox"/);
    assert.match(input, /\bdisabled\b/);
    assert.doesNotMatch(input, /\b(checked|required|name)\b/);
    assert.match(template, /<div id="npreg-measure" hidden>/);
    assert.match(template, /<p id="npreg-measure-info" hidden>/);
    assert.match(template, /wp_nonce_field\( '[bd]p_npreg_form_nonce', '[bd]p_npreg_nonce', false \)/);
    assert.doesNotMatch(source, /\b(localStorage|sessionStorage|fbq|gtag|dataLayer)\b|document\.cookie/);
    assert.doesNotMatch(template, /\bname="(?:at_measure|at_ref|at_outcome)"/);
  });

  test(branch + ' sends only two fixed values after an explicit choice', () => {
    for (const query of [direct, full + '&utm_source=ig', full + '&utm_source=fb&fbclid=ignored', direct + '&at_measure=yes']) {
      const page = visit(query);
      assert.equal(page.visible, true);
      assert.deepEqual(page.submit(false), []);
      assert.deepEqual(visit(query).submit(true), [['at_ref', code], ['at_measure', 'yes']]);
    }
  });

  test(branch + ' uses the London calendar month and sends no other advertising details', () => {
    const zero = '2027-01-01T00:00:00Z';
    const january = full.replace(code, code + '202701').replace(advert, '120249733230990408');
    for (const source of ['fb', 'ig']) {
      const query = january + '&utm_source=' + source + '&fbclid=ignored&at_measure=yes';
      const page = visit(query, true, zero);
      assert.equal(page.visible, true);
      assert.deepEqual(page.submit(false), []);
      assert.deepEqual(visit(query, true, zero).submit(true), [['at_ref', code + '202701'], ['at_measure', 'yes']]);
      assert.deepEqual(visit(query, true, zero).submit(true, query, '2027-02-01T00:00:00Z'), []);
      assert.deepEqual(visit(query, true, zero).submit(true, query + '&utm_source=fb'), []);
      assert.equal(visit(query, true, '2026-12-31T23:59:59Z').visible, false);
      const april = query.replace('202701', '202704');
      assert.equal(visit(april, true, '2027-03-31T22:59:59Z').visible, false);
      assert.equal(visit(april, true, '2027-03-31T23:00:00Z').visible, true);
    }
  });

  test(branch + ' ignores inactive codes, missing campaign fields and reused December identifiers', () => {
    const fresh = '120249733230990408';
    const query = full.replace(code, code + '202701').replace(advert, fresh) + '&utm_source=fb';
    const options = [
      direct, full, direct + '202701', query.replace('202701', '202702'), query.replace('202701', '202612'),
      query.replace('202701', '202713'), query.replace('202701', '20271'), query.replace(code, 'r27w'),
      query.replace('&utm_source=fb', ''), query.replace('&utm_medium=paid_social', ''), query.replace('paid_social', 'cpc'),
      query.replace('source=fb', 'source=other'), query.replace('&utm_campaign=120249733230690408', ''),
      query.replace('120249733230690408', '999999'), query.replace('&utm_content=' + fresh, ''),
      query + '&utm_source=fb', query + '&utm_campaign[]=123', query + '&utm_content%5B0%5D=123',
      query + '&utm_content=' + fresh, query + '&at_ref=' + code + '202701',
      ...[advert, '120249733230710408', '120249733230690408',
        '0123456789', '12345', '1234567890123456789012345', '1234567x', '{{ad.id}}']
        .map(id => query.replace(fresh, id))
    ];
    for (const url of options) {
      const page = visit(url, true, '2027-01-15T12:00:00Z');
      assert.equal(page.visible, false, url);
      assert.deepEqual(page.submit(true), [], url);
    }
  });

  test(branch + ' still submits without measurement on unrelated, conflicting or ambiguous links', () => {
    for (const query of [
      '', '?at_measure=yes', '?at_ref=r27w', '?at_ref=R27B', '?at_ref=' + code + '%20',
      direct + '&at_ref=' + code, direct + '&at_ref=r27w', direct + '&at%5Fref=r27w',
      direct + '&at_ref%5B%5D=r27w', direct + '&utm_content[0]=999', direct + '&utm_medium[]=invalid',
      full + '&utm_campaign=999', full + '&utm_content=999', full + '&utm_source=ig&utm_source=fb',
      direct + '&utm_source=other', direct + '&utm_medium=organic', direct + '&utm_content=other',
      direct + '&utm_campaign=123', direct + '&utm_campaign=', direct + '&utm_medium=paid_social&utm_medium=paid_social'
    ]) {
      const page = visit(query);
      assert.equal(page.visible, false, query);
      assert.deepEqual(page.submit(true), [], query);
    }
    assert.deepEqual(visit(direct).submit(true, '?at_ref=r27w'), []);
    assert.deepEqual(visit(direct, false).submit(true), []);
  });
}
