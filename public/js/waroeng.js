(() => {
    'use strict';

    const rupiah = (value) => 'Rp' + Math.max(0, value).toLocaleString('id-ID');

    // Konfirmasi sebelum aksi yang menghapus atau membatalkan.
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    });

    document.querySelectorAll('[data-print]').forEach((button) => button.addEventListener('click', () => window.print()));

    // Tampilkan pilihan meja hanya untuk layanan makan di tempat.
    const service = document.querySelector('[data-service]');
    if (service) {
        const sync = () => document.querySelectorAll('[data-show]').forEach((element) => {
            element.classList.toggle('d-none', element.dataset.show !== service.value);
        });
        service.addEventListener('change', sync);
        sync();
    }

    // Kembalian pada transaksi POS.
    const paid = document.querySelector('[data-change-from]');
    paid?.addEventListener('input', () => {
        document.querySelector('[data-change-out]').textContent = rupiah(Number(paid.value) - Number(paid.dataset.changeFrom));
    });

    // Layar transaksi kasir.
    const pos = document.querySelector('[data-pos]');
    if (pos) {
        const items = [...pos.querySelectorAll('[data-item]')];
        const lines = pos.querySelector('[data-pos-lines]');
        const received = pos.querySelector('[data-pos-received]');

        const render = () => {
            let total = 0;
            lines.replaceChildren();

            items.forEach((item) => {
                const quantity = Number(item.querySelector('input').value) || 0;
                if (quantity < 1) return;

                const subtotal = quantity * Number(item.dataset.price);
                total += subtotal;

                const row = document.createElement('div');
                row.className = 'd-flex justify-content-between';
                const name = document.createElement('span');
                name.textContent = `${quantity}× ${item.dataset.name}`;
                const amount = document.createElement('span');
                amount.textContent = rupiah(subtotal);
                row.append(name, amount);
                lines.append(row);
            });

            pos.querySelector('[data-pos-total]').textContent = rupiah(total);
            pos.querySelector('[data-pos-change]').textContent = rupiah(Number(received.value) - total);
        };

        items.forEach((item) => {
            const input = item.querySelector('input');
            item.querySelectorAll('[data-step]').forEach((button) => button.addEventListener('click', () => {
                const next = (Number(input.value) || 0) + Number(button.dataset.step);
                input.value = Math.min(Number(input.max), Math.max(0, next));
                render();
            }));
        });

        pos.querySelector('[data-pos-search]').addEventListener('input', (event) => {
            const term = event.target.value.toLowerCase();
            items.forEach((item) => item.classList.toggle('d-none', !item.dataset.name.toLowerCase().includes(term)));
        });

        // Enter di kolom pencarian tidak boleh langsung membayar.
        pos.querySelector('[data-pos-search]').addEventListener('keydown', (event) => {
            if (event.key === 'Enter') event.preventDefault();
        });

        pos.addEventListener('input', render);
        render();
    }

    // Muat ulang berkala untuk memantau status, kecuali pengguna sedang mengisi form.
    const live = document.querySelector('[data-autorefresh]');
    if (live) {
        window.setInterval(() => {
            const busy = ['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName);
            if (!busy && !document.hidden) window.location.reload();
        }, Number(live.dataset.autorefresh) * 1000);
    }
})();
