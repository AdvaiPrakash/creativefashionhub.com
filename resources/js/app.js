import Lenis from 'lenis';

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    // 1. Smooth inertia scrolling (Lenis)
    if (!prefersReducedMotion) {
        const lenis = new Lenis({
            duration: 1.1,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            smoothWheel: true,
        });

        function raf(time) {
            lenis.raf(time);
            requestAnimationFrame(raf);
        }
        requestAnimationFrame(raf);
    }

    // 2. Scroll reveal observer
    const revealEls = document.querySelectorAll('[data-reveal]');
    if (revealEls.length > 0 && !prefersReducedMotion && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const delay = entry.target.getAttribute('data-reveal-delay') || '0';
                        entry.target.style.transitionDelay = `${delay}ms`;
                        entry.target.classList.add('is-revealed');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.08, rootMargin: '0px 0px -30px 0px' }
        );
        revealEls.forEach((el) => observer.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-revealed'));
    }

    // 3. Live countdown timers ([data-countdown="YYYY-MM-DDTHH:MM:SS"])
    const countdownEls = document.querySelectorAll('[data-countdown]');
    const updateCountdowns = () => {
        const now = Date.now();
        countdownEls.forEach((el) => {
            const targetStr = el.getAttribute('data-countdown');
            const target = new Date(targetStr).getTime();
            const diff = Math.max(0, target - now);

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
            const mins = Math.floor((diff / (1000 * 60)) % 60);
            const secs = Math.floor((diff / 1000) % 60);

            const pad = (n) => String(n).padStart(2, '0');
            const dEl = el.querySelector('[data-cd-days]');
            const hEl = el.querySelector('[data-cd-hours]');
            const mEl = el.querySelector('[data-cd-mins]');
            const sEl = el.querySelector('[data-cd-secs]');

            if (dEl) dEl.textContent = pad(days);
            if (hEl) hEl.textContent = pad(hours);
            if (mEl) mEl.textContent = pad(mins);
            if (sEl) sEl.textContent = pad(secs);
        });
    };

    if (countdownEls.length > 0) {
        updateCountdowns();
        setInterval(updateCountdowns, 1000);
    }

    // 4. Hero carousel (auto-slide + manual controls)
    const heroCarousel = document.querySelector('[data-hero-carousel]');
    const heroSlides = document.querySelectorAll('[data-hero-slide]');
    const heroDots = document.querySelectorAll('[data-hero-dot]');
    const heroPrev = document.querySelector('[data-hero-prev]');
    const heroNext = document.querySelector('[data-hero-next]');

    if (heroSlides.length > 1) {
        let currentSlide = 0;
        let autoTimer = null;

        const showSlide = (idx) => {
            currentSlide = (idx + heroSlides.length) % heroSlides.length;
            heroSlides.forEach((s, i) => {
                s.classList.toggle('hidden', i !== currentSlide);
            });
            heroDots.forEach((d, i) => {
                d.classList.toggle('bg-white', i === currentSlide);
                d.classList.toggle('w-6', i === currentSlide);
                d.classList.toggle('bg-white/50', i !== currentSlide);
                d.classList.toggle('w-2', i !== currentSlide);
            });
        };

        const startAuto = () => {
            if (prefersReducedMotion || autoTimer) return;
            autoTimer = setInterval(() => showSlide(currentSlide + 1), 5000);
        };
        const stopAuto = () => {
            if (autoTimer) {
                clearInterval(autoTimer);
                autoTimer = null;
            }
        };

        heroPrev?.addEventListener('click', () => {
            stopAuto();
            showSlide(currentSlide - 1);
            startAuto();
        });
        heroNext?.addEventListener('click', () => {
            stopAuto();
            showSlide(currentSlide + 1);
            startAuto();
        });
        heroDots.forEach((dot, i) => dot.addEventListener('click', () => {
            stopAuto();
            showSlide(i);
            startAuto();
        }));

        heroCarousel?.addEventListener('mouseenter', stopAuto);
        heroCarousel?.addEventListener('mouseleave', startAuto);
        startAuto();
    }

    // 5. Category sidebar toggle on mobile/desktop
    const catToggles = document.querySelectorAll('[data-category-toggle]');
    const catMenu = document.querySelector('[data-category-menu]');
    catToggles.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!catMenu) return;
            catMenu.classList.toggle('hidden');
            const isOpen = !catMenu.classList.contains('hidden');
            catToggles.forEach((toggle) => {
                toggle.setAttribute('aria-expanded', String(isOpen));
                toggle.querySelector('[data-icon-open]')?.classList.toggle('hidden', isOpen);
                toggle.querySelector('[data-icon-close]')?.classList.toggle('hidden', !isOpen);
            });
        });
    });

    if (catMenu) {
        window.addEventListener(
            'wheel',
            (e) => {
                if (window.innerWidth < 1024) return;
                const maxScroll = catMenu.scrollHeight - catMenu.clientHeight;
                if (maxScroll <= 0) return;

                const delta = e.deltaY;
                if (delta > 0 && window.scrollY <= 2 && Math.round(catMenu.scrollTop) < maxScroll - 1) {
                    e.preventDefault();
                    e.stopPropagation();
                    catMenu.scrollTop = Math.min(maxScroll, catMenu.scrollTop + delta);
                } else if (delta < 0 && window.scrollY <= 2 && catMenu.scrollTop > 0) {
                    e.preventDefault();
                    e.stopPropagation();
                    catMenu.scrollTop = Math.max(0, catMenu.scrollTop + delta);
                }
            },
            { passive: false, capture: true }
        );
    }

    // 6. Add to Cart icon button (AJAX POST to /cart/add)
    const cartCountEl = document.querySelector('[data-cart-count]');
    const cartTotalEl = document.querySelector('[data-cart-total]');

    const bindAddToCartButtons = (root = document) => {
        root.querySelectorAll('[data-add-to-cart]').forEach((btn) => {
            if (btn.dataset.boundCart) return;
            btn.dataset.boundCart = '1';

            btn.addEventListener('click', async (e) => {
                e.preventDefault();
                const productId = btn.getAttribute('data-product-id');
                const size = btn.getAttribute('data-size') || 'M';

                if (!productId) return;

                try {
                    const res = await fetch('/cart/add', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            product_id: Number(productId),
                            size,
                            quantity: 1,
                            action: 'cart',
                        }),
                    });

                    if (res.ok) {
                        const data = await res.json();
                        if (cartCountEl) cartCountEl.textContent = String(data.cart_count);
                        if (cartTotalEl) cartTotalEl.textContent = `Rs. ${data.cart_total}`;
                        btn.classList.add('bg-ink', 'text-white');
                        setTimeout(() => btn.classList.remove('bg-ink', 'text-white'), 900);
                    }
                } catch (err) {
                    console.error('Cart error:', err);
                }
            });
        });
    };
    bindAddToCartButtons();

    // 7. Copy coupon code
    document.querySelectorAll('[data-copy-code]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const code = btn.getAttribute('data-copy-code');
            if (code && navigator.clipboard) {
                navigator.clipboard.writeText(code);
                const orig = btn.textContent;
                btn.textContent = 'COPIED!';
                setTimeout(() => {
                    btn.textContent = orig;
                }, 1400);
            }
        });
    });

    // 8. Language switcher (English / Malayalam)
    document.querySelectorAll('[data-lang-select]').forEach((select) => {
        select.addEventListener('change', () => {
            const lang = select.value === 'ml' ? 'ml' : 'en';
            document.cookie = `cfh_lang=${lang}; path=/; max-age=31536000; SameSite=Lax`;
            const url = new URL(window.location.href);
            url.hash = '';
            url.searchParams.set('lang', lang);
            window.location.assign(url.toString());
        });
    });

    // 9. Shop page dynamic AJAX filtering & mobile filter drawer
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
                window.history.replaceState({}, '', cleanUrl);
                bindAddToCartButtons(shopGrid);
            }
        } catch (err) {
            console.error('Filter error:', err);
        }
    };

    document.querySelectorAll('[data-shop-filter-form]').forEach((form) => {
        form.addEventListener('change', () => applyShopFilters(form));
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            applyShopFilters(form);
        });
    });

    document.querySelector('[data-shop-sort]')?.addEventListener('change', () => {
        const desktopForm = document.getElementById('shop-desktop-filters');
        if (desktopForm) applyShopFilters(desktopForm);
    });

    // 10. Standalone Customisation Page: Product selection, Gender-based Measurements & Size Guide
    const customPageForm = document.querySelector('[data-custom-page-form]');
    if (customPageForm) {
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

                // Update available sizes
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

        // Size guide modal
        const sizeModal = document.querySelector('[data-size-guide-modal]');
        document.querySelectorAll('[data-open-size-guide]').forEach((b) => b.addEventListener('click', () => sizeModal?.classList.remove('hidden')));
        document.querySelectorAll('[data-close-size-guide]').forEach((b) => b.addEventListener('click', () => sizeModal?.classList.add('hidden')));
    }

    // Mobile horizontal nav: slow auto-scroll with manual swipe/drag left & right
    const mobileNav = document.querySelector('[data-mobile-nav]');
    if (mobileNav) {
        let isPaused = false;
        let isPointerDown = false;
        let hasDragged = false;
        let startX = 0;
        let startScrollLeft = 0;
        let resumeTimer = null;
        let scrollAccumulator = 0;
        let lastTime = performance.now();
        const speedPxPerSec = 22;

        const wrapScrollPosition = () => {
            const halfWidth = mobileNav.scrollWidth / 2;
            if (halfWidth <= 0) return;
            if (mobileNav.scrollLeft >= halfWidth) {
                mobileNav.scrollLeft -= halfWidth;
            } else if (mobileNav.scrollLeft <= 0) {
                mobileNav.scrollLeft += halfWidth;
            }
        };

        const pauseTemporarily = (delay = 1600) => {
            isPaused = true;
            clearTimeout(resumeTimer);
            resumeTimer = setTimeout(() => {
                isPaused = false;
            }, delay);
        };

        mobileNav.addEventListener('touchstart', () => {
            isPaused = true;
            clearTimeout(resumeTimer);
        }, { passive: true });

        mobileNav.addEventListener('touchend', () => {
            wrapScrollPosition();
            pauseTemporarily(1600);
        }, { passive: true });

        mobileNav.addEventListener('mouseenter', () => {
            isPaused = true;
            clearTimeout(resumeTimer);
        });

        mobileNav.addEventListener('mouseleave', () => {
            if (!isPointerDown) pauseTemporarily(600);
        });

        mobileNav.addEventListener('wheel', () => {
            wrapScrollPosition();
            pauseTemporarily(1600);
        }, { passive: true });

        mobileNav.addEventListener('pointerdown', (e) => {
            if (e.pointerType === 'touch') return;
            isPointerDown = true;
            hasDragged = false;
            startX = e.clientX;
            startScrollLeft = mobileNav.scrollLeft;
            isPaused = true;
            clearTimeout(resumeTimer);
        });

        window.addEventListener('pointermove', (e) => {
            if (!isPointerDown) return;
            const dx = e.clientX - startX;
            if (Math.abs(dx) > 5) hasDragged = true;
            if (hasDragged) {
                mobileNav.scrollLeft = startScrollLeft - dx;
                wrapScrollPosition();
            }
        });

        window.addEventListener('pointerup', () => {
            if (!isPointerDown) return;
            isPointerDown = false;
            pauseTemporarily(1400);
        });

        mobileNav.addEventListener('click', (e) => {
            if (hasDragged) {
                e.preventDefault();
                hasDragged = false;
            }
        });

        if (!prefersReducedMotion) {
            const step = (now) => {
                const dt = Math.min(0.05, (now - lastTime) / 1000);
                lastTime = now;

                if (!isPaused && mobileNav.offsetParent !== null) {
                    scrollAccumulator += speedPxPerSec * dt;
                    if (scrollAccumulator >= 1) {
                        const px = Math.floor(scrollAccumulator);
                        scrollAccumulator -= px;
                        mobileNav.scrollLeft += px;
                        wrapScrollPosition();
                    }
                }
                requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        }
    }
});
