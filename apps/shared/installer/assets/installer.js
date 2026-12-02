/* Asra installer — progressive enhancement only. The wizard works without JS. */
(function () {
  'use strict';

  document.addEventListener('submit', function (event) {
    var form = event.target;
    if (!form || form.tagName !== 'FORM') {
      return;
    }
    var button = form.querySelector('button[type="submit"]');
    if (!button) {
      return;
    }
    button.disabled = true;
    button.textContent = 'در حال بررسی…';
  });
})();
