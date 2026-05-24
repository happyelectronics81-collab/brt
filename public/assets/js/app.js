(function () {
  'use strict';

  // ----- theme handling -----
  const themeKey = 'oh.theme';
  function applyTheme(t) {
    document.documentElement.setAttribute('data-theme', t);
  }
  const stored = localStorage.getItem(themeKey);
  const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
  applyTheme(stored || (prefersDark ? 'dark' : 'light'));

  function toggleTheme() {
    const current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    const next = current === 'dark' ? 'light' : 'dark';
    applyTheme(next);
    localStorage.setItem(themeKey, next);
    updateThemeButtons(next);
  }
  function updateThemeButtons(current) {
    document.querySelectorAll('[data-theme-toggle]').forEach(btn => {
      const isDark = current === 'dark';
      const icon = btn.querySelector('[data-theme-icon]');
      const label = btn.querySelector('[data-theme-label]');
      if (icon) icon.className = isDark ? 'fas fa-sun' : 'fas fa-moon';
      if (label) label.textContent = isDark ? 'Light' : 'Dark';
    });
  }

  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-theme-toggle]');
    if (btn) {
      e.preventDefault();
      toggleTheme();
    }
  });

  document.addEventListener('DOMContentLoaded', () => {
    updateThemeButtons(document.documentElement.getAttribute('data-theme'));
  });

  // ----- auto-dismiss flashes -----
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.oh-flash').forEach(el => {
      setTimeout(() => {
        el.style.transition = 'opacity .3s ease';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 350);
      }, 5000);
    });
  });

  // ----- quantity steppers -----
  document.addEventListener('click', (e) => {
    const inc = e.target.closest('[data-qty-inc]');
    const dec = e.target.closest('[data-qty-dec]');
    if (!inc && !dec) return;
    const wrap = (inc || dec).closest('[data-qty-wrap]');
    const input = wrap && wrap.querySelector('input[type="number"]');
    if (!input) return;
    const min = parseInt(input.min || '1', 10);
    let v = parseInt(input.value || '1', 10);
    if (inc) v += 1;
    if (dec) v = Math.max(min, v - 1);
    input.value = v;
    input.dispatchEvent(new Event('change', { bubbles: true }));
  });

  // ----- copy-to-clipboard -----
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-copy]');
    if (!btn) return;
    e.preventDefault();
    try {
      await navigator.clipboard.writeText(btn.dataset.copy);
      const original = btn.innerHTML;
      btn.innerHTML = '<i class="fas fa-check"></i> Copied';
      setTimeout(() => { btn.innerHTML = original; }, 1500);
    } catch {}
  });
})();
