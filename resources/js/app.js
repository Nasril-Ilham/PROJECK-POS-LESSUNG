document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
    const inputId = toggle.getAttribute('aria-controls');
    const passwordInput = inputId ? document.getElementById(inputId) : null;

    if (!(passwordInput instanceof HTMLInputElement)) {
        return;
    }

    toggle.addEventListener('click', () => {
        const isVisible = passwordInput.type === 'text';

        passwordInput.type = isVisible ? 'password' : 'text';
        toggle.setAttribute('aria-pressed', String(!isVisible));
        toggle.setAttribute(
            'aria-label',
            isVisible ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi',
        );
    });
});

const logoutDialog = document.querySelector('[data-logout-dialog]');

if (logoutDialog instanceof HTMLDialogElement) {
    document.querySelectorAll('[data-logout-open]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            logoutDialog.showModal();
        });
    });

    logoutDialog.querySelectorAll('[data-close-logout]').forEach((button) => {
        button.addEventListener('click', () => {
            logoutDialog.close();
        });
    });

    logoutDialog.addEventListener('click', (event) => {
        if (event.target === logoutDialog) {
            logoutDialog.close();
        }
    });
}

const receiptDialog = document.querySelector('[data-receipt-dialog]');
const receiptContent = receiptDialog?.querySelector('[data-receipt-content]');
const printReceiptButton = receiptDialog?.querySelector('[data-print-receipt]');

if (receiptDialog instanceof HTMLDialogElement) {
    receiptDialog.querySelectorAll('[data-close-receipt]').forEach((button) => {
        button.addEventListener('click', () => {
            receiptDialog.close();
        });
    });

    receiptDialog.addEventListener('click', (event) => {
        if (event.target === receiptDialog) {
            receiptDialog.close();
        }
    });

    printReceiptButton?.addEventListener('click', () => {
        const clearPrintMode = () => {
            document.body.classList.remove('printing-receipt');
        };

        document.body.classList.add('printing-receipt');
        window.addEventListener('afterprint', clearPrintMode, { once: true });
        window.print();
    });
}

const menuCatalog = document.querySelector('[data-menu-catalog]');
const cartPanel = document.querySelector('[data-pos-cart]');

if (menuCatalog instanceof HTMLElement && cartPanel instanceof HTMLElement) {
    const searchInput = document.querySelector('[data-menu-search]');
    const categoryFilters = [...document.querySelectorAll('[data-category-filter]')];
    const productCards = [...menuCatalog.querySelectorAll('[data-menu-card]')];
    const noResults = document.querySelector('[data-menu-no-results]');
    const cartEmpty = cartPanel.querySelector('[data-cart-empty]');
    const cartList = cartPanel.querySelector('[data-cart-list]');
    const subtotalOutput = cartPanel.querySelector('[data-cart-subtotal]');
    const totalOutput = cartPanel.querySelector('[data-cart-total]');
    const clearCartButton = cartPanel.querySelector('[data-cart-clear]');
    const processOrderButton = cartPanel.querySelector('[data-process-order]');
    const cartNotice = cartPanel.querySelector('[data-cart-notice]');
    const customerNameInput = cartPanel.querySelector('[data-customer-name]');
    const cashPaymentDetails = cartPanel.querySelector('[data-cash-details]');
    const cashReceivedInput = cartPanel.querySelector('[data-cash-received]');
    const changeAmountOutput = cartPanel.querySelector('[data-change-amount]');
    const cart = new Map();
    let activeCategory = '*';
    let paymentMethod = 'QRIS';
    let orderStatus = 'Diproses';

    const formatRupiah = (amount) => `Rp ${amount.toLocaleString('id-ID')}`;

    const createReceiptRow = (label, value) => {
        const row = document.createElement('div');
        row.className = 'flex justify-between gap-gutter-sm';

        const term = document.createElement('dt');
        term.textContent = label;

        const description = document.createElement('dd');
        description.className = 'text-right';
        description.textContent = value;

        row.append(term, description);

        return row;
    };

    const createOrderReceipt = (order) => {
        const receipt = document.createElement('article');
        receipt.className = 'mx-auto max-w-lg bg-white p-gutter-lg text-on-surface';

        const header = document.createElement('header');
        header.className = 'border-b border-outline-variant pb-gutter-md text-center';

        const brand = document.createElement('p');
        brand.className = 'type-title-md';
        brand.textContent = 'LessungCoffee';

        const title = document.createElement('p');
        title.className = 'mt-gutter-xs type-label-md';
        title.textContent = 'Struk Pesanan';
        header.append(brand, title);

        const details = document.createElement('dl');
        details.className = 'space-y-gutter-xs border-b border-outline-variant py-gutter-md type-label-md';
        details.append(
            createReceiptRow('Kode', order.kode_order),
            createReceiptRow('Pelanggan', order.nama_pelanggan || 'Pelanggan Umum'),
            createReceiptRow('Waktu', `${order.waktu_order} WIB`),
            createReceiptRow('Pembayaran', order.metode_bayar),
            createReceiptRow('Status', order.status_order),
        );

        const items = document.createElement('div');
        items.className = 'space-y-gutter-xs border-b border-dashed border-outline-variant py-gutter-md';
        order.items.forEach((item) => {
            const row = document.createElement('div');
            row.className = 'flex justify-between gap-gutter-sm type-body-md';

            const name = document.createElement('span');
            name.textContent = `${item.qty}x ${item.nama_menu}`;

            const subtotal = document.createElement('span');
            subtotal.textContent = formatRupiah(item.subtotal_item);
            row.append(name, subtotal);
            items.append(row);
        });

        const totals = document.createElement('dl');
        totals.className = 'space-y-gutter-xs pt-gutter-md type-label-md';
        totals.append(
            createReceiptRow('Subtotal', formatRupiah(order.subtotal)),
            createReceiptRow('Total', formatRupiah(order.total_bayar)),
        );

        if (order.metode_bayar === 'Cash') {
            totals.append(
                createReceiptRow('Uang diterima', formatRupiah(order.uang_bayar)),
                createReceiptRow('Kembalian', formatRupiah(order.kembalian)),
            );
        }

        receipt.append(header, details, items, totals);

        return receipt;
    };

    const parseCashAmount = (value) => {
        const normalizedValue = value.trim();
        const isPlainInteger = /^\d+$/.test(normalizedValue);
        const isGroupedInteger = /^\d{1,3}(?:\.\d{3})+$/.test(normalizedValue);

        if (!isPlainInteger && !isGroupedInteger) {
            return null;
        }

        const amount = Number(normalizedValue.replace(/\./g, ''));

        return Number.isSafeInteger(amount) ? amount : null;
    };

    const updateCashPaymentDetails = (subtotal) => {
        const isCashPayment = paymentMethod === 'Cash';

        if (cashPaymentDetails instanceof HTMLElement) {
            cashPaymentDetails.hidden = !isCashPayment;
        }

        if (!(cashReceivedInput instanceof HTMLInputElement)
            || !(changeAmountOutput instanceof HTMLElement)) {
            return;
        }

        const amountReceived = parseCashAmount(cashReceivedInput.value);
        const hasValidAmount = amountReceived !== null;

        changeAmountOutput.hidden = !isCashPayment || !hasValidAmount;

        if (hasValidAmount) {
            const difference = amountReceived - subtotal;
            changeAmountOutput.textContent = difference >= 0
                ? `Kembalian: ${formatRupiah(difference)}`
                : `Kurang: ${formatRupiah(Math.abs(difference))}`;
        }
    };

    const updateCatalog = () => {
        const searchTerm = searchInput instanceof HTMLInputElement
            ? searchInput.value.trim().toLocaleLowerCase('id-ID')
            : '';
        let visibleCount = 0;

        productCards.forEach((card) => {
            const matchesCategory = activeCategory === '*' || card.dataset.menuCategory === activeCategory;
            const matchesSearch = (card.dataset.menuName || '').toLocaleLowerCase('id-ID').includes(searchTerm);
            const isVisible = matchesCategory && matchesSearch;

            card.hidden = !isVisible;
            visibleCount += Number(isVisible);
        });

        if (noResults instanceof HTMLElement) {
            noResults.hidden = visibleCount > 0 || productCards.length === 0;
        }
    };

    const updateCart = () => {
        if (!(cartList instanceof HTMLElement)
            || !(cartEmpty instanceof HTMLElement)
            || !(subtotalOutput instanceof HTMLElement)
            || !(totalOutput instanceof HTMLElement)
            || !(clearCartButton instanceof HTMLButtonElement)
            || !(processOrderButton instanceof HTMLButtonElement)) {
            return;
        }

        cartList.replaceChildren();
        cartEmpty.hidden = cart.size > 0;

        cart.forEach((item, id) => {
            const row = document.createElement('div');
            row.className = 'flex flex-col gap-gutter-xs py-gutter-sm';

            const heading = document.createElement('div');
            heading.className = 'flex items-start justify-between gap-gutter-xs';

            const name = document.createElement('span');
            name.className = 'min-w-0 type-label-lg';
            name.textContent = item.name;

            const lineTotal = document.createElement('span');
            lineTotal.className = 'shrink-0 type-mono-md';
            lineTotal.textContent = formatRupiah(item.price * item.quantity);
            heading.append(name, lineTotal);

            const controls = document.createElement('div');
            controls.className = 'flex items-center gap-gutter-xs';

            const minusButton = document.createElement('button');
            minusButton.type = 'button';
            minusButton.dataset.cartQuantityChange = '-1';
            minusButton.dataset.menuId = id;
            minusButton.setAttribute('aria-label', `Kurangi ${item.name}`);
            minusButton.className = 'grid size-7 place-items-center rounded-sm border border-outline-variant bg-surface-container-lowest type-label-lg transition-state hover:bg-surface-container-high';
            minusButton.textContent = '−';

            const quantity = document.createElement('span');
            quantity.className = 'min-w-6 text-center type-label-lg';
            quantity.textContent = String(item.quantity);

            const plusButton = document.createElement('button');
            plusButton.type = 'button';
            plusButton.dataset.cartQuantityChange = '1';
            plusButton.dataset.menuId = id;
            plusButton.setAttribute('aria-label', `Tambah ${item.name}`);
            plusButton.className = 'grid size-7 place-items-center rounded-sm border border-outline-variant bg-surface-container-lowest type-label-lg transition-state hover:bg-surface-container-high';
            plusButton.textContent = '+';

            controls.append(minusButton, quantity, plusButton);
            row.append(heading, controls);
            cartList.append(row);
        });

        const subtotal = [...cart.values()].reduce((total, item) => total + item.price * item.quantity, 0);
        subtotalOutput.textContent = formatRupiah(subtotal);
        totalOutput.textContent = formatRupiah(subtotal);
        clearCartButton.disabled = cart.size === 0;
        processOrderButton.textContent = `Proses Pesanan (${paymentMethod})`;
        updateCashPaymentDetails(subtotal);
    };

    searchInput?.addEventListener('input', updateCatalog);

    categoryFilters.forEach((button) => {
        button.addEventListener('click', () => {
            activeCategory = button.dataset.categoryFilter || '*';
            categoryFilters.forEach((filter) => {
                filter.setAttribute('aria-pressed', String(filter === button));
            });
            updateCatalog();
        });
    });

    menuCatalog.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const addButton = event.target.closest('[data-cart-add]');
        const product = addButton?.closest('[data-menu-card]');

        if (!(product instanceof HTMLElement)) {
            return;
        }

        const id = product.dataset.menuId;
        const name = product.dataset.menuName;
        const price = Number(product.dataset.menuPrice);

        if (!id || !name || !Number.isSafeInteger(price) || price < 0) {
            return;
        }

        const existingItem = cart.get(id);
        cart.set(id, {
            name,
            price,
            quantity: existingItem ? existingItem.quantity + 1 : 1,
        });
        if (cartNotice instanceof HTMLElement) {
            cartNotice.textContent = '';
        }
        updateCart();
    });

    cartList?.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const button = event.target.closest('[data-cart-quantity-change]');
        const id = button?.getAttribute('data-menu-id');
        const quantityChange = Number(button?.getAttribute('data-cart-quantity-change'));
        const item = id ? cart.get(id) : null;

        if (!id || !item || !Number.isSafeInteger(quantityChange)) {
            return;
        }

        const nextQuantity = item.quantity + quantityChange;
        if (nextQuantity < 1) {
            cart.delete(id);
        } else {
            cart.set(id, { ...item, quantity: nextQuantity });
        }
        updateCart();
    });

    clearCartButton?.addEventListener('click', () => {
        cart.clear();
        if (cartNotice instanceof HTMLElement) {
            cartNotice.textContent = '';
        }
        updateCart();
    });

    cartPanel.querySelectorAll('[data-payment-choice]').forEach((button) => {
        button.addEventListener('click', () => {
            paymentMethod = button.getAttribute('data-payment-choice') || 'QRIS';
            cartPanel.querySelectorAll('[data-payment-choice]').forEach((choice) => {
                choice.setAttribute('aria-pressed', String(choice === button));
            });
            updateCart();
        });
    });

    cashReceivedInput?.addEventListener('input', () => {
        if (cartNotice instanceof HTMLElement) {
            cartNotice.textContent = '';
        }
        updateCart();
    });

    cartPanel.querySelectorAll('[data-order-status]').forEach((button) => {
        button.addEventListener('click', () => {
            orderStatus = button.getAttribute('data-order-status') || 'Diproses';
            cartPanel.querySelectorAll('[data-order-status]').forEach((choice) => {
                choice.setAttribute('aria-pressed', String(choice === button));
            });
        });
    });

    processOrderButton?.addEventListener('click', async () => {
        if (cartNotice instanceof HTMLElement) {
            if (cart.size === 0) {
                cartNotice.textContent = 'Tambahkan menu ke keranjang terlebih dahulu.';
                return;
            }

            const subtotal = [...cart.values()].reduce(
                (total, item) => total + item.price * item.quantity,
                0,
            );
            const amountReceived = cashReceivedInput instanceof HTMLInputElement
                ? parseCashAmount(cashReceivedInput.value)
                : null;

            if (paymentMethod === 'Cash') {
                if (cashReceivedInput instanceof HTMLInputElement && cashReceivedInput.value.trim() === '') {
                    cartNotice.textContent = 'Masukkan jumlah uang yang diterima.';
                    cashReceivedInput?.focus();
                    return;
                }

                if (amountReceived === null) {
                    cartNotice.textContent = 'Masukkan jumlah uang dengan format 50000 atau 50.000.';
                    cashReceivedInput?.focus();
                    return;
                }

                if (amountReceived < subtotal) {
                    cartNotice.textContent = `Uang kurang: ${formatRupiah(subtotal - amountReceived)}.`;
                    cashReceivedInput?.focus();
                    return;
                }
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content');
            const orderUrl = processOrderButton instanceof HTMLButtonElement
                ? processOrderButton.dataset.orderUrl
                : null;

            if (!csrfToken || !orderUrl) {
                cartNotice.textContent = 'Form pesanan tidak siap. Muat ulang halaman dan coba lagi.';
                return;
            }

            processOrderButton.disabled = true;

            try {
                const response = await fetch(orderUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        customer_name: customerNameInput instanceof HTMLInputElement
                            ? customerNameInput.value.trim() || null
                            : null,
                        payment_method: paymentMethod,
                        order_status: orderStatus,
                        cash_received: paymentMethod === 'Cash' ? amountReceived : null,
                        items: [...cart.entries()].map(([id, item]) => ({
                            id_menu: Number(id),
                            quantity: item.quantity,
                        })),
                    }),
                });
                const result = await response.json();

                if (!response.ok) {
                    const validationMessages = Object.values(result.errors ?? {}).flat();
                    cartNotice.textContent = validationMessages[0]
                        ?? result.message
                        ?? 'Pesanan tidak dapat disimpan.';
                    return;
                }

                if (typeof result.order?.kode_order !== 'string'
                    || !Array.isArray(result.order.items)) {
                    cartNotice.textContent = 'Respons penyimpanan pesanan tidak valid. Periksa riwayat sebelum mencoba kembali.';
                    return;
                }

                cart.clear();
                if (customerNameInput instanceof HTMLInputElement) {
                    customerNameInput.value = '';
                }
                if (cashReceivedInput instanceof HTMLInputElement) {
                    cashReceivedInput.value = '';
                }
                orderStatus = 'Diproses';
                cartPanel.querySelectorAll('[data-order-status]').forEach((choice) => {
                    choice.setAttribute(
                        'aria-pressed',
                        String(choice.getAttribute('data-order-status') === orderStatus),
                    );
                });
                updateCart();
                const changeMessage = paymentMethod === 'Cash'
                    ? ` Kembalian: ${formatRupiah(result.order.kembalian)}.`
                    : '';
                cartNotice.textContent = `Pesanan ${result.order.kode_order} berhasil disimpan.${changeMessage}`;

                if (receiptDialog instanceof HTMLDialogElement
                    && receiptContent instanceof HTMLElement) {
                    receiptContent.replaceChildren(createOrderReceipt(result.order));
                    receiptDialog.showModal();
                }
            } catch {
                cartNotice.textContent = 'Tidak dapat memastikan pesanan tersimpan. Periksa koneksi dan riwayat sebelum mencoba kembali.';
            } finally {
                processOrderButton.disabled = false;
            }
        }
    });

    updateCatalog();
    updateCart();
}

const menuManagement = document.querySelector('[data-menu-management]');

if (menuManagement instanceof HTMLElement) {
    const searchInput = menuManagement.querySelector('[data-manage-search]');
    const categoryFilters = [...menuManagement.querySelectorAll('[data-manage-category]')];
    const menuRows = [...menuManagement.querySelectorAll('[data-manage-menu-row]')];
    const noResults = menuManagement.querySelector('[data-menu-no-results]');
    const notice = menuManagement.querySelector('[data-menu-management-notice]');
    const menuDialog = document.querySelector('[data-menu-dialog]');
    const deleteDialog = document.querySelector('[data-menu-delete-dialog]');
    const deleteMenuName = deleteDialog?.querySelector('[data-menu-delete-name]');
    const deleteForm = deleteDialog?.querySelector('[data-menu-delete-form]');
    const menuForm = menuDialog?.querySelector('[data-menu-form]');
    const menuMethod = menuForm?.querySelector('[data-menu-method]');
    const dialogTitle = menuDialog?.querySelector('[data-menu-dialog-title]');
    const dialogNotice = menuDialog?.querySelector('[data-menu-dialog-notice]');
    const dialogSubmit = menuDialog?.querySelector('[data-menu-dialog-submit]');
    const nameInput = menuDialog?.querySelector('#menu-name');
    const categoryInput = menuDialog?.querySelector('#menu-category');
    const priceInput = menuDialog?.querySelector('#menu-price');
    const statusInput = menuDialog?.querySelector('#menu-availability');
    const descriptionInput = menuDialog?.querySelector('#menu-description');
    let activeCategory = '*';

    const updateMenuList = () => {
        const searchTerm = searchInput instanceof HTMLInputElement
            ? searchInput.value.trim().toLocaleLowerCase('id-ID')
            : '';
        let visibleCount = 0;

        menuRows.forEach((row) => {
            const matchesCategory = activeCategory === '*' || row.dataset.menuCategory === activeCategory;
            const searchableText = `${row.dataset.menuName || ''} ${row.dataset.menuDescription || ''}`.toLocaleLowerCase('id-ID');
            const matchesSearch = searchableText.includes(searchTerm);
            const isVisible = matchesCategory && matchesSearch;

            row.hidden = !isVisible;
            visibleCount += Number(isVisible);
        });

        if (noResults instanceof HTMLTableRowElement) {
            noResults.hidden = visibleCount > 0 || menuRows.length === 0;
        }
    };

    searchInput?.addEventListener('input', updateMenuList);

    categoryFilters.forEach((button) => {
        button.addEventListener('click', () => {
            activeCategory = button.getAttribute('data-manage-category') || '*';
            categoryFilters.forEach((filter) => {
                filter.setAttribute('aria-pressed', String(filter === button));
            });
            updateMenuList();
        });
    });

    menuManagement.addEventListener('click', (event) => {
        if (!(event.target instanceof Element) || !(notice instanceof HTMLElement)) {
            return;
        }

        const actionButton = event.target.closest('[data-menu-action]');
        if (!actionButton) {
            return;
        }

        const action = actionButton.getAttribute('data-menu-action');
        const menuName = actionButton.getAttribute('data-menu-name');

        if (action === 'add' && menuDialog instanceof HTMLDialogElement
            && menuForm instanceof HTMLFormElement) {
            const storeUrl = menuForm.dataset.storeUrl;
            if (!storeUrl || !(menuMethod instanceof HTMLInputElement)) {
                notice.textContent = 'Form menu tidak dapat disiapkan.';
                return;
            }

            menuForm.reset();
            menuForm.action = storeUrl;
            menuMethod.value = '';
            menuMethod.disabled = true;
            if (dialogTitle instanceof HTMLElement) {
                dialogTitle.textContent = 'Tambah Menu Baru';
            }
            if (dialogSubmit instanceof HTMLButtonElement) {
                dialogSubmit.textContent = 'Simpan Menu';
            }
            if (dialogNotice instanceof HTMLElement) {
                dialogNotice.textContent = '';
            }
            menuDialog.showModal();
        } else if (action === 'edit' && menuDialog instanceof HTMLDialogElement
            && menuForm instanceof HTMLFormElement) {
            const menuRow = actionButton.closest('[data-manage-menu-row]');
            const updateUrl = actionButton.getAttribute('data-menu-update-url');

            if (!(menuRow instanceof HTMLTableRowElement)
                || !updateUrl
                || !(menuMethod instanceof HTMLInputElement)) {
                notice.textContent = 'Form edit menu tidak dapat disiapkan.';
                return;
            }

            menuForm.reset();
            menuForm.action = updateUrl;
            menuMethod.value = 'PUT';
            menuMethod.disabled = false;
            if (nameInput instanceof HTMLInputElement) {
                nameInput.value = menuRow.dataset.menuName || '';
            }
            if (categoryInput instanceof HTMLSelectElement) {
                categoryInput.value = menuRow.dataset.menuCategory || '';
            }
            if (priceInput instanceof HTMLInputElement) {
                priceInput.value = menuRow.dataset.menuPrice || '';
            }
            if (statusInput instanceof HTMLSelectElement) {
                statusInput.value = menuRow.dataset.menuStatus === 'Tersedia' ? '1' : '0';
            }
            if (descriptionInput instanceof HTMLTextAreaElement) {
                descriptionInput.value = menuRow.dataset.menuDescription || '';
            }
            if (dialogTitle instanceof HTMLElement) {
                dialogTitle.textContent = `Ubah ${menuName || 'Menu'}`;
            }
            if (dialogSubmit instanceof HTMLButtonElement) {
                dialogSubmit.textContent = 'Simpan Perubahan';
            }
            if (dialogNotice instanceof HTMLElement) {
                dialogNotice.textContent = '';
            }
            menuDialog.showModal();
        } else if (action === 'delete' && menuName) {
            const deleteUrl = actionButton.getAttribute('data-menu-delete-url');
            if (!(deleteDialog instanceof HTMLDialogElement)
                || !(deleteMenuName instanceof HTMLElement)
                || !(deleteForm instanceof HTMLFormElement)
                || !deleteUrl) {
                notice.textContent = 'Modal hapus menu tidak tersedia.';
                return;
            }

            deleteForm.action = deleteUrl;
            deleteMenuName.textContent = menuName;
            deleteDialog.showModal();
        }
    });

    deleteDialog?.querySelectorAll('[data-close-menu-delete]').forEach((button) => {
        button.addEventListener('click', () => {
            if (deleteDialog instanceof HTMLDialogElement) {
                deleteDialog.close();
            }
        });
    });

    deleteDialog?.addEventListener('click', (event) => {
        if (event.target === deleteDialog && deleteDialog instanceof HTMLDialogElement) {
            deleteDialog.close();
        }
    });

    menuDialog?.querySelectorAll('[data-close-menu-dialog]').forEach((button) => {
        button.addEventListener('click', () => {
            if (menuDialog instanceof HTMLDialogElement) {
                menuDialog.close();
            }
        });
    });

    updateMenuList();
}

