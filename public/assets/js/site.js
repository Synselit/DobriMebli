import { initGallery } from './gallery.js';
import { initWizard } from './wizard.js';

const menuButton = document.querySelector('.menu-toggle');
const navigation = document.querySelector('.header-nav');
const compactHeader = window.matchMedia('(max-width: 840px)');

function setMenu(open) {
    menuButton.hidden = !compactHeader.matches;
    menuButton.setAttribute('aria-expanded', String(open));
    navigation.hidden = compactHeader.matches && !open;
}

setMenu(false);
compactHeader.addEventListener('change', () => {
    const focusWasInNavigation = navigation.contains(document.activeElement);
    setMenu(false);
    if (compactHeader.matches && focusWasInNavigation) menuButton.focus();
});
menuButton.addEventListener('click', () => setMenu(menuButton.getAttribute('aria-expanded') !== 'true'));

navigation.addEventListener('click', (event) => {
    const link = event.target.closest('a');
    if (!compactHeader.matches || !link) return;

    setMenu(false);
    const section = document.getElementById(link.hash.slice(1));
    section.tabIndex = -1;
    section.focus({ preventScroll: true });
});

document.querySelector('.site-header').addEventListener('keydown', (event) => {
    if (event.key !== 'Escape' || menuButton.getAttribute('aria-expanded') !== 'true') return;
    setMenu(false);
    menuButton.focus();
});

initGallery(document.querySelector('.gallery'));
initWizard(document.querySelector('[data-wizard]'));
