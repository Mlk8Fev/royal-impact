const lightbox = document.querySelector('[data-zone-lightbox]');

if (lightbox && typeof lightbox.showModal === 'function') {
  const closeButton = lightbox.querySelector('.zone-lightbox-close');
  const image = lightbox.querySelector('img');
  const counter = lightbox.querySelector('[data-lightbox-count]');
  const navigation = lightbox.querySelector('.zone-lightbox-nav');
  const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)');
  let photos = [];
  let index = 0;
  let trigger;

  function showPhoto(offset = 0) {
    index = (index + offset + photos.length) % photos.length;
    const thumbnail = photos[index].querySelector('img');
    image.src = thumbnail.currentSrc || thumbnail.src;
    image.alt = thumbnail.alt;
    counter.textContent = (index + 1) + ' / ' + photos.length;
    if (offset && !reduceMotion.matches) {
      image.getAnimations().forEach((animation) => animation.cancel());
      image.animate([{opacity: 0.45, transform: 'translateY(-8px)'}, {opacity: 1, transform: 'none'}],
        {duration: 180, easing: 'ease-out'});
    }
  }

  function closePhoto() {
    if (!lightbox.open || lightbox.classList.contains('is-closing')) return;
    lightbox.classList.add('is-closing');
    const finish = () => {
      if (!lightbox.open) return;
      lightbox.close();
      lightbox.classList.remove('is-closing');
      trigger?.focus({preventScroll: true});
    };
    Promise.allSettled(lightbox.getAnimations().map((animation) => animation.finished)).then(finish);
  }

  document.querySelectorAll('.bio-gallery').forEach((gallery) => {
    const links = [...gallery.querySelectorAll('a:has(img)')];
    links.forEach((link, position) => {
      link.setAttribute('aria-haspopup', 'dialog');
      link.addEventListener('click', (event) => {
        if (event.metaKey || event.ctrlKey || event.altKey || event.shiftKey) return;
        event.preventDefault();
        photos = links;
        index = position;
        trigger = link;
        navigation.hidden = photos.length < 2;
        showPhoto();
        lightbox.showModal();
      });
    });
  });
  closeButton.addEventListener('click', closePhoto);
  lightbox.addEventListener('click', (event) => { if (event.target === lightbox) closePhoto(); });
  lightbox.addEventListener('cancel', (event) => { event.preventDefault(); closePhoto(); });
  lightbox.querySelector('[data-lightbox-prev]').addEventListener('click', () => showPhoto(-1));
  lightbox.querySelector('[data-lightbox-next]').addEventListener('click', () => showPhoto(1));
  lightbox.addEventListener('keydown', (event) => {
    if (!['ArrowLeft', 'ArrowRight'].includes(event.key) || photos.length < 2) return;
    event.preventDefault();
    showPhoto(event.key === 'ArrowLeft' ? -1 : 1);
  });
}
