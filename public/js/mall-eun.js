(function () {
    'use strict';

    const ready = (callback) => {
        if (document.readyState !== 'loading') callback();
        else document.addEventListener('DOMContentLoaded', callback);
    };

    ready(() => {
        document.body.classList.add('js-ready');

        document.querySelectorAll('.legacy-menu-toggle').forEach((button) => {
            button.addEventListener('click', () => {
                const group = button.closest('.legacy-menu-group');
                if (group) group.classList.toggle('open');
            });
        });

        const sidebarButton = document.querySelector('.legacy-sidebar-button');
        if (sidebarButton) {
            sidebarButton.addEventListener('click', () => {
                document.body.classList.toggle('sidebar-collapsed');
            });
        }

        document.querySelectorAll('[data-modal-target]').forEach((button) => {
            button.addEventListener('click', () => {
                const selector = button.getAttribute('data-modal-target');
                const modal = selector ? document.querySelector(selector) : null;
                if (modal) modal.classList.add('show');
            });
        });

        document.querySelectorAll('[data-modal-close]').forEach((button) => {
            button.addEventListener('click', () => {
                const modal = button.closest('.legacy-modal-backdrop');
                if (modal) modal.classList.remove('show');
            });
        });

        document.querySelectorAll('.legacy-modal-backdrop').forEach((modal) => {
            modal.addEventListener('click', (event) => {
                if (event.target === modal) modal.classList.remove('show');
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            document.querySelectorAll('.legacy-modal-backdrop.show').forEach((modal) => {
                modal.classList.remove('show');
            });
        });

        const masterCheckbox = document.getElementById('check-all-products');
        if (masterCheckbox) {
            masterCheckbox.addEventListener('change', () => {
                document.querySelectorAll('.product-checkbox').forEach((checkbox) => {
                    checkbox.checked = masterCheckbox.checked;
                });
            });
        }

        const barcodeButton = document.getElementById('barcode-button');
        if (barcodeButton) {
            barcodeButton.addEventListener('click', () => {
                const ids = Array.from(document.querySelectorAll('.product-checkbox:checked')).map((checkbox) => checkbox.value);
                if (!ids.length) {
                    alert('Pilih minimal satu produk.');
                    return;
                }
                const barcodeUrl = window.mallEunConfig && window.mallEunConfig.barcodeUrl ? window.mallEunConfig.barcodeUrl : barcodeButton.dataset.barcodeUrl;
                if (barcodeUrl) window.open(`${barcodeUrl}?ids=${ids.join(',')}`, '_blank');
            });
        }

        const bulkDeleteForm = document.getElementById('bulk-delete-form');
        if (bulkDeleteForm) {
            bulkDeleteForm.addEventListener('submit', (event) => {
                const checked = document.querySelectorAll('.product-checkbox:checked');
                if (!checked.length) {
                    event.preventDefault();
                    alert('Pilih produk yang akan dihapus.');
                    return;
                }
                if (!confirm('Hapus produk yang dipilih?')) event.preventDefault();
            });
        }

        document.querySelectorAll('.qty-inline input[type="number"]').forEach((input) => {
            input.addEventListener('change', () => {
                const min = Number(input.min || 1);
                const max = Number(input.max || 999999);
                const value = Number(input.value || min);
                input.value = Math.min(Math.max(value, min), max);
            });
        });

        document.querySelectorAll('.alert').forEach((alertBox) => {
            window.setTimeout(() => {
                alertBox.classList.add('is-hiding');
                window.setTimeout(() => alertBox.remove(), 260);
            }, 4500);
        });
    });
})();
