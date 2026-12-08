(function () {
  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (form.dataset.submitted === '1') { e.preventDefault(); return; }
    form.dataset.submitted = '1';
    var btn = form.querySelector('button[type="submit"]');
    if (btn) {
      setTimeout(function () {
        btn.dataset.label = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Envoi en cours…';
      }, 0);
    }
  });

  // Retour arrière du navigateur : on réactive le bouton
  window.addEventListener('pageshow', function () {
    document.querySelectorAll('form[data-submitted]').forEach(function (f) {
      delete f.dataset.submitted;
      var b = f.querySelector('button[type="submit"]');
      if (b && b.dataset.label) { b.disabled = false; b.textContent = b.dataset.label; }
    });
  });
})();