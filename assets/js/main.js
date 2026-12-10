document.addEventListener('DOMContentLoaded', () => {
    const navToggle = document.getElementById('nav-toggle');
    const primaryNav = document.getElementById('primary-nav');

    if (navToggle && primaryNav) {
        navToggle.addEventListener('click', () => {
            const isOpen = primaryNav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', String(isOpen));
        });

        primaryNav.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                primaryNav.classList.remove('is-open');
                navToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // Monthly / Annual pricing toggle
    const billingButtons = document.querySelectorAll('.billing-btn');
    const priceAmounts = document.querySelectorAll('.plan-price .amount');

    billingButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const mode = btn.dataset.billing;
            billingButtons.forEach((item) => item.classList.remove('is-active'));
            btn.classList.add('is-active');

            priceAmounts.forEach((el) => {
                const nextValue = mode === 'annual' ? el.dataset.annual : el.dataset.monthly;
                if (nextValue) {
                    el.textContent = nextValue;
                }
            });
        });
    });

    // Plan CTA pre-fills inquiry message and hidden plan input
    const planButtons = document.querySelectorAll('.select-plan-btn');
    const selectedPlanInput = document.getElementById('selected-plan');
    const messageTextarea = document.getElementById('message');

    planButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const planName = btn.dataset.plan || '';
            if (selectedPlanInput) {
                selectedPlanInput.value = planName;
            }
            if (messageTextarea && messageTextarea.value.trim() === '') {
                messageTextarea.value = `Hi QuickPOS team, we are interested in the ${planName} plan for our store.`;
            }
        });
    });

    // Interactive POS mockup category filter & live order ticket preview
    const posTabs = document.querySelectorAll('.pos-tab');
    const posSkus = document.querySelectorAll('.pos-sku');
    const ticketList = document.getElementById('pos-ticket-lines');
    const subtotalEl = document.getElementById('pos-subtotal');
    const taxEl = document.getElementById('pos-tax');
    const totalEl = document.getElementById('pos-total');

    const cart = new Map([
        ['Iced Latte', { qty: 1, price: 4.50 }],
        ['Butter Croissant', { qty: 2, price: 3.75 }],
    ]);

    function renderTicket() {
        if (!ticketList || !subtotalEl || !taxEl || !totalEl) {
            return;
        }
        ticketList.innerHTML = '';
        let subtotal = 0;

        cart.forEach((entry, name) => {
            const lineTotal = entry.qty * entry.price;
            subtotal += lineTotal;
            const li = document.createElement('li');
            const label = document.createElement('span');
            label.textContent = `${entry.qty}× ${name}`;
            const amount = document.createElement('span');
            amount.textContent = `$${lineTotal.toFixed(2)}`;
            li.appendChild(label);
            li.appendChild(amount);
            ticketList.appendChild(li);
        });

        const tax = subtotal * 0.08;
        const total = subtotal + tax;
        subtotalEl.textContent = `$${subtotal.toFixed(2)}`;
        taxEl.textContent = `$${tax.toFixed(2)}`;
        totalEl.textContent = `$${total.toFixed(2)}`;
    }

    posTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const category = tab.dataset.posCat;
            posTabs.forEach((t) => {
                t.classList.remove('is-active');
                t.setAttribute('aria-selected', 'false');
            });
            tab.classList.add('is-active');
            tab.setAttribute('aria-selected', 'true');

            posSkus.forEach((sku) => {
                const match = category === 'all' || sku.dataset.cat === category;
                sku.classList.toggle('is-hidden', !match);
            });
        });
    });

    posSkus.forEach((sku) => {
        sku.addEventListener('click', () => {
            const name = sku.dataset.name;
            const price = Number.parseFloat(sku.dataset.price || '0');
            if (!name || Number.isNaN(price)) {
                return;
            }
            const existing = cart.get(name);
            if (existing) {
                existing.qty += 1;
            } else {
                cart.set(name, { qty: 1, price });
            }
            renderTicket();
        });
    });
});

