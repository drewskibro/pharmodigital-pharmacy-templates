// ============================================
// BLOOD TESTING PAGE JAVASCRIPT
// ============================================

// A direct calendar link can land before the catalogue above it fills in.
// Correct that first render only. Leave history and visitor actions in control.
(function () {
  var hash = '#blood-testing-calendar';
  if (window.location.hash !== hash) return;
  var navigation = window.performance.getEntriesByType('navigation')[0];
  if (navigation && navigation.type !== 'navigate') return;

  var calendar = document.getElementById('blood-testing-calendar');
  var list = document.getElementById('tsbt-list');
  if (!calendar || !list || list.getAttribute('aria-busy') !== 'true') return;

  var frame;
  var options = { capture: true, passive: true };
  var cancelOn = ['wheel', 'touchstart', 'pointerdown', 'keydown', 'click', 'focusin', 'hashchange', 'popstate', 'pagehide'];
  function stop() {
    observer.disconnect();
    if (frame !== undefined) window.cancelAnimationFrame(frame);
    cancelOn.forEach(function (event) { window.removeEventListener(event, stop, options); });
  }

  var observer = new MutationObserver(function () {
    if (list.getAttribute('aria-busy') !== 'false') return;
    observer.disconnect();
    // Let the theme finish decorating the cards, then use its fixed header scroll margin.
    frame = window.requestAnimationFrame(function () {
      stop();
      if (window.location.hash === hash && document.activeElement === document.body) {
        calendar.scrollIntoView({ behavior: 'instant', block: 'start' });
      }
    });
  });
  observer.observe(list, { attributeFilter: ['aria-busy'] });
  cancelOn.forEach(function (event) { window.addEventListener(event, stop, options); });
})();

// ============================================
// SCROLL-TRIGGERED REVEAL ANIMATIONS
// ============================================
(function () {
  var reveals = document.querySelectorAll('.bloodtest-reveal');
  if (!reveals.length) return;

  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('bloodtest-visible');
        observer.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0,
    rootMargin: '0px 0px -60px 0px'
  });

  reveals.forEach(function (el) {
    observer.observe(el);
  });
})();

// ============================================
// FAQ ACCORDION
// ============================================
function toggleBloodTestFAQ(button) {
  const item = button.closest('.bloodtest-faq-item');
  const isActive = item.classList.contains('active');

  // Close all FAQs
  document.querySelectorAll('.bloodtest-faq-item').forEach(faq => {
    faq.classList.remove('active');
  });

  // Open clicked FAQ if it wasn't active
  if (!isActive) {
    item.classList.add('active');
  }
}

