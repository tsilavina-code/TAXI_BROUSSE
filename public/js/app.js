(function () {
  var sidebar = document.getElementById('sidebar');
  var menuToggle = document.querySelector('.menu-toggle');
  var sidebarBackdrop = document.querySelector('[data-sidebar-close]');

  function setSidebarOpen(isOpen) {
    if (!sidebar || !menuToggle || !sidebarBackdrop) return;
    sidebar.classList.toggle('is-open', isOpen);
    sidebarBackdrop.classList.toggle('is-visible', isOpen);
    menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    menuToggle.setAttribute('aria-label', isOpen ? 'Fermer le menu' : 'Ouvrir le menu');
    document.body.classList.toggle('sidebar-open', isOpen);
  }

  if (menuToggle) {
    menuToggle.addEventListener('click', function () {
      setSidebarOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
    });
  }

  if (sidebarBackdrop) {
    sidebarBackdrop.addEventListener('click', function () {
      setSidebarOpen(false);
    });
  }

  if (sidebar) {
    sidebar.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () { setSidebarOpen(false); });
    });
  }

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') setSidebarOpen(false);
  });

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