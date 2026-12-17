/* SeatSpark client-side helpers: progressive enhancement only.
 * The server is the source of truth; everything here can be bypassed. */
(function () {
  'use strict';

  var money = function (cents) {
    return '$' + (cents / 100).toFixed(2);
  };

  function setError(input, msg) {
    var box = document.getElementById(input.getAttribute('aria-describedby'));
    input.setAttribute('aria-invalid', msg ? 'true' : 'false');
    if (box) box.textContent = msg || '';
    return !msg;
  }

  // ---- Registration form ---------------------------------------------------
  var reg = document.getElementById('register-form');
  if (reg) {
    var rules = {
      name: function (v) { v = v.trim(); return v.length >= 1 && v.length <= 40 ? '' : 'Name must be between 1 and 40 characters.'; },
      email: function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()) ? '' : 'Please enter a valid email address.'; },
      age: function (v) { var n = Number(v); return Number.isInteger(n) && n >= 16 && n <= 120 ? '' : 'Age must be between 16 and 120.'; },
      password: function (v) { return v.length >= 8 && v.length <= 64 ? '' : 'Password must be between 8 and 64 characters.'; }
    };
    reg.addEventListener('submit', function (ev) {
      var ok = true;
      Object.keys(rules).forEach(function (name) {
        var input = reg.elements[name];
        ok = setError(input, rules[name](input.value)) && ok;
      });
      if (!ok) ev.preventDefault();
    });
  }

  // ---- Booking form: validation + live price preview ------------------------
  var book = document.getElementById('booking-form');
  if (book) {
    var qty = book.elements.qty;
    var preview = document.getElementById('price-preview');
    var price = Number(book.dataset.price);
    var fee = Number(book.dataset.fee);
    var member = book.dataset.member === '1';

    var validQty = function () {
      var n = Number(qty.value);
      return setError(qty, Number.isInteger(n) && n >= 1 && n <= 6 ? '' : 'You can book between 1 and 6 tickets per order.');
    };

    var render = function () {
      var n = Number(qty.value);
      if (!Number.isInteger(n) || n < 1 || n > 6) { preview.textContent = ''; return; }
      var sub = price * n;
      var disc = member ? Math.round(sub * 0.10) : 0;
      preview.innerHTML =
        '<div><span>Subtotal</span><span>' + money(sub) + '</span></div>' +
        (member ? '<div><span>Member discount</span><span>−' + money(disc) + '</span></div>' : '') +
        '<div><span>Service fee</span><span>' + money(fee) + '</span></div>' +
        '<div class="total"><span>Estimated total</span><span>' + money(sub - disc + fee) + '</span></div>' +
        '<p class="small muted">Promo codes are applied at checkout.</p>';
    };

    qty.addEventListener('input', function () { validQty(); render(); });
    book.addEventListener('submit', function (ev) { if (!validQty()) ev.preventDefault(); });
    render();
  }
})();