// ============================================
// BOOKING FROM FEATURED TESTS AND CATALOGUE RESULTS
// ============================================
(function () {
  var frame = document.getElementById('bt-acuity-frame');
  var calendar = document.getElementById('blood-testing-calendar');
  var selection = document.getElementById('bt-booking-selected');
  if (!frame || !calendar || !selection) return;

  var categoryUrl = frame.src;
  var catalogue = document.getElementById('blood-test-catalogue');
  var list = document.getElementById('tsbt-list');
  var appointmentTypes = catalogue ? JSON.parse(catalogue.dataset.appointmentTypes || '{}') : {};
  var generalType = '59509551';
  // Acuity "*Blood Test" form: the drop-down list (listField) and the free
  // text box (boxField). A listed test sets the list and leaves the box empty;
  // any other test sets "Another test" and puts the test in the box.
  var boxField = '19120441';
  var listField = '19561985';
  var otherTest = 'Another test (type it in the box below)';
  var listChoices = {"LIP":"Cholesterol lipid profile (LIP)","GHB":"HbA1c blood sugar test (GHB)","VTD":"Vitamin D (VTD)","TF2":"Full thyroid profile (TF2)","ISP":"Iron Status Profile (ISP)","ML7":"Well Man Premier Plus (ML7)","ML8":"Well Woman Premier Plus (ML8)","TESTP":"Testosterone Plus Profile (TESTP)","FMP":"Menopause Hormone Profile (FMP)","AL3":"Allergy Complete (AL3)","ANE":"Anaemia Profile (ANE)","AGE":"Biological age blood test (AGE)","BG":"Blood group test (BG)","SH4":"Blood test for HIV and hepatitis B and C and syphilis (SH4)","TER":"Extended male hormone profile with PSA (TER)","FIP":"Female hormone profile (FIP)","FBC":"Full blood count (FBC)","ML1":"General Health Profile (ML1)","HHP":"Heart Health Profile (HHP)","HBI":"Hepatitis B immunity (HBI)","KF":"Kidney function (KF)","LFT":"Liver function (LFT)","MHP":"Male Hormone Profile (MHP)","IMP":"Men\u0027s health blood profile with PSA (IMP)","ML2P":"Premier Health Profile (ML2P)","PR2":"Prostate profile with PSA (PR2)","MLSB":"Sports Fitness Profile (MLSB)","MLSH":"Sports Hormone Profile (MLSH)","TF":"Thyroid check TSH and free T4 (TF)","TP":"Tiredness and Fatigue Profile (TP)","NHU":"Ultimate Athlete profile with PSA (NHU)","B12":"Vitamin B12 (B12)","VP":"Vitamin Profile (VP)","VPM":"Vitamins and Minerals Profile (VPM)","WLM":"Weight and metabolic profile (WLM)","ML6":"Well Person Premier Plus (ML6)"};

  function setGeneralTest(url, test) {
    var code = String(test || '').split(' · ')[0].trim().toUpperCase();
    if (Object.prototype.hasOwnProperty.call(listChoices, code)) {
      url.searchParams.set('field:' + listField, listChoices[code]);
      url.searchParams.delete('field:' + boxField);
    } else {
      url.searchParams.set('field:' + listField, otherTest);
      url.searchParams.set('field:' + boxField, test);
    }
  }

  function bindBooking(control, type, test) {
    control.addEventListener('click', function (event) {
      event.preventDefault();
      // Keep the selection in Bowland's existing booking frame.
      var url = new URL(categoryUrl);
      url.searchParams.set('appointmentType', type);
      if (type === generalType) setGeneralTest(url, test);
      frame.src = url.href;
      selection.textContent = 'Selected: ' + test;
      var clear = document.createElement('span');
      clear.className = 'bt-booking-clear';
      clear.textContent = '✕ show all';
      selection.appendChild(clear);
      selection.hidden = false;
      selection.focus({ preventScroll: true });
      calendar.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
    });
  }

  selection.addEventListener('click', function () {
    frame.src = categoryUrl;
    selection.hidden = true;
    selection.textContent = '';
    frame.focus({ preventScroll: true });
  });

  document.querySelectorAll('.bt-featured-btn[data-test-name]').forEach(function (link) {
    var code = link.dataset.testCode;
    var test = code ? code + ' · ' + link.dataset.testName : link.dataset.testName;
    bindBooking(link, link.dataset.acuityType || appointmentTypes[code] || generalType, test);
  });

  if (!list || !catalogue) return;

  function appendBookingButton(container, label, type, test) {
    var button = document.createElement('button');
    button.type = 'button';
    button.className = 'bt-featured-btn';
    button.textContent = label;
    button.setAttribute('aria-label', label + ', ' + test);
    bindBooking(button, type, test);
    container.appendChild(button);
  }

  function addCatalogueBooking(card) {
    if (card.nodeType !== 1 || !card.matches('.tsbt-card') || card.querySelector('.bt-catalogue-actions')) return;
    var code = card.querySelector('.tsbt-code').textContent.trim();
    var name = card.querySelector('.tsbt-name').textContent.trim();
    var test = code + ' · ' + name;
    var actions = document.createElement('div');
    actions.className = 'bt-catalogue-actions';
    if (code === 'HUMA') {
      var instruction = document.createElement('p');
      instruction.textContent = 'Choose a main test, then select the Biological Age Add-on when booking.';
      actions.appendChild(instruction);
      appendBookingButton(actions, 'Book with Well Man Premier Plus', '59509699', test);
      appendBookingButton(actions, 'Book with Well Woman Premier Plus', '59509703', test);
    } else {
      appendBookingButton(actions, 'Book this test', appointmentTypes[code] || generalType, test);
    }
    card.appendChild(actions);
  }

  // The catalogue plugin replaces the result cards after every search and page change.
  new MutationObserver(function (changes) {
    changes.forEach(function (change) {
      change.addedNodes.forEach(addCatalogueBooking);
    });
  }).observe(list, { childList: true });
  Array.from(list.children).forEach(addCatalogueBooking);
})();
