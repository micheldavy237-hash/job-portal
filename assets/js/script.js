document.querySelector('.menu-toggle')?.addEventListener('click', () => {
    document.querySelector('.nav-links')?.classList.toggle('open');
});

document.querySelectorAll('[data-confirm]').forEach(button => {
    button.addEventListener('click', event => {
        if (!confirm(button.dataset.confirm)) event.preventDefault();
    });
});

const toast = document.querySelector('[data-auto-hide]');
if (toast) setTimeout(() => toast.remove(), 4000);
