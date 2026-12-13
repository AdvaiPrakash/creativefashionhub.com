document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const toastEl = document.getElementById('cfh-toast');
    let toastTimer = null;
    const showToast = (msg, isError = false) => {
        if (!toastEl || !msg) return;
        toastEl.textContent = msg;
        toastEl.classList.remove('hidden', 'bg-ink', 'bg-accent-red');
        toastEl.classList.add(isError ? 'bg-accent-red' : 'bg-ink');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.add('hidden'), 2600);
    };

    // 1. Smooth inertia scrolling (Lenis) — dynamically loaded on desktop only
    if (!prefersReducedMotion && window.innerWidth >= 1024) {
        import('lenis').then(({ default: Lenis }) => {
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
        });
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

    // 6. Add to Cart & Wishlist icon buttons
    const cartCountEls = document.querySelectorAll('[data-cart-count]');
    const cartTotalEl = document.querySelector('[data-cart-total]');
    const wishlistCountEls = document.querySelectorAll('[data-wishlist-count]');

    const getLocalWishlist = () => {
        try {
            const raw = localStorage.getItem('cfh_wishlist');
            const parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed.map(Number).filter((n) => n > 0) : [];
        } catch {
            return [];
        }
    };

    const setLocalWishlist = (ids) => {
        try {
            localStorage.setItem('cfh_wishlist', JSON.stringify(ids));
        } catch {}
    };

    const updateWishlistBtnUI = (btn, active) => {
        const svg = btn.querySelector('svg');
        btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        if (svg) svg.setAttribute('fill', active ? 'currentColor' : 'none');
        if (btn.closest('.absolute')) {
            btn.classList.toggle('text-accent-red', active);
            btn.classList.toggle('text-ink', !active);
        } else {
            btn.classList.toggle('border-accent-red', active);
            btn.classList.toggle('text-accent-red', active);
            btn.classList.toggle('bg-surface', active);
            btn.classList.toggle('border-border', !active);
            btn.classList.toggle('text-ink', !active);
        }
    };

    const bindWishlistButtons = (root = document) => {
        root.querySelectorAll('[data-wishlist-toggle]').forEach((btn) => {
            if (btn.dataset.boundWishlist) return;
            btn.dataset.boundWishlist = '1';

            btn.addEventListener('click', async (e) => {
                e.preventDefault();
                const productId = Number(btn.getAttribute('data-product-id'));
                if (!productId) return;

                btn.disabled = true;
                try {
                    const res = await fetch('/wishlist/toggle', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ product_id: productId }),
                    });

                    if (res.ok) {
                        const data = await res.json();
                        wishlistCountEls.forEach((el) => { el.textContent = String(data.count); });
                        setLocalWishlist(data.ids || []);
                        document.querySelectorAll(`[data-wishlist-toggle][data-product-id="${productId}"]`).forEach((b) => {
                            updateWishlistBtnUI(b, Boolean(data.wishlisted));
                        });
                        showToast(data.wishlisted ? 'Added to wishlist.' : 'Removed from wishlist.');
                    }
                } catch (err) {
                    console.error('Wishlist error:', err);
                    showToast('Could not update wishlist.', true);
                } finally {
                    btn.disabled = false;
                }
            });
        });
    };
    bindWishlistButtons();

    // Sync guest localStorage wishlist on load if present
    const localIds = getLocalWishlist();
    if (localIds.length > 0 && !sessionStorage.getItem('cfh_wl_synced')) {
        sessionStorage.setItem('cfh_wl_synced', '1');
        fetch('/wishlist/sync', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ product_ids: localIds }),
        })
            .then((r) => (r.ok ? r.json() : null))
            .then((data) => {
                if (!data) return;
                wishlistCountEls.forEach((el) => { el.textContent = String(data.count); });
                (data.ids || []).forEach((id) => {
                    document.querySelectorAll(`[data-wishlist-toggle][data-product-id="${id}"]`).forEach((b) => {
                        updateWishlistBtnUI(b, true);
                    });
                });
            })
            .catch(() => {});
    }

    const bindAddToCartButtons = (root = document) => {
        root.querySelectorAll('[data-add-to-cart]').forEach((btn) => {
            if (btn.dataset.boundCart) return;
            btn.dataset.boundCart = '1';

            btn.addEventListener('click', async (e) => {
                e.preventDefault();
                if (btn.disabled) return;
                const productId = btn.getAttribute('data-product-id');
                const size = btn.getAttribute('data-size') || 'M';

                if (!productId) return;

                btn.disabled = true;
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

                    const data = await res.json().catch(() => ({}));
                    if (res.ok) {
                        cartCountEls.forEach((el) => { el.textContent = String(data.cart_count); });
                        if (cartTotalEl) cartTotalEl.textContent = `Rs. ${data.cart_total}`;
                        btn.classList.add('bg-ink', 'text-white');
                        setTimeout(() => btn.classList.remove('bg-ink', 'text-white'), 900);
                        showToast(data.message || 'Added to cart.');
                    } else {
                        showToast(data.message || 'Unable to add item to cart.', true);
                    }
                } catch (err) {
                    console.error('Cart error:', err);
                    showToast('Network error adding to cart.', true);
                } finally {
                    btn.disabled = false;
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

    // 9. Shop page dynamic AJAX filtering (code-split)
    if (document.getElementById('shop-grid') || document.querySelector('[data-open-mobile-filters]')) {
        import('./shop').then(({ initShop }) => initShop({ bindAddToCartButtons, bindWishlistButtons }));
    }

    // 10. Standalone Customisation Page (code-split)
    if (document.querySelector('[data-custom-page-form]')) {
        import('./customisation').then(({ initCustomisation }) => initCustomisation(prefersReducedMotion));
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

    // 13. Category / Subcategory Smooth Accordion
    document.querySelectorAll('[data-cat-expand]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const item = btn.closest('[data-cat-item]');
            const panel = item?.querySelector('[data-cat-panel]');
            const icon = btn.querySelector('svg');
            if (!panel) return;

            const isOpen = panel.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            icon?.classList.toggle('rotate-90', isOpen);
            icon?.classList.toggle('text-accent-red', isOpen);
        });
    });

    // 14. Entry Auth Modal (Google / Login & Sign Up / Guest)
    const authModal = document.querySelector('[data-auth-modal]');
    if (authModal) {
        const choicesEl = authModal.querySelector('[data-auth-choices]');
        const formsWrapEl = authModal.querySelector('[data-auth-forms]');
        const errorBoxEl = authModal.querySelector('[data-auth-error]');
        const loginForm = authModal.querySelector('[data-auth-form="login"]');
        const registerForm = authModal.querySelector('[data-auth-form="register"]');
        const tabBtns = authModal.querySelectorAll('[data-auth-tab]');

        const showAuthError = (msg) => {
            if (!errorBoxEl) return;
            errorBoxEl.textContent = msg;
            errorBoxEl.classList.remove('hidden');
        };
        const clearAuthError = () => errorBoxEl?.classList.add('hidden');

        const openAuthModal = () => {
            clearAuthError();
            authModal.classList.remove('hidden');
            authModal.classList.add('flex');
        };

        const closeAuthModal = (persistDismiss = true) => {
            authModal.classList.add('hidden');
            authModal.classList.remove('flex');
            if (persistDismiss) {
                fetch('/auth/dismiss-modal', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                }).catch(() => {});
            }
        };

        const switchAuthTab = (tab) => {
            clearAuthError();
            choicesEl?.classList.add('hidden');
            formsWrapEl?.classList.remove('hidden');
            loginForm?.classList.toggle('hidden', tab !== 'login');
            registerForm?.classList.toggle('hidden', tab !== 'register');
            tabBtns.forEach((b) => {
                const active = b.getAttribute('data-auth-tab') === tab;
                b.classList.toggle('border-accent-red', active);
                b.classList.toggle('text-accent-red', active);
                b.classList.toggle('border-transparent', !active);
                b.classList.toggle('text-ink-muted', !active);
            });
        };

        if (authModal.getAttribute('data-auto-open') === '1') {
            setTimeout(openAuthModal, 350);
        }

        document.querySelectorAll('[data-open-auth-modal]').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                choicesEl?.classList.remove('hidden');
                formsWrapEl?.classList.add('hidden');
                openAuthModal();
            });
        });

        authModal.querySelectorAll('[data-close-auth-modal]').forEach((btn) => {
            btn.addEventListener('click', () => closeAuthModal(true));
        });

        authModal.querySelector('[data-show-auth-form]')?.addEventListener('click', () => switchAuthTab('login'));
        tabBtns.forEach((b) => b.addEventListener('click', () => switchAuthTab(b.getAttribute('data-auth-tab'))));
        authModal.querySelector('[data-auth-back]')?.addEventListener('click', () => {
            clearAuthError();
            formsWrapEl?.classList.add('hidden');
            choicesEl?.classList.remove('hidden');
        });

        authModal.querySelector('[data-continue-guest]')?.addEventListener('click', async () => {
            try {
                await fetch('/auth/guest', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                });
            } catch {}
            closeAuthModal(false);
            showToast('Browsing as Guest.');
        });

        [loginForm, registerForm].forEach((form) => {
            form?.addEventListener('submit', async (e) => {
                e.preventDefault();
                clearAuthError();
                const submitBtn = form.querySelector('button[type="submit"]');
                const origText = submitBtn?.textContent;
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Please wait...';
                }

                const payload = Object.fromEntries(new FormData(form).entries());
                payload.guest_wishlist = getLocalWishlist();

                try {
                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify(payload),
                    });

                    const data = await res.json().catch(() => ({}));
                    if (res.ok) {
                        localStorage.removeItem('cfh_wishlist');
                        window.location.reload();
                    } else {
                        const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                        showAuthError(firstErr || data.message || 'Authentication failed.');
                    }
                } catch {
                    showAuthError('Network error. Please try again.');
                } finally {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = origText;
                    }
                }
            });
        });
    }

    // 15. Account Address Inline Edit Toggle
    document.querySelectorAll('[data-toggle-edit-address]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-toggle-edit-address');
            const form = document.querySelector(`[data-edit-address-form="${id}"]`);
            form?.classList.toggle('hidden');
        });
    });

    // 16. Best For Your Categories — auto-scroll + left/right arrows + touch/drag + stop/play
    const catStrip = document.querySelector('[data-cat-strip]');
    if (catStrip) {
        const prevBtn = document.querySelector('[data-cat-strip-prev]');
        const nextBtn = document.querySelector('[data-cat-strip-next]');
        const toggleBtn = document.querySelector('[data-cat-strip-toggle]');
        const pauseIcon = toggleBtn?.querySelector('[data-cat-pause-icon]');
        const playIcon = toggleBtn?.querySelector('[data-cat-play-icon]');
        const toggleLabel = toggleBtn?.querySelector('[data-cat-toggle-label]');

        let userStopped = prefersReducedMotion;
        let isHoveredOrTouching = false;
        let isDragging = false;
        let hasDragged = false;
        let startX = 0;
        let startScrollLeft = 0;
        let resumeTimer = null;
        let accum = 0;
        let lastTs = performance.now();

        const wrapStrip = () => {
            const half = catStrip.scrollWidth / 2;
            if (half <= 0) return;
            if (catStrip.scrollLeft >= half) catStrip.scrollLeft -= half;
            else if (catStrip.scrollLeft <= 0) catStrip.scrollLeft += half;
        };

        const pauseTemporarily = (ms = 1800) => {
            isHoveredOrTouching = true;
            clearTimeout(resumeTimer);
            resumeTimer = setTimeout(() => {
                isHoveredOrTouching = false;
            }, ms);
        };

        const syncToggleUI = () => {
            toggleBtn?.setAttribute('aria-pressed', userStopped ? 'true' : 'false');
            pauseIcon?.classList.toggle('hidden', userStopped);
            playIcon?.classList.toggle('hidden', !userStopped);
            if (toggleLabel) toggleLabel.textContent = userStopped ? 'Play' : 'Pause';
        };
        syncToggleUI();

        toggleBtn?.addEventListener('click', () => {
            userStopped = !userStopped;
            syncToggleUI();
        });

        const slideBy = (dir) => {
            pauseTemporarily(2200);
            wrapStrip();
            const stepPx = window.innerWidth >= 1024 ? 360 : 240;
            catStrip.scrollBy({ left: dir * stepPx, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
        };

        prevBtn?.addEventListener('click', () => slideBy(-1));
        nextBtn?.addEventListener('click', () => slideBy(1));

        catStrip.addEventListener('touchstart', () => {
            isHoveredOrTouching = true;
            clearTimeout(resumeTimer);
        }, { passive: true });
        catStrip.addEventListener('touchend', () => {
            wrapStrip();
            pauseTemporarily(1800);
        }, { passive: true });
        catStrip.addEventListener('mouseenter', () => {
            isHoveredOrTouching = true;
            clearTimeout(resumeTimer);
        });
        catStrip.addEventListener('mouseleave', () => {
            if (!isDragging) pauseTemporarily(600);
        });

        catStrip.addEventListener('pointerdown', (e) => {
            if (e.pointerType === 'touch') return;
            isDragging = true;
            hasDragged = false;
            startX = e.clientX;
            startScrollLeft = catStrip.scrollLeft;
            isHoveredOrTouching = true;
            clearTimeout(resumeTimer);
        });
        window.addEventListener('pointermove', (e) => {
            if (!isDragging) return;
            const dx = e.clientX - startX;
            if (Math.abs(dx) > 5) hasDragged = true;
            catStrip.scrollLeft = startScrollLeft - dx;
            wrapStrip();
        });
        window.addEventListener('pointerup', () => {
            if (!isDragging) return;
            isDragging = false;
            pauseTemporarily(1600);
        });
        catStrip.addEventListener('click', (e) => {
            if (hasDragged) {
                e.preventDefault();
                hasDragged = false;
            }
        });

        const tick = (now) => {
            const dt = Math.min(0.05, (now - lastTs) / 1000);
            lastTs = now;
            if (!userStopped && !isHoveredOrTouching && !isDragging && catStrip.offsetParent !== null) {
                accum += 28 * dt;
                if (accum >= 1) {
                    const px = Math.floor(accum);
                    accum -= px;
                    catStrip.scrollLeft += px;
                    wrapStrip();
                }
            }
            requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    }
});
