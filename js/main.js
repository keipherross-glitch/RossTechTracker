/* js/main.js: client-side features. Server-side checks still run in PHP. */

document.addEventListener('DOMContentLoaded', function () {

  /* ----- Feature 1: light/dark theme toggle (remembered between visits) ----- */
  var body = document.body;
  var toggle = document.getElementById('theme-toggle');

  function applyTheme(light) {
    body.classList.toggle('light-mode', light);
    if (toggle) {
      toggle.textContent = light ? 'Dark mode' : 'Light mode';
      toggle.setAttribute('aria-pressed', light ? 'true' : 'false');
    }
  }

  var saved = null;
  try { saved = localStorage.getItem('rt-theme'); } catch (err) { /* storage blocked */ }
  applyTheme(saved === 'light');

  if (toggle) {
    toggle.addEventListener('click', function () {
      var light = !body.classList.contains('light-mode');
      applyTheme(light);
      try { localStorage.setItem('rt-theme', light ? 'light' : 'dark'); } catch (err) { /* ignore */ }
    });
  }

  /* ----- Feature 2: live clock in the footer ----- */
  var clock = document.getElementById('live-clock');
  if (clock) {
    var tick = function () { clock.textContent = new Date().toLocaleTimeString(); };
    tick();
    setInterval(tick, 1000);
  }

  /* ----- Feature 3: register form, live password-match check ----- */
  var pw = document.getElementById('password');
  var confirmField = document.getElementById('confirm');
  var confirmError = document.getElementById('confirm-error');

  if (pw && confirmField && confirmError) {
    var checkMatch = function () {
      var mismatch = confirmField.value !== '' && pw.value !== confirmField.value;
      confirmField.setCustomValidity(mismatch ? 'Passwords do not match.' : '');
      confirmError.textContent = mismatch ? 'Passwords do not match.' : '';
    };
    pw.addEventListener('input', checkMatch);
    confirmField.addEventListener('input', checkMatch);
  }

  /* ----- Feature 4: contact form, live character counter ----- */
  var message = document.getElementById('message');
  var counter = document.getElementById('char-count');

  if (message && counter) {
    var limit = parseInt(message.getAttribute('maxlength'), 10) || 1000;
    var updateCount = function () {
      var length = message.value.length;
      counter.textContent = length + ' / ' + limit;
      // Turns red when the user is within 100 characters of the limit
      counter.classList.toggle('near-limit', length >= limit - 100);
    };
    message.addEventListener('input', updateCount);
    updateCount();
  }

    /* ----- Feature 5: contact form, stop double sending ----- */
  var contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', function () {
      var btn = contactForm.querySelector('button[type="submit"]');
      // Only lock the button when the browser's own checks have passed
      if (btn && contactForm.checkValidity()) {
        btn.disabled = true;
        btn.textContent = 'Sending...';
      }
    });
  }
  
});