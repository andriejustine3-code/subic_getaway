window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        window.location.reload();
    }
});

document.addEventListener('DOMContentLoaded', () => {
    /* ---------- Mobile sidebar ---------- */
    const sidebar = document.getElementById('adminSidebar');
    const backdrop = document.querySelector('[data-admin-backdrop]');
    const toggle = document.querySelector('[data-admin-toggle]');

    const closeSidebar = () => {
        sidebar?.classList.remove('open');
        backdrop?.classList.remove('is-visible');
    };

    if (toggle && sidebar) {
        toggle.addEventListener('click', () => {
            const open = sidebar.classList.toggle('open');
            backdrop?.classList.toggle('is-visible', open);
        });
    }

    backdrop?.addEventListener('click', closeSidebar);

    sidebar?.querySelectorAll('.admin-nav a').forEach((link) => {
        link.addEventListener('click', closeSidebar);
    });

    /* ---------- Image previews ---------- */
    document.querySelectorAll('[data-image-input]').forEach((input) => {
        const preview = document.querySelector(input.dataset.previewTarget);

        input.addEventListener('change', () => {
            const file = input.files?.[0];

            if (!file || !preview) {
                return;
            }

            const image = preview.querySelector('img');
            const url = URL.createObjectURL(file);

            if (image) {
                image.src = url;
            } else {
                const img = document.createElement('img');
                img.src = url;
                img.alt = 'Selected image preview';
                preview.innerHTML = '';
                preview.appendChild(img);
            }
        });
    });

    /* ---------- Auto-dismiss flash ---------- */
    window.setTimeout(() => {
        document.querySelectorAll('[data-auto-dismiss]').forEach((alert) => {
            alert.classList.add('is-hidden');
        });
    }, 6000);

    /* ---------- Confirm destructive actions ---------- */
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.dataset.confirm || 'Are you sure?';

            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
});
