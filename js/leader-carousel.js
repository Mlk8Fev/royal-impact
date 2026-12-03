const carousel = document.querySelector('[data-carousel]');
const controls = carousel?.querySelector('[data-carousel-controls]');

if (controls) {
  const track = carousel.querySelector('[data-carousel-track]');
  const previous = controls.querySelector('[data-carousel-prev]');
  const next = controls.querySelector('[data-carousel-next]');
  const counter = controls.querySelector('[data-carousel-count]');
  const total = track.children.length;

  function position() {
    return Math.max(0, Math.min(total - 1, Math.round(track.scrollLeft / track.clientWidth) || 0));
  }

  function update() {
    const current = position();
    previous.disabled = current === 0;
    next.disabled = current === total - 1;
    const label = (current + 1) + ' / ' + total;
    if (counter.textContent !== label) counter.textContent = label;
  }

  function goTo(index) {
    const destination = Math.max(0, Math.min(total - 1, index));
    track.scrollTo({left: destination * track.clientWidth});
  }

  previous.addEventListener('click', () => goTo(position() - 1));
  next.addEventListener('click', () => goTo(position() + 1));
  track.addEventListener('scroll', update, {passive: true});
  track.addEventListener('keydown', (event) => {
    if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
    event.preventDefault();
    goTo(position() + (event.key === 'ArrowRight' ? 1 : -1));
  });
  new ResizeObserver(update).observe(track);
  update();
  controls.hidden = false;
}
