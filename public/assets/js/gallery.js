export function initGallery(gallery) {
    const filters = gallery.querySelector('.filters');
    const grid = gallery.querySelector('.gallery-grid');
    const status = gallery.querySelector('#gallery-status');
    const buttons = [...filters.querySelectorAll('button')];
    const concepts = [...gallery.querySelectorAll('.concept')];
    const dialog = gallery.querySelector('dialog');

    function filter(category) {
        buttons.forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.filter === category)));
        concepts.forEach((concept) => {
            concept.hidden = category !== 'all' && concept.dataset.category !== category;
        });
        grid.classList.toggle('is-filtered', category !== 'all');
        status.textContent = `Показано концептів: ${concepts.filter((concept) => !concept.hidden).length}`;
    }

    buttons.forEach((button) => button.addEventListener('click', () => filter(button.dataset.filter)));
    filters.hidden = false;
    document.querySelectorAll('[data-category-link]').forEach((link) => {
        link.addEventListener('click', (event) => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            filter(link.dataset.categoryLink);
            gallery.tabIndex = -1;
            gallery.focus({ preventScroll: true });
        });
    });

    if (typeof dialog.showModal !== 'function') return;

    let opener;
    const closeButton = dialog.querySelector('.dialog-close');
    for (const concept of concepts) {
        const openButton = concept.querySelector('.concept-open');
        openButton.hidden = false;
        openButton.addEventListener('click', () => {
            opener = openButton;
            const photo = concept.querySelector('img').cloneNode();
            photo.removeAttribute('srcset');
            photo.removeAttribute('sizes');
            photo.loading = 'eager';
            dialog.querySelector('.dialog-image').replaceChildren(photo);
            dialog.querySelector('#concept-dialog-title').textContent = concept.querySelector('h3').textContent;
            dialog.querySelector('.dialog-description').textContent = concept.querySelector('.concept-description').textContent;
            dialog.showModal();
            closeButton.focus();
        });
    }

    closeButton.addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });
    dialog.addEventListener('close', () => opener?.focus());
}
