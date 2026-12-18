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
  function matchesAdvert() {
    if (typeof URLSearchParams !== 'function') return false;
    var params = new URLSearchParams(window.location.search);
    if (typeof params.getAll !== 'function' || typeof params.forEach !== 'function') return false;
    // A bracketed parameter is another value, not a valid scalar identifier.
    var ambiguous = false;
    params.forEach(function (value, key) {
      if (/^(at_ref|utm_campaign|utm_content|utm_medium|utm_source)\[/.test(key)) ambiguous = true;
    });
    if (ambiguous) return false;
    var refs = params.getAll('at_ref');
    if (refs.length !== 1 || refs[0] !== 'r27d') return false;
    function matchesIfPresent(key, allowed) {
      var values = params.getAll(key);
      return values.length === 0 || (values.length === 1 && allowed.indexOf(values[0]) !== -1);
    }
    return matchesIfPresent('utm_campaign', ['120249733230690408']) &&
      matchesIfPresent('utm_content', ['120249733230740408']) &&
      matchesIfPresent('utm_medium', ['paid_social']) &&
      matchesIfPresent('utm_source', ['fb', 'ig']);
  }

  var measure = document.getElementById('npreg-measure');
  var choice = document.getElementById('npreg-measure-choice');
  var info = document.getElementById('npreg-measure-info');
  if (measure && choice && info && matchesAdvert()) {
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
    if (choice && measure && info && !info.hidden && !measure.hidden && !choice.disabled && choice.checked && matchesAdvert()) {
      data.append('at_ref', 'r27d');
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
