export function initCustomisation(prefersReducedMotion) {
    const customPageForm = document.querySelector('[data-custom-page-form]');
    if (!customPageForm) return;

    const isMl = document.documentElement.lang === 'ml';
    const measurementConfigs = {
        women: {
            dress: [
                { key: 'bust', label: isMl ? 'ബസ്റ്റ് (Bust)' : 'Bust', placeholder: '34' },
                { key: 'waist', label: isMl ? 'വെയ്സ്റ്റ് (Waist)' : 'Waist', placeholder: '28' },
                { key: 'hip', label: isMl ? 'ഹിപ് (Hip)' : 'Hip', placeholder: '37' },
                { key: 'shoulder', label: isMl ? 'ഷോൾഡർ (Shoulder)' : 'Shoulder', placeholder: '14.5' },
                { key: 'sleeve_length', label: isMl ? 'സ്ലീവ് നീളം' : 'Sleeve Length', placeholder: '22' },
                { key: 'dress_length', label: isMl ? 'ഡ്രസ് നീളം' : 'Dress Length', placeholder: '38' },
            ],
            leggings: [
                { key: 'waist', label: isMl ? 'വെയ്സ്റ്റ് (Waist)' : 'Waist', placeholder: '28' },
                { key: 'hip', label: isMl ? 'ഹിപ് (Hip)' : 'Hip', placeholder: '38' },
                { key: 'inseam', label: isMl ? 'ഇൻസീം (Inseam)' : 'Inseam', placeholder: '28' },
                { key: 'outseam', label: isMl ? 'ഔട്ട്സീം (Outseam)' : 'Outseam', placeholder: '39' },
            ],
            default: [
                { key: 'bust', label: isMl ? 'ബസ്റ്റ് (Bust)' : 'Bust', placeholder: '34' },
                { key: 'waist', label: isMl ? 'വെയ്സ്റ്റ് (Waist)' : 'Waist', placeholder: '28' },
                { key: 'hip', label: isMl ? 'ഹിപ് (Hip)' : 'Hip', placeholder: '37' },
                { key: 'shoulder', label: isMl ? 'ഷോൾഡർ (Shoulder)' : 'Shoulder', placeholder: '14.5' },
                { key: 'sleeve_length', label: isMl ? 'സ്ലീവ് നീളം' : 'Sleeve Length', placeholder: '22' },
            ],
        },
        men: {
            trousers: [
                { key: 'waist', label: isMl ? 'വെയ്സ്റ്റ് (Waist)' : 'Waist', placeholder: '32' },
                { key: 'hip', label: isMl ? 'ഹിപ് (Hip)' : 'Hip', placeholder: '39' },
                { key: 'inseam', label: isMl ? 'ഇൻസീം (Inseam)' : 'Inseam', placeholder: '31' },
                { key: 'outseam', label: isMl ? 'ഔട്ട്സീം (Outseam)' : 'Outseam', placeholder: '41' },
            ],
            default: [
                { key: 'chest', label: isMl ? 'ചെസ്റ്റ് (Chest)' : 'Chest', placeholder: '40' },
                { key: 'shoulder', label: isMl ? 'ഷോൾഡർ (Shoulder)' : 'Shoulder', placeholder: '17.5' },
                { key: 'waist', label: isMl ? 'വെയ്സ്റ്റ് (Waist)' : 'Waist', placeholder: '32' },
                { key: 'hip', label: isMl ? 'ഹിപ് (Hip)' : 'Hip', placeholder: '39' },
                { key: 'sleeve_length', label: isMl ? 'സ്ലീവ് നീളം' : 'Sleeve Length', placeholder: '24.5' },
                { key: 'shirt_length', label: isMl ? 'ഷർട്ട് നീളം' : 'Shirt Length', placeholder: '29' },
            ],
        },
    };

    const gridEl = document.getElementById('cp-measurements-grid');
    const genderInput = document.getElementById('cp-gender');
    const garmentInput = document.getElementById('cp-garment');

    const getUnit = () => document.querySelector('input[name="measurement_unit"]:checked')?.value || 'in';

    const renderMeasurementFields = () => {
        if (!gridEl) return;
        const gender = genderInput?.value === 'women' ? 'women' : 'men';
        const garment = garmentInput?.value || 'default';
        const unit = getUnit();
        const group = measurementConfigs[gender];
        const fields = group[garment] || group.default;

        gridEl.innerHTML = fields.map((f) => {
            const sample = unit === 'cm' ? Math.round(parseFloat(f.placeholder) * 2.54) : f.placeholder;
            return `
                <div>
                    <label class="block text-xs font-medium text-ink">${f.label} (${unit}) *</label>
                    <input
                        type="number"
                        step="0.1"
                        min="1"
                        max="300"
                        name="measurements[${f.key}]"
                        placeholder="${sample}"
                        required
                        class="mt-1 w-full border border-border bg-canvas px-3 py-2 text-xs text-ink focus:border-ink focus:outline-none"
                    >
                </div>
            `;
        }).join('');
    };

    renderMeasurementFields();

    document.querySelectorAll('input[name="measurement_unit"]').forEach((radio) => {
        radio.addEventListener('change', renderMeasurementFields);
    });

    const pickButtons = document.querySelectorAll('[data-custom-pick-product]');
    const genderFilterBtns = document.querySelectorAll('[data-custom-gender-filter]');

    genderFilterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const filter = btn.getAttribute('data-custom-gender-filter');
            genderFilterBtns.forEach((b) => {
                b.classList.remove('border-ink', 'bg-ink', 'text-white');
                b.classList.add('border-border', 'bg-canvas', 'text-ink');
            });
            btn.classList.remove('border-border', 'bg-canvas', 'text-ink');
            btn.classList.add('border-ink', 'bg-ink', 'text-white');

            pickButtons.forEach((card) => {
                const cardGender = card.getAttribute('data-gender');
                const show = filter === 'all' || cardGender === filter || (cardGender === 'unisex' && filter !== 'women');
                card.classList.toggle('hidden', !show);
            });
        });
    });

    pickButtons.forEach((card) => {
        card.addEventListener('click', () => {
            pickButtons.forEach((c) => {
                c.classList.remove('border-ink', 'ring-1', 'ring-ink', 'bg-surface/50');
                c.classList.add('border-border', 'bg-canvas');
                c.querySelector('[data-selected-badge]')?.remove();
            });

            card.classList.remove('border-border', 'bg-canvas');
            card.classList.add('border-ink', 'ring-1', 'ring-ink', 'bg-surface/50');

            document.getElementById('cp-product-id').value = card.dataset.id;
            document.getElementById('cp-gender').value = card.dataset.gender;
            document.getElementById('cp-garment').value = card.dataset.garment;
            document.getElementById('cp-preview-img').src = card.dataset.image;
            document.getElementById('cp-preview-title').textContent = card.dataset.title;
            document.getElementById('cp-preview-desc').textContent = card.dataset.description;
            document.getElementById('cp-base-price').textContent = card.dataset.price;
            document.getElementById('cp-fee-price').textContent = `Rs. ${parseFloat(card.dataset.fee || '0').toFixed(2)}`;

            const sizes = JSON.parse(card.dataset.sizes || '["XS","S","M","L","XL","XXL"]');
            if (!sizes.includes('Custom Fit')) sizes.push('Custom Fit');
            const sizeList = document.getElementById('cp-size-list');
            if (sizeList) {
                sizeList.innerHTML = sizes.map((sz, idx) => `
                    <label class="cursor-pointer">
                        <input type="radio" name="size" value="${sz}" class="peer sr-only" ${idx === 0 ? 'checked' : ''} required>
                        <span class="inline-block border border-border px-3.5 py-2 text-xs font-semibold text-ink peer-checked:border-ink peer-checked:bg-ink peer-checked:text-white">${sz}</span>
                    </label>
                `).join('');
            }

            renderMeasurementFields();
            customPageForm.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'start' });
        });
    });

    const sizeModal = document.querySelector('[data-size-guide-modal]');
    document.querySelectorAll('[data-open-size-guide]').forEach((b) => b.addEventListener('click', () => sizeModal?.classList.remove('hidden')));
    document.querySelectorAll('[data-close-size-guide]').forEach((b) => b.addEventListener('click', () => sizeModal?.classList.add('hidden')));
}
