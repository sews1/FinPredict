

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.js-confirm-edit').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();

            window.dispatchEvent(new CustomEvent('confirm-action', {
                detail: {
                    title: link.dataset.confirmTitle || 'Ubah data?',
                    message: link.dataset.confirmMessage || 'Anda akan membuka formulir perubahan data.',
                    href: link.href,
                },
            }));
        });
    });

    document.querySelectorAll('.js-confirm-delete').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            window.dispatchEvent(new CustomEvent('confirm-action', {
                detail: {
                    title: form.dataset.confirmTitle || 'Hapus data?',
                    message: form.dataset.confirmMessage || 'Data yang dihapus tidak dapat dikembalikan.',
                    form,
                },
            }));
        });
    });
});
