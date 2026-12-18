(function () {
  'use strict';

  var form    = document.getElementById('npreg-form');
  if (!form) return;

  var card    = form.closest('.npreg-form-card');
  var success = document.getElementById('npreg-success');
  var errorEl = document.getElementById('npreg-error');
  var btn     = form.querySelector('.npreg-submit-btn');
  var btnText = form.querySelector('.npreg-submit-label');
  var origBtnText = btnText ? btnText.textContent : 'Register Now';

  // Check the current link in the browser. Cached HTML must never carry a visitor's choice.
  function advertCode() {
    if (typeof URLSearchParams !== 'function') return '';
    var params = new URLSearchParams(window.location.search);
    if (typeof params.getAll !== 'function' || typeof params.forEach !== 'function') return '';
    var ambiguous = false;
    params.forEach(function (value, key) {
      if (/^(at_ref|utm_campaign|utm_content|utm_medium|utm_source)\[/.test(key)) ambiguous = true;
    });
    var refs = params.getAll('at_ref');
    if (ambiguous || refs.length !== 1) return '';

    // Cached pages must use the London month at both display and submission.
    var date = {};
    try {
      new Intl.DateTimeFormat('en-GB', { timeZone: 'Europe/London', year: 'numeric', month: '2-digit' })
        .formatToParts(new Date()).forEach(function (part) { date[part.type] = part.value; });
    } catch (err) {
      return ''; // Leave registration available even without time zone support.
    }
    var month = date.year + date.month;
    if (!/^[0-9]{6}$/.test(month) || month < '202612') return '';
    var original = month === '202612';
    var code = 'r27d' + (original ? '' : month);
    if (refs[0] !== code) return '';

    function matches(key, allowed) {
      var values = params.getAll(key);
      return (original && values.length === 0) || (values.length === 1 && allowed.indexOf(values[0]) !== -1);
    }
    if (!matches('utm_campaign', ['120249733230690408']) || !matches('utm_medium', ['paid_social']) ||
        !matches('utm_source', ['fb', 'ig'])) return '';
    if (original) return matches('utm_content', ['120249733230740408']) ? code : '';

    // Later advert IDs are assigned at publication. The weekly review checks the actual ID.
    var ids = params.getAll('utm_content');
    var reserved = ['120249733230690408', '120249733230700408', '120249733230710408', '120249733230740408'];
    return ids.length === 1 && /^[1-9][0-9]{5,23}$/.test(ids[0]) && reserved.indexOf(ids[0]) === -1 ? code : '';
  }

  var measure = document.getElementById('npreg-measure');
  var choice = document.getElementById('npreg-measure-choice');
  var info = document.getElementById('npreg-measure-info');
  var advert = advertCode();
  if (measure && choice && info && advert) {
    choice.checked = false;
    choice.disabled = false;
    measure.hidden = false;
    info.hidden = false;
  }

  function showError(msg) {
    if (!errorEl) return;
    errorEl.textContent = msg;
    errorEl.hidden = false;
    errorEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  function showSuccess() {
    form.hidden = true;
    if (success) {
      success.hidden = false;
      if (card) {
        card.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }
  }

  function setLoading(loading) {
    if (!btn) return;
    btn.disabled = loading;
    btn.classList.toggle('is-loading', loading);
    if (btnText) {
      btnText.textContent = loading ? 'Sending' : origBtnText;
    }
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (errorEl) errorEl.hidden = true;

    // Native required check — let browser show first invalid field
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    if (typeof window.dpNpregAjax === 'undefined') {
      showError('Form configuration error. Please refresh the page and try again.');
      return;
    }

    setLoading(true);

    var data = new FormData(form);
    // The optional box has no field name. Only an explicit choice sends the two fixed values.
    if (choice && measure && info && !info.hidden && !measure.hidden && !choice.disabled && choice.checked && advert && advertCode() === advert) {
      data.append('at_ref', advert);
      data.append('at_measure', 'yes');
    }
    var xhr  = new XMLHttpRequest();
    xhr.open('POST', window.dpNpregAjax.ajaxurl, true);
    xhr.onload = function () {
      setLoading(false);
      var res;
      try { res = JSON.parse(xhr.responseText); }
      catch (err) {
        showError('Sorry, something went wrong. Please call us instead.');
        return;
      }
      if (res && res.success) {
        showSuccess();
      } else {
        var msg = (res && res.data && res.data.message) ? res.data.message : 'Sorry, your registration could not be submitted. Please try again or call us.';
        showError(msg);
      }
    };
    xhr.onerror = function () {
      setLoading(false);
      showError('Network error. Please check your connection and try again.');
    };
    xhr.send(data);
  });
})();
