// GHURBO — shared front-end behaviour

document.addEventListener('DOMContentLoaded', function () {

  // ---- Mobile nav toggle ----
  var toggle = document.querySelector('.nav-toggle');
  var links = document.querySelector('.nav-links');
  if (toggle && links) {
    toggle.addEventListener('click', function () {
      links.classList.toggle('open');
    });
  }

  // ---- Signup: confirm-password check ----
  var signupForm = document.getElementById('signup-form');
  if (signupForm) {
    signupForm.addEventListener('submit', function (e) {
      var pw = document.getElementById('password');
      var confirm = document.getElementById('confirm_password');
      if (pw && confirm && pw.value !== confirm.value) {
        e.preventDefault();
        showFieldError(confirm, "Passwords don't match.");
      }
      if (pw && pw.value.length < 6) {
        e.preventDefault();
        showFieldError(pw, 'Use at least 6 characters.');
      }
    });
  }

  // ---- Booking: stop past dates & live price calc ----
  var travelDate = document.getElementById('travel_date');
  if (travelDate) {
    var today = new Date().toISOString().split('T')[0];
    travelDate.setAttribute('min', today);
  }

  var guestsInput = document.getElementById('guests');
  var priceEl = document.getElementById('live-total');
  if (guestsInput && priceEl) {
    var unitPrice = parseFloat(priceEl.getAttribute('data-unit-price') || '0');
    var recalc = function () {
      var guests = Math.max(1, parseInt(guestsInput.value, 10) || 1);
      priceEl.textContent = '৳' + (guests * unitPrice).toLocaleString();
    };
    guestsInput.addEventListener('input', recalc);
    recalc();
  }

  // ---- Destination search filter (index page) ----
  var searchInput = document.getElementById('destination-search');
  if (searchInput) {
    searchInput.addEventListener('input', function () {
      var term = searchInput.value.trim().toLowerCase();
      document.querySelectorAll('[data-search-item]').forEach(function (card) {
        var text = card.getAttribute('data-search-item').toLowerCase();
        card.style.display = text.indexOf(term) !== -1 ? '' : 'none';
      });
    });
  }
});

function showFieldError(inputEl, message) {
  var existing = inputEl.parentElement.querySelector('.js-error');
  if (existing) existing.remove();
  var msg = document.createElement('div');
  msg.className = 'hint js-error';
  msg.style.color = '#A6382B';
  msg.textContent = message;
  inputEl.parentElement.appendChild(msg);
  inputEl.focus();
}
