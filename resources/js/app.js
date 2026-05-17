import '../css/app.css';

const stockSection = document.querySelector('[data-stock-endpoint]');

if (stockSection) {
    const list = stockSection.querySelector('[data-stock-list]');
    const updatedAt = stockSection.querySelector('[data-stock-updated]');
    const endpoint = stockSection.dataset.stockEndpoint;
    const formatter = new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });
    const currencyFormatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    });

    const escapeHtml = (value) => String(value)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');

    const renderStockItems = (items) => {
        if (!items.length) {
            list.innerHTML = `
                <div class="rounded-lg border border-dashed border-zinc-300 bg-white p-6 text-sm text-zinc-600 md:col-span-2 xl:col-span-3">
                    Belum ada data stok. Setelah admin menambahkan bahan baku di dashboard, stok akan muncul di sini.
                </div>
            `;

            return;
        }

        list.innerHTML = items.map((item) => {
            const badgeClass = item.is_low_stock
                ? 'bg-red-100 text-red-800'
                : 'bg-emerald-100 text-emerald-800';
            const borderClass = item.is_low_stock ? 'border-red-200' : 'border-zinc-200';
            const name = escapeHtml(item.name);
            const unit = escapeHtml(item.unit);
            const status = escapeHtml(item.status);
            const updatedLabel = escapeHtml(item.updated_at ?? 'Belum diperbarui');
            const unitCost = currencyFormatter.format(item.unit_cost);
            const stockValue = currencyFormatter.format(item.stock_value);

            return `
                <article class="pressable rounded-lg border bg-white p-5 shadow-sm ring-1 ring-zinc-200 ${borderClass}" data-stock-card>
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-zinc-950">${name}</h3>
                            <p class="mt-1 text-sm text-zinc-500">Minimum ${formatter.format(item.minimum_stock)} ${unit}</p>
                        </div>
                        <span class="rounded-lg px-3 py-1 text-xs font-bold ${badgeClass}">${status}</span>
                    </div>
                    <div class="mt-5 flex items-end justify-between gap-4 border-b border-zinc-100 pb-4">
                        <p>
                            <span class="block text-3xl font-black text-zinc-950">${formatter.format(item.current_stock)}</span>
                            <span class="text-sm font-semibold text-zinc-500">${unit} tersedia</span>
                        </p>
                        <p class="text-right text-xs font-medium text-zinc-500">${updatedLabel}</p>
                    </div>
                    <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="font-semibold text-zinc-500">Harga satuan</dt>
                            <dd class="mt-1 font-bold text-zinc-950">${unitCost} / ${unit}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-zinc-500">Nilai stok</dt>
                            <dd class="mt-1 font-bold text-zinc-950">${stockValue}</dd>
                        </div>
                    </dl>
                </article>
            `;
        }).join('');
    };

    const renderStockSummary = (summary) => {
        const totalItems = stockSection.querySelector('[data-stock-total-items]');
        const lowItems = stockSection.querySelector('[data-stock-low-items]');
        const stockValue = stockSection.querySelector('[data-stock-value]');

        if (totalItems) {
            totalItems.textContent = summary.total_items ?? 0;
        }

        if (lowItems) {
            lowItems.textContent = summary.low_stock_items ?? 0;
        }

        if (stockValue) {
            stockValue.textContent = currencyFormatter.format(summary.inventory_value ?? 0);
        }
    };

    const refreshStock = async () => {
        const response = await fetch(endpoint, {
            headers: {
                Accept: 'application/json',
            },
        });

        if (!response.ok) {
            return;
        }

        const data = await response.json();

        renderStockItems(data.items ?? []);
        renderStockSummary(data.summary ?? {});

        if (updatedAt && data.updated_at) {
            updatedAt.textContent = data.updated_at;
        }
    };

    refreshStock();
    setInterval(refreshStock, 5000);
}
