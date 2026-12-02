const adminShell = document.querySelector('[data-admin-shell]');

if (adminShell) {
  const toggle = adminShell.querySelector('[data-admin-toggle]');
  const sidebar = document.getElementById(toggle.getAttribute('aria-controls'));
  const compact = matchMedia('(max-width: 900px)');

  function setMenu(open) {
    toggle.setAttribute('aria-expanded', String(open));
    adminShell.toggleAttribute('data-menu-open', open);
  }

  adminShell.setAttribute('data-menu-ready', '');
  toggle.hidden = false;
  toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') === 'false'));
  compact.addEventListener('change', () => setMenu(false));

  document.addEventListener('pointerdown', (event) => {
    if (!sidebar.contains(event.target) && !toggle.contains(event.target)) setMenu(false);
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
      setMenu(false);
      toggle.focus();
    }
  });
}
