// Minimal progressive enhancement: theme toggle + mobile menu + html lang.
(function () {
  var root = document.documentElement;
  try {
    var stored = localStorage.getItem('site-theme');
    if (stored === 'dark' || stored === 'light') {
      root.setAttribute('data-theme', stored);
    } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
      root.setAttribute('data-theme', 'dark');
    }
  } catch (e) {}

  document.addEventListener('click', function (ev) {
    var t = ev.target.closest('[data-theme-toggle]');
    if (t) {
      var cur = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', cur);
      try { localStorage.setItem('site-theme', cur); } catch (e) {}
      return;
    }
    var b = ev.target.closest('[data-menu-toggle]');
    if (b) {
      var nav = document.getElementById('mobile-nav');
      if (nav) nav.classList.toggle('open');
    }
  });
})();
