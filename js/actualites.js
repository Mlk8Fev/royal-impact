document.querySelectorAll('.news-share').forEach((share) => {
  const button = share.querySelector('[data-copy-link]');
  const input = share.querySelector('input');
  const status = share.querySelector('[data-copy-status]');

  button.addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(input.value);
      status.textContent = 'Lien copié.';
    } catch {
      input.focus();
      input.select();
      status.textContent = 'Lien sélectionné. Tu peux le copier.';
    }
  });
});

const publisher = document.querySelector('[data-publisher]');
if (publisher) {
  const category = publisher.querySelector('[data-category]');
  const eventFields = publisher.querySelector('[data-event-fields]');
  const date = eventFields.querySelector('[type=date]');
  const photos = publisher.querySelector('[data-photos]');
  const preview = publisher.querySelector('[data-photo-preview]');
  let previewUrls = [];

  function toggleEventFields() {
    const isEvent = category.value === 'event';
    eventFields.hidden = !isEvent;
    eventFields.disabled = !isEvent;
    date.required = isEvent;
  }

  category.addEventListener('change', toggleEventFields);
  toggleEventFields();

  photos.addEventListener('change', () => {
    previewUrls.forEach((url) => URL.revokeObjectURL(url));
    previewUrls = [];
    preview.replaceChildren();

    const files = Array.from(photos.files);
    const tooMany = files.length > 3;
    const tooLarge = files.some((file) => file.size > 2 * 1024 * 1024);
    const error = tooMany ? 'Sélectionne trois photos maximum.' : tooLarge ? 'Chaque photo doit peser 2 Mo maximum.' : '';
    photos.setCustomValidity(error);
    if (error) {
      const message = document.createElement('p');
      message.textContent = error;
      preview.append(message);
      return;
    }

    files.forEach((file, index) => {
      const url = URL.createObjectURL(file);
      previewUrls.push(url);
      const image = document.createElement('img');
      image.src = url;
      image.alt = index === 0 ? 'Couverture de l’article' : 'Photo ' + (index + 1);
      preview.append(image);
    });
  });
}
