const menuToggle = document.querySelector('[data-menu-toggle]');
const siteHeader = document.querySelector('[data-site-header]');

menuToggle?.addEventListener('click', () => {
    const isOpen = siteHeader?.classList.toggle('open') ?? false;
    menuToggle.setAttribute('aria-expanded', String(isOpen));
});
