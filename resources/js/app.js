

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    // Fitur tampil / sembunyikan nominal
    const MASK_TEXT = 'Rp ••••••••';

    const amountState = {
        hidden: localStorage.getItem('hideAmounts') === '1',
    };

    const applyAmountVisibility = () => {
        document.querySelectorAll('.js-money').forEach((el) => {
            if (!el.dataset.full) {
                el.dataset.full = el.textContent.trim();
            }
            el.textContent = amountState.hidden ? MASK_TEXT : el.dataset.full;
        });

        document.querySelectorAll('.js-toggle-amount').forEach((btn) => {
            btn.setAttribute('aria-pressed', amountState.hidden ? 'true' : 'false');
            const label = btn.querySelector('[data-label]');
            if (label) {
                label.textContent = amountState.hidden ? 'Tampilkan nominal' : 'Sembunyikan nominal';
            }
            btn.querySelectorAll('[data-icon]').forEach((icon) => {
                const showIcon = icon.dataset.icon === (amountState.hidden ? 'show' : 'hide');
                icon.style.display = showIcon ? '' : 'none';
            });
        });
    };

    document.querySelectorAll('.js-toggle-amount').forEach((btn) => {
        btn.addEventListener('click', () => {
            amountState.hidden = !amountState.hidden;
            localStorage.setItem('hideAmounts', amountState.hidden ? '1' : '0');
            applyAmountVisibility();
        });
    });

    applyAmountVisibility();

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
