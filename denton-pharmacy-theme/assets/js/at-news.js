/*
 * Newsletter sign up form in the footer (19 Dec 2026). The same file is used on every AT Health site.
 *
 * Without this script the form still works: it opens Mailchimp's own page in a new tab.
 * With it, the answer shows in the same place. Mailchimp only answers by way of a script, so that
 * script runs inside a sandboxed frame with no access to this page, its cookies or the basket. It is
 * asked for only when someone presses Sign up, and Mailchimp is not told which page they were on.
 */
(function () {
  'use strict';

  function ask(form, done) {
    var query = new URLSearchParams(new FormData(form)).toString();
    var url = form.action.replace('/subscribe/post?', '/subscribe/post-json?') + '&' + query + '&c=atNews';
    var frame = document.createElement('iframe');
    var timer;

    function finish(answer) {
      window.clearTimeout(timer);
      window.removeEventListener('message', heard);
      frame.remove();
      done(answer);
    }
    function heard(event) {
      if (event.source === frame.contentWindow) { finish(event.data || {}); }
    }

    frame.hidden = true;
    frame.setAttribute('sandbox', 'allow-scripts');
    frame.srcdoc = '<meta name="referrer" content="no-referrer">' +
      '<script>function atNews(r){parent.postMessage({result:r.result,msg:String(r.msg)},"*")}</' + 'script>' +
      '<script src="' + url.replace(/&/g, '&amp;').replace(/"/g, '&quot;') + '" onerror="atNews({result:0})"></' + 'script>';
    window.addEventListener('message', heard);
    timer = window.setTimeout(function () { finish({}); }, 20000);
    document.body.appendChild(frame);
  }

  Array.prototype.forEach.call(document.querySelectorAll('.at-news-form'), function (form) {
    var box = form.closest('.at-news');
    var button = form.querySelector('button');
    var error = box.querySelector('.at-news-error');
    var thanks = box.querySelector('.at-news-done');

    form.addEventListener('submit', function (event) {
      event.preventDefault();
      if (button.disabled) { return; }
      button.disabled = true;
      error.hidden = true;
      ask(form, function (answer) {
        button.disabled = false;
        // Someone already on the list sees the same message, so the form never tells a stranger who is on it.
        if (answer.result === 'success' || /already subscribed/i.test(answer.msg || '')) {
          form.reset();
          Array.prototype.forEach.call(box.children, function (part) { part.hidden = part !== thanks; });
          thanks.focus();
        } else {
          error.hidden = false;
        }
      });
    });
  });
}());
