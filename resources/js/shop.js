export function initShop({ bindAddToCartButtons, bindWishlistButtons }) {
    const shopGrid = document.getElementById('shop-grid');
    const shopCountEl = document.querySelector('[data-shop-count]');
    const mobileFilterDrawer = document.querySelector('[data-mobile-filter-drawer]');

    document.querySelectorAll('[data-open-mobile-filters]').forEach((btn) => {
        btn.addEventListener('click', () => mobileFilterDrawer?.classList.remove('hidden'));
    });
    document.querySelectorAll('[data-close-mobile-filters]').forEach((btn) => {
        btn.addEventListener('click', () => mobileFilterDrawer?.classList.add('hidden'));
    });

    const applyShopFilters = async (form) => {
        if (!shopGrid || !form) return;
        const formData = new FormData(form);
        const params = new URLSearchParams();
        for (const [key, val] of formData.entries()) {
            if (String(val).trim() !== '') {
                params.set(key, String(val));
            }
        }

        const cleanUrl = `${form.action}${params.toString() ? '?' + params.toString() : ''}`;
        params.set('partial', '1');
        const fetchUrl = `${form.action}?${params.toString()}`;

        try {
            const res = await fetch(fetchUrl, { headers: { 'Accept': 'application/json' } });
            if (res.ok) {
                const data = await res.json();
                shopGrid.innerHTML = data.html;
                if (shopCountEl) shopCountEl.textContent = String(data.total);
                const headingEl = document.querySelector('[data-shop-heading]');
                if (headingEl && data.heading) headingEl.textContent = data.heading;
                window.history.replaceState({}, '', cleanUrl);
                bindAddToCartButtons(shopGrid);
                bindWishlistButtons(shopGrid);
            }
        } catch (err) {
            console.error('Filter error:', err);
        }
    };

    let filterDebounceTimer = null;
    document.querySelectorAll('[data-shop-filter-form]').forEach((form) => {
        form.addEventListener('change', (e) => {
            if (e.target && (e.target.name === 'min_price' || e.target.name === 'max_price')) {
                clearTimeout(filterDebounceTimer);
                filterDebounceTimer = setTimeout(() => applyShopFilters(form), 280);
                return;
            }
            applyShopFilters(form);
        });
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            applyShopFilters(form);
        });
    });

    document.querySelector('[data-shop-sort]')?.addEventListener('change', () => {
        const desktopForm = document.getElementById('shop-desktop-filters');
        if (desktopForm) applyShopFilters(desktopForm);
    });
}