const orderHistory = document.querySelector('[data-order-history]');

if (orderHistory instanceof HTMLElement) {
    const historySearchForm = orderHistory.querySelector('[data-history-search-form]');
    const historySearchInput = historySearchForm?.querySelector('[data-history-search]');
    const historyDeleteDialog = document.querySelector('[data-history-delete-dialog]');
    const historyDeleteCode = historyDeleteDialog?.querySelector('[data-history-delete-code]');
    const confirmHistoryDeleteButton = historyDeleteDialog?.querySelector('[data-confirm-history-delete]');
    let pendingHistoryDeleteForm = null;
    let searchTimeout;
    let submittedSearch = historySearchInput instanceof HTMLInputElement
        ? historySearchInput.value.trim()
        : '';

    historySearchInput?.addEventListener('input', () => {
        if (!(historySearchForm instanceof HTMLFormElement)
            || !(historySearchInput instanceof HTMLInputElement)) {
            return;
        }

        window.clearTimeout(searchTimeout);
        if (historySearchInput.value.trim() === submittedSearch) {
            return;
        }

        searchTimeout = window.setTimeout(() => {
            historySearchForm.requestSubmit();
        }, 450);
    });

    historySearchForm?.addEventListener('submit', () => {
        window.clearTimeout(searchTimeout);
        if (historySearchInput instanceof HTMLInputElement) {
            submittedSearch = historySearchInput.value.trim();
        }
    });

    orderHistory.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const deleteButton = event.target.closest('[data-order-delete-open]');
        const deleteForm = deleteButton?.closest('[data-order-delete-form]');

        if (deleteForm instanceof HTMLFormElement
            && historyDeleteDialog instanceof HTMLDialogElement
            && historyDeleteCode instanceof HTMLElement) {
            pendingHistoryDeleteForm = deleteForm;
            historyDeleteCode.textContent = deleteButton.getAttribute('data-order-code') || '';
            historyDeleteDialog.showModal();
            return;
        }

        const receiptButton = event.target.closest('[data-receipt-open]');
        const orderCard = receiptButton?.closest('[data-order-card]');
        const receiptTemplate = orderCard?.querySelector('[data-receipt-template]');

        if (receiptTemplate instanceof HTMLTemplateElement
            && receiptContent instanceof HTMLElement
            && receiptDialog instanceof HTMLDialogElement) {
            receiptContent.replaceChildren(receiptTemplate.content.cloneNode(true));
            receiptDialog.showModal();
        }
    });

    historyDeleteDialog?.querySelectorAll('[data-close-history-delete]').forEach((button) => {
        button.addEventListener('click', () => {
            pendingHistoryDeleteForm = null;
            if (historyDeleteDialog instanceof HTMLDialogElement) {
                historyDeleteDialog.close();
            }
        });
    });

    historyDeleteDialog?.addEventListener('click', (event) => {
        if (event.target === historyDeleteDialog && historyDeleteDialog instanceof HTMLDialogElement) {
            pendingHistoryDeleteForm = null;
            historyDeleteDialog.close();
        }
    });

    confirmHistoryDeleteButton?.addEventListener('click', () => {
        if (!(pendingHistoryDeleteForm instanceof HTMLFormElement)) {
            return;
        }

        const formToSubmit = pendingHistoryDeleteForm;
        pendingHistoryDeleteForm = null;
        if (historyDeleteDialog instanceof HTMLDialogElement) {
            historyDeleteDialog.close();
        }
        formToSubmit.requestSubmit();
    });
}
