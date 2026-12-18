const navToggle = document.querySelector('[data-nav-toggle]');
const navMenu = document.querySelector('[data-nav-menu]');

if (navToggle && navMenu) {
    const setMenuOpen = (open) => {
        navToggle.setAttribute('aria-expanded', String(open));
        navMenu.hidden = !open;
        navToggle.querySelector('.sr-only').textContent = open ? 'Fermer le menu' : 'Ouvrir le menu';
    };

    setMenuOpen(false);

    navToggle.addEventListener('click', () => {
        setMenuOpen(navToggle.getAttribute('aria-expanded') !== 'true');
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && navToggle.getAttribute('aria-expanded') === 'true') {
            setMenuOpen(false);
            navToggle.focus();
        }
    });
}

document.querySelectorAll('[data-toast]').forEach((toast) => {
    const close = toast.querySelector('[data-toast-close]');

    if (close) {
        close.addEventListener('click', () => {
            toast.hidden = true;
        });
    }

    window.setTimeout(() => {
        toast.hidden = true;
    }, 7000);
});

document.querySelectorAll('[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        const message = form.getAttribute('data-confirm');

        if (message && !window.confirm(message)) {
            event.preventDefault();
        }
    });
});
