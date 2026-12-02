const siteHeader = document.querySelector('.site-header');

if (siteHeader) {
  const toggle = siteHeader.querySelector('.site-menu-toggle');
  const menu = siteHeader.querySelector('#site-menu');
  const links = siteHeader.querySelectorAll('.site-links a');

  function setMenu(open) {
    toggle.setAttribute('aria-expanded', String(open));
    menu.toggleAttribute('data-open', open);
  }

  function markCurrentLink() {
    const page = window.location.pathname.split('/').pop() || 'index.php';
    const parents = {
      'article.php': 'actualites.php',
      'zone.php': 'zones.php',
      'fairedon.php': 'ADN.php',
    };
    const current = page === 'index.php'
      ? page + (window.location.hash || '#hero')
      : (parents[page] || page);

    for (const link of links) {
      if (link.getAttribute('href') === current) {
        link.setAttribute('aria-current', page === 'index.php' ? 'location' : 'page');
      } else {
        link.removeAttribute('aria-current');
      }
    }
  }

  siteHeader.setAttribute('data-menu-ready', '');
  toggle.hidden = false;
  toggle.addEventListener('click', () => setMenu(!menu.hasAttribute('data-open')));
  menu.addEventListener('click', (event) => {
    if (event.target.closest('a')) setMenu(false);
  });
  siteHeader.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menu.hasAttribute('data-open')) {
      setMenu(false);
      toggle.focus();
    }
  });
  window.addEventListener('hashchange', markCurrentLink);
  markCurrentLink();
}
