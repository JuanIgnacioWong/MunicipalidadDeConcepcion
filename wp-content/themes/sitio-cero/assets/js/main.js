(() => {
    // A single rotation policy prevents focus/hover handlers from undoing a user pause.
    const createCarouselRotation = (root, advance, delay, options = {}) => {
        const scope = options.scope || root;
        const button = scope.querySelector('[data-carousel-rotation]');
        const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
        const key = `sitio-cero-carousel:${options.key || root.id || root.className}`;
        let paused = false;
        let hovered = false;
        let timer = null;
        try { paused = sessionStorage.getItem(key) === 'paused'; } catch (error) { /* Storage may be disabled. */ }
        const stop = () => {
            if (timer !== null) window.clearInterval(timer);
            timer = null;
        };
        const update = () => {
            const stopped = paused || motion.matches;
            root.dataset.carouselPaused = String(stopped);
            if (!button) return;
            button.disabled = motion.matches;
            button.setAttribute('aria-pressed', String(stopped));
            const text = stopped ? button.dataset.playText : button.dataset.pauseText;
            button.textContent = text;
            button.setAttribute('aria-label', `${text} ${button.dataset.carouselLabel}`);
        };
        const start = () => {
            stop();
            update();
            if (!paused && !hovered && !motion.matches && !document.hidden && (!options.enabled || options.enabled())) {
                timer = window.setInterval(advance, delay);
            }
        };
        const pause = () => {
            paused = true;
            try { sessionStorage.setItem(key, 'paused'); } catch (error) { /* Optional persistence. */ }
            start();
        };
        scope.addEventListener('focusin', (event) => {
            if (event.target !== button) pause();
        });
        scope.addEventListener('click', (event) => {
            if (event.target.closest('button') !== button) pause();
        }, true);
        scope.addEventListener('mouseenter', () => { hovered = true; stop(); });
        scope.addEventListener('mouseleave', () => { hovered = false; start(); });
        scope.addEventListener('touchstart', pause, { passive: true });
        if (button) button.addEventListener('click', () => {
            paused = !paused;
            try { sessionStorage.setItem(key, paused ? 'paused' : 'playing'); } catch (error) { /* Optional persistence. */ }
            start();
        });
        motion.addEventListener('change', start);
        document.addEventListener('visibilitychange', start);
        start();
        return { start, stop, pause };
    };
    const scrollBehavior = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';

    let sectionScanLine = 20;
    const initPageScroll = () => {
        const root = document.documentElement;
        const header = document.querySelector('.site-header');
        const toolbar = document.getElementById('wpadminbar');
        const content = document.getElementById('content');
        if (content && !content.hasAttribute('tabindex')) content.tabIndex = -1;
        if (!header) return;

        const mobileMenu = header.querySelector('.site-nav');
        let appliedOffset = -1;
        const syncOffset = () => {
            if (mobileMenu?.classList.contains('is-open')) return;

            const headerStyle = window.getComputedStyle(header);
            const headerHeight = ['sticky', 'fixed'].includes(headerStyle.position)
                ? (Number.parseFloat(headerStyle.top) || 0) + header.offsetHeight
                : 0;
            const toolbarHeight = toolbar && window.getComputedStyle(toolbar).position === 'fixed'
                ? toolbar.offsetHeight
                : 0;
            const offset = Math.max(headerHeight, toolbarHeight);
            sectionScanLine = offset + Number.parseFloat(window.getComputedStyle(root).fontSize) + 4;
            if (offset !== appliedOffset) {
                root.style.setProperty('--site-scroll-offset', `${offset}px`);
                appliedOffset = offset;
            }
        };

        syncOffset();
        const observer = new ResizeObserver(syncOffset);
        observer.observe(header);
        if (toolbar) observer.observe(toolbar);
        window.addEventListener('resize', syncOffset);
    };

    const initNavigation = () => {
        const nav = document.querySelector('.site-nav');
        const navToggle = document.querySelector('.nav-toggle');

        if (!nav) {
            return;
        }

        const narrow = window.matchMedia('(max-width: 860px)');
        let expandedSubmenu = null;

        const fitSubmenu = (panel) => {
            panel.style.removeProperty('--home-submenu-shift');
            if (narrow.matches || window.getComputedStyle(panel).position !== 'absolute') return;
            const { left, right } = panel.getBoundingClientRect();
            const rightEdge = document.documentElement.clientWidth - 8;
            const offset = Math.max(8 - left, Math.min(0, rightEdge - right));
            if (offset) panel.style.setProperty('--home-submenu-shift', `${offset}px`);
        };

        const closeSubmenu = () => {
            if (!expandedSubmenu) return;
            const { item, button, panel } = expandedSubmenu;
            expandedSubmenu = null;
            button.setAttribute('aria-expanded', 'false');
            item.classList.remove('is-mega-open');
            panel.hidden = true;
        };

        const setMobileMenu = (open) => {
            nav.classList.toggle('is-open', open);
            navToggle?.setAttribute('aria-expanded', String(open));
            if (!open) closeSubmenu();
        };

        nav.querySelectorAll('.site-nav__list > li.menu-item-has-children').forEach((item, index) => {
            const link = item.querySelector(':scope > a');
            const panel = item.querySelector(':scope > .sub-menu');
            if (!link || !panel) return;

            const entry = document.createElement('div');
            entry.className = 'site-nav__entry';
            const button = document.createElement('button');
            const href = link.getAttribute('href')?.trim();
            const label = (link.querySelector('.site-nav__item-label') || link).textContent.trim();
            button.type = 'button';
            button.className = 'site-header__submenu-toggle';
            panel.id ||= `${nav.id}-submenu-${item.id || index + 1}`;
            button.setAttribute('aria-controls', panel.id);
            button.setAttribute('aria-expanded', 'false');
            panel.hidden = true;

            link.before(entry);
            if (item.hasAttribute('data-submenu-only') || !href || href === '#') {
                button.classList.add('site-header__submenu-toggle--label');
                button.textContent = label;
                link.remove();
            } else {
                button.setAttribute('aria-label', nav.dataset.submenuLabel.replace('%s', () => label));
                entry.append(link);
            }
            entry.append(button);

            button.addEventListener('click', () => {
                const wasOpen = expandedSubmenu?.button === button;
                if (expandedSubmenu?.panel.contains(document.activeElement)) {
                    button.focus({ preventScroll: true });
                }
                closeSubmenu();
                if (wasOpen) return;
                expandedSubmenu = { item, button, panel };
                button.setAttribute('aria-expanded', 'true');
                item.classList.add('is-mega-open');
                panel.hidden = false;
                fitSubmenu(panel);
            });

            item.addEventListener('focusout', (event) => {
                if (expandedSubmenu?.item === item && event.relatedTarget && !item.contains(event.relatedTarget)) {
                    closeSubmenu();
                }
            });
        });

        nav.classList.add('is-enhanced');
        navToggle?.removeAttribute('hidden');
        navToggle?.addEventListener('click', () => setMobileMenu(!nav.classList.contains('is-open')));

        const insideNavigation = (node) => node instanceof Node && (nav.contains(node) || navToggle?.contains(node));

        document.addEventListener('click', (event) => {
            if (insideNavigation(event.target)) return;
            const focusWouldBeHidden = expandedSubmenu?.panel.contains(document.activeElement)
                || (narrow.matches && nav.contains(document.activeElement));
            if (focusWouldBeHidden) {
                const control = narrow.matches ? navToggle : expandedSubmenu.button;
                control?.focus();
            }
            setMobileMenu(false);
        });

        nav.parentElement.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape' || event.defaultPrevented || !insideNavigation(event.target)) return;
            if (expandedSubmenu) {
                const { button } = expandedSubmenu;
                closeSubmenu();
                button.focus();
            } else if (nav.classList.contains('is-open')) {
                setMobileMenu(false);
                navToggle?.focus();
            } else {
                return;
            }
            event.preventDefault();
        });

        const navLinks = Array.from(nav.querySelectorAll('.site-nav__list a[href]'));
        navLinks.forEach((link) => {
            link.addEventListener('click', (event) => {
                if (event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
                const destination = sectionEntries.find((entry) => entry.link === link)?.section;
                setMobileMenu(false);
                if (destination) {
                    destination.setAttribute('tabindex', '-1');
                    destination.focus({ preventScroll: true });
                }
            });
        });

        narrow.addEventListener('change', () => {
            const focused = document.activeElement;
            const focusedSubmenu = expandedSubmenu?.panel.contains(focused) ? expandedSubmenu.button : null;
            setMobileMenu(false);
            if (narrow.matches && nav.contains(focused)) {
                navToggle?.focus();
            } else if (focused === navToggle) {
                navLinks[0]?.focus();
            } else {
                focusedSubmenu?.focus();
            }
        });
        window.addEventListener('resize', () => {
            if (expandedSubmenu) fitSubmenu(expandedSubmenu.panel);
        });

        const normalizePath = (path) => {
            const cleanPath = String(path || '').replace(/\/+$/, '');
            return cleanPath === '' ? '/' : cleanPath;
        };

        const decodeHashId = (hash) => {
            const raw = String(hash || '').replace(/^#/, '').trim();
            if (raw === '') {
                return '';
            }

            try {
                return decodeURIComponent(raw);
            } catch (_error) {
                return raw;
            }
        };

        const currentUrl = new URL(window.location.href);
        const currentOrigin = currentUrl.origin;
        const currentPath = normalizePath(currentUrl.pathname);
        const currentSearch = String(currentUrl.search || '');

        const sectionEntries = [];

        navLinks.forEach((link) => {
            const href = String(link.getAttribute('href') || '').trim();
            if (href === '') {
                return;
            }

            let parsedUrl = null;
            try {
                parsedUrl = new URL(href, currentOrigin);
            } catch (_error) {
                return;
            }

            if (parsedUrl.origin !== currentOrigin) {
                return;
            }

            const targetPath = normalizePath(parsedUrl.pathname);
            const targetSearch = String(parsedUrl.search || '');
            const isSameDocument = targetPath === currentPath && targetSearch === currentSearch;

            if (!isSameDocument) {
                return;
            }

            const hashId = decodeHashId(parsedUrl.hash);
            const menuItem = link.closest('li');

            if (hashId === '') {
                return;
            }

            const section = document.getElementById(hashId);
            if (!section) {
                return;
            }

            link.removeAttribute('aria-current');

            sectionEntries.push({
                id: hashId,
                link,
                menuItem,
                section
            });
        });

        if (sectionEntries.length === 0) {
            return;
        }

        nav.classList.add('has-scrollspy');

        let activeEntry = null;
        const syncActiveState = () => {
            let nextEntry = null;
            let earliestTop = Infinity;
            for (const entry of sectionEntries) {
                const { top, bottom } = entry.section.getBoundingClientRect();
                if (top < earliestTop && top <= sectionScanLine && sectionScanLine < bottom) {
                    nextEntry = entry;
                    earliestTop = top;
                }
            }

            if (nextEntry === activeEntry) return;
            if (activeEntry) {
                activeEntry.link.classList.remove('is-active');
                activeEntry.menuItem?.classList.remove('is-active');
                activeEntry.link.removeAttribute('aria-current');
            }
            if (nextEntry) {
                nextEntry.link.classList.add('is-active');
                nextEntry.menuItem?.classList.add('is-active');
                nextEntry.link.setAttribute('aria-current', 'location');
            }

            activeEntry = nextEntry;
        };

        let pending = false;
        const scheduleSync = () => {
            if (pending) {
                return;
            }

            pending = true;
            window.requestAnimationFrame(() => {
                pending = false;
                syncActiveState();
            });
        };

        window.addEventListener('scroll', scheduleSync, { passive: true });
        window.addEventListener('resize', scheduleSync);
        window.addEventListener('hashchange', scheduleSync);
        window.addEventListener('load', scheduleSync, { once: true });

        scheduleSync();
    };

    const initHeroSlider = (slider) => {
        const slides = Array.from(slider.querySelectorAll('[data-slide]'));
        const dots = Array.from(slider.querySelectorAll('[data-slide-dot]'));
        const prevButton = slider.querySelector('[data-slide-prev]');
        const nextButton = slider.querySelector('[data-slide-next]');

        if (slides.length === 0) {
            return;
        }

        let currentIndex = slides.findIndex((slide) => slide.classList.contains('is-active'));
        if (currentIndex < 0) {
            currentIndex = 0;
        }

        const setSlide = (index) => {
            const normalizedIndex = (index + slides.length) % slides.length;
            currentIndex = normalizedIndex;

            slides.forEach((slide, slideIndex) => {
                const isActive = slideIndex === normalizedIndex;
                slide.classList.toggle('is-active', isActive);
                slide.setAttribute('aria-hidden', isActive ? 'false' : 'true');
                slide.inert = !isActive;
            });

            dots.forEach((dot, dotIndex) => {
                const isActive = dotIndex === normalizedIndex;
                dot.classList.toggle('is-active', isActive);
                dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
                dot.tabIndex = isActive ? 0 : -1;
            });
        };

        setSlide(currentIndex);

        if (prevButton) {
            prevButton.addEventListener('click', () => {
                setSlide(currentIndex - 1);
            });
        }

        if (nextButton) {
            nextButton.addEventListener('click', () => {
                setSlide(currentIndex + 1);
            });
        }

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                const targetIndex = Number.parseInt(dot.dataset.slideDot || '0', 10);
                if (!Number.isNaN(targetIndex)) {
                    setSlide(targetIndex);
                }
            });
        });

        dots.forEach((dot, index) => dot.addEventListener('keydown', (event) => {
            const keys = ['ArrowLeft', 'ArrowRight', 'Home', 'End'];
            if (!keys.includes(event.key)) return;
            event.preventDefault();
            const target = event.key === 'Home' ? 0 : event.key === 'End' ? dots.length - 1 : (index + (event.key === 'ArrowRight' ? 1 : -1) + dots.length) % dots.length;
            setSlide(target);
            dots[target].focus();
        }));
        if (slider.dataset.autoplay === 'true' && slides.length > 1) {
            createCarouselRotation(slider, () => setSlide(currentIndex + 1), 6000, { key: 'hero' });
        }
    };

    const initHeroSliders = () => {
        const sliders = document.querySelectorAll('[data-hero-slider]');
        sliders.forEach((slider) => initHeroSlider(slider));
    };

    const initAvisosCarousel = (carousel) => {
        const viewport = carousel.querySelector('[data-avisos-viewport]');
        const track = carousel.querySelector('[data-avisos-track]');
        const cards = Array.from(carousel.querySelectorAll('[data-aviso-card]'));
        const prevButton = carousel.querySelector('[data-avisos-prev]');
        const nextButton = carousel.querySelector('[data-avisos-next]');

        if (!viewport || !track || cards.length === 0) {
            return;
        }

        let currentIndex = 0;
        let maxIndex = 0;
        let wheelLocked = false;
        let swipeStartX = 0;
        let swipeStartY = 0;

        const getPerView = () => {
            const rawValue = window.getComputedStyle(carousel).getPropertyValue('--avisos-per-view');
            const parsed = Number.parseInt(rawValue || '5', 10);
            if (Number.isNaN(parsed) || parsed <= 0) {
                return 5;
            }
            return parsed;
        };

        const updateControls = () => {
            const isStatic = maxIndex <= 0;
            if (prevButton) {
                prevButton.disabled = isStatic;
            }
            if (nextButton) {
                nextButton.disabled = isStatic;
            }
        };

        const getTrackGap = () => {
            const styles = window.getComputedStyle(track);
            const rawGap = styles.columnGap || styles.gap || '0';
            const gap = Number.parseFloat(rawGap);
            if (Number.isNaN(gap) || gap < 0) {
                return 0;
            }
            return gap;
        };

        const getCardStep = () => {
            if (!cards[0]) {
                return viewport.clientWidth;
            }
            return cards[0].getBoundingClientRect().width + getTrackGap();
        };

        const applyTransform = () => {
            const step = getCardStep();
            const x = currentIndex * step;
            track.style.transform = `translateX(-${x}px)`;
        };

        const recalculateBounds = () => {
            const perView = getPerView();
            maxIndex = Math.max(cards.length - perView, 0);
            currentIndex = Math.max(0, Math.min(currentIndex, maxIndex));
        };

        const refresh = () => {
            recalculateBounds();
            applyTransform();
            updateControls();
        };

        const goToIndex = (index, wrap = false) => {
            if (maxIndex <= 0) {
                return;
            }

            if (wrap) {
                const totalPositions = maxIndex + 1;
                currentIndex = ((index % totalPositions) + totalPositions) % totalPositions;
            } else {
                currentIndex = Math.max(0, Math.min(index, maxIndex));
            }

            applyTransform();
            updateControls();
        };

        if (prevButton) {
            prevButton.addEventListener('click', () => {
                goToIndex(currentIndex - 1, false);
            });
        }

        if (nextButton) {
            nextButton.addEventListener('click', () => {
                goToIndex(currentIndex + 1, false);
            });
        }

        const rotation = createCarouselRotation(carousel, () => goToIndex(currentIndex + 1, true), 5200, { key: 'avisos', scope: carousel, enabled: () => maxIndex > 0 });
        const stopAutoplay = rotation.stop;
        const startAutoplay = rotation.start;

        viewport.addEventListener(
            'wheel',
            (event) => {
                if (maxIndex <= 0) {
                    return;
                }

                const primaryDelta = Math.abs(event.deltaX) > Math.abs(event.deltaY) ? event.deltaX : event.deltaY;
                if (Math.abs(primaryDelta) < 16) {
                    return;
                }

                event.preventDefault();
                if (wheelLocked) {
                    return;
                }

                wheelLocked = true;
                stopAutoplay();
                goToIndex(currentIndex + (primaryDelta > 0 ? 1 : -1), false);
                window.setTimeout(() => {
                    wheelLocked = false;
                    startAutoplay();
                }, 260);
            },
            { passive: false }
        );

        viewport.addEventListener(
            'touchstart',
            (event) => {
                if (!event.touches || event.touches.length !== 1) {
                    return;
                }
                swipeStartX = event.touches[0].clientX;
                swipeStartY = event.touches[0].clientY;
            },
            { passive: true }
        );

        viewport.addEventListener(
            'touchend',
            (event) => {
                if (!event.changedTouches || event.changedTouches.length !== 1) {
                    return;
                }

                const deltaX = event.changedTouches[0].clientX - swipeStartX;
                const deltaY = event.changedTouches[0].clientY - swipeStartY;
                if (Math.abs(deltaX) < 42 || Math.abs(deltaX) <= Math.abs(deltaY)) {
                    return;
                }

                stopAutoplay();
                goToIndex(currentIndex + (deltaX < 0 ? 1 : -1), false);
                startAutoplay();
            },
            { passive: true }
        );

        carousel.addEventListener('mouseenter', stopAutoplay);
        carousel.addEventListener('mouseleave', startAutoplay);
        carousel.addEventListener('focusin', stopAutoplay);
        carousel.addEventListener('focusout', (event) => {
            if (!carousel.contains(event.relatedTarget)) {
                startAutoplay();
            }
        });

        carousel.addEventListener('focusin', (event) => {
            const card = event.target.closest('[data-aviso-card]');
            const index = cards.indexOf(card);
            if (index >= 0 && (index < currentIndex || index >= currentIndex + getPerView())) {
                goToIndex(index < currentIndex ? index : index - getPerView() + 1);
            }
        });
        window.addEventListener('resize', () => {
            refresh();
        });

        refresh();
        startAutoplay();
    };

    const initAvisosCarousels = () => {
        const carousels = document.querySelectorAll('[data-avisos-carousel]');
        carousels.forEach((carousel) => initAvisosCarousel(carousel));
    };

    const initNewsCarousel = (carousel) => {
        const track = carousel.querySelector('[data-news-track]') || carousel.querySelector('.news-carousel__track');
        const cards = Array.from(carousel.querySelectorAll('.news-card'));
        const controlsRoot = carousel.parentElement || carousel;
        const prevButton = controlsRoot.querySelector('[data-news-prev]');
        const nextButton = controlsRoot.querySelector('[data-news-next]');

        if (!track || cards.length === 0) {
            return;
        }

        let currentIndex = 0;
        let maxIndex = 0;
        let scrollRaf = null;
        let pointerDown = false;

        const getPerView = () => {
            const rawValue = window.getComputedStyle(carousel).getPropertyValue('--news-visible');
            const parsed = Number.parseInt(rawValue || '4', 10);
            if (Number.isNaN(parsed) || parsed <= 0) {
                return 4;
            }
            return parsed;
        };

        const updateControls = () => {
            const isStatic = maxIndex <= 0;
            if (prevButton) {
                prevButton.disabled = isStatic;
            }
            if (nextButton) {
                nextButton.disabled = isStatic;
            }
        };

        const getTrackGap = () => {
            const styles = window.getComputedStyle(track);
            const rawGap = styles.columnGap || styles.gap || '0';
            const gap = Number.parseFloat(rawGap);
            if (Number.isNaN(gap) || gap < 0) {
                return 0;
            }
            return gap;
        };

        const getCardStep = () => {
            if (!cards[0]) {
                return carousel.clientWidth;
            }
            return cards[0].getBoundingClientRect().width + getTrackGap();
        };

        const recalculateBounds = () => {
            const perView = getPerView();
            maxIndex = Math.max(cards.length - perView, 0);
            currentIndex = Math.max(0, Math.min(currentIndex, maxIndex));
        };

        const goToIndex = (index, options = {}) => {
            const { wrap = false, behavior = scrollBehavior() } = options;
            if (maxIndex <= 0) {
                currentIndex = 0;
                carousel.scrollTo({ left: 0, behavior });
                updateControls();
                return;
            }
            if (wrap) {
                const totalPositions = maxIndex + 1;
                currentIndex = ((index % totalPositions) + totalPositions) % totalPositions;
            } else {
                currentIndex = Math.max(0, Math.min(index, maxIndex));
            }

            const step = getCardStep();
            carousel.scrollTo({
                left: currentIndex * step,
                behavior,
            });
            updateControls();
        };

        const syncIndexFromScroll = () => {
            if (scrollRaf) {
                return;
            }
            scrollRaf = window.requestAnimationFrame(() => {
                scrollRaf = null;
                const step = getCardStep();
                if (step <= 0) {
                    return;
                }
                const rawIndex = Math.round(carousel.scrollLeft / step);
                currentIndex = Math.max(0, Math.min(rawIndex, maxIndex));
                updateControls();
            });
        };

        const rotation = createCarouselRotation(carousel, () => goToIndex(currentIndex + 1, { wrap: true, behavior: scrollBehavior() }), 5200, { key: 'noticias', scope: controlsRoot, enabled: () => maxIndex > 0 });
        const stopAutoplay = rotation.stop;
        const startAutoplay = rotation.start;

        if (prevButton) {
            prevButton.addEventListener('click', () => {
                stopAutoplay();
                goToIndex(currentIndex - 1, { wrap: false, behavior: scrollBehavior() });
                startAutoplay();
            });
        }

        if (nextButton) {
            nextButton.addEventListener('click', () => {
                stopAutoplay();
                goToIndex(currentIndex + 1, { wrap: false, behavior: scrollBehavior() });
                startAutoplay();
            });
        }

        carousel.addEventListener('scroll', syncIndexFromScroll, { passive: true });
        carousel.addEventListener('pointerdown', () => {
            pointerDown = true;
            stopAutoplay();
        });
        carousel.addEventListener('pointerup', () => {
            if (!pointerDown) {
                return;
            }
            pointerDown = false;
            startAutoplay();
        });
        carousel.addEventListener('pointerleave', () => {
            if (!pointerDown) {
                return;
            }
            pointerDown = false;
            startAutoplay();
        });

        carousel.addEventListener('mouseenter', stopAutoplay);
        carousel.addEventListener('mouseleave', startAutoplay);
        carousel.addEventListener('focusin', stopAutoplay);
        carousel.addEventListener('focusout', (event) => {
            if (!carousel.contains(event.relatedTarget)) {
                startAutoplay();
            }
        });

        window.addEventListener('resize', () => {
            recalculateBounds();
            goToIndex(currentIndex, { wrap: false, behavior: 'auto' });
        });

        recalculateBounds();
        goToIndex(0, { wrap: false, behavior: 'auto' });
        startAutoplay();
    };

    const initNewsCarousels = () => {
        const carousels = document.querySelectorAll('[data-news-carousel]');
        carousels.forEach((carousel) => initNewsCarousel(carousel));
    };

    const initNewsGallery = (gallery) => {
        const slides = Array.from(gallery.querySelectorAll('[data-news-gallery-slide]'));
        if (slides.length === 0) {
            return;
        }

        const thumbs = Array.from(gallery.querySelectorAll('[data-news-gallery-thumb]'));
        const prevButtons = Array.from(gallery.querySelectorAll('[data-news-gallery-prev]'));
        const nextButtons = Array.from(gallery.querySelectorAll('[data-news-gallery-next]'));
        const openButtons = Array.from(gallery.querySelectorAll('[data-news-gallery-open]'));
        const closeButtons = Array.from(gallery.querySelectorAll('[data-news-gallery-close]'));
        const lightbox = gallery.querySelector('[data-news-gallery-lightbox]');
        const lightboxImage = gallery.querySelector('[data-news-gallery-lightbox-image]');

        let currentIndex = 0;

        const setSlide = (index) => {
            const normalizedIndex = (index + slides.length) % slides.length;
            currentIndex = normalizedIndex;

            slides.forEach((slide, slideIndex) => {
                const isActive = slideIndex === normalizedIndex;
                slide.classList.toggle('is-active', isActive);
                slide.setAttribute('aria-hidden', isActive ? 'false' : 'true');
                slide.inert = !isActive;
            });

            thumbs.forEach((thumb, thumbIndex) => {
                const isActive = thumbIndex === normalizedIndex;
                thumb.classList.toggle('is-active', isActive);
                thumb.setAttribute('aria-selected', isActive ? 'true' : 'false');
                thumb.tabIndex = isActive ? 0 : -1;
            });

            if (lightbox && lightboxImage) {
                const activeImage = slides[normalizedIndex].querySelector('.single-noticia-gallery__image');
                if (activeImage) {
                    const fullSrc = activeImage.getAttribute('data-full-src') || activeImage.getAttribute('src') || '';
                    const altText = activeImage.getAttribute('alt') || '';
                    lightboxImage.setAttribute('src', fullSrc);
                    lightboxImage.setAttribute('alt', altText);
                }
            }
        };

        let lightboxOpener = null;
        const toggleLightbox = (isOpen) => {
            if (!lightbox) {
                return;
            }

            if (isOpen) {
                lightboxOpener = document.activeElement;
                lightbox.removeAttribute('hidden');
                lightbox.setAttribute('aria-hidden', 'false');
                document.body.classList.add('has-news-gallery-lightbox');
                lightbox.querySelector('.single-noticia-gallery__lightbox-close')?.focus();
            } else {
                const wasOpen = !lightbox.hasAttribute('hidden');
                lightbox.setAttribute('hidden', 'hidden');
                lightbox.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('has-news-gallery-lightbox');
                if (wasOpen && lightboxOpener?.isConnected) lightboxOpener.focus();
            }
        };

        prevButtons.forEach((button) => {
            button.addEventListener('click', () => {
                setSlide(currentIndex - 1);
            });
        });

        nextButtons.forEach((button) => {
            button.addEventListener('click', () => {
                setSlide(currentIndex + 1);
            });
        });

        thumbs.forEach((thumb) => {
            thumb.addEventListener('click', () => {
                const index = Number.parseInt(thumb.dataset.index || '0', 10);
                if (!Number.isNaN(index)) {
                    setSlide(index);
                }
            });
        });

        thumbs.forEach((thumb, index) => thumb.addEventListener('keydown', (event) => {
            if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
            event.preventDefault();
            const target = event.key === 'Home' ? 0 : event.key === 'End' ? thumbs.length - 1 : (index + (event.key === 'ArrowRight' ? 1 : -1) + thumbs.length) % thumbs.length;
            setSlide(target);
            thumbs[target].focus();
        }));

        openButtons.forEach((button) => {
            button.addEventListener('click', () => {
                toggleLightbox(true);
            });
        });

        closeButtons.forEach((button) => {
            button.addEventListener('click', () => {
                toggleLightbox(false);
            });
        });

        if (lightbox) {
            lightbox.addEventListener('click', (event) => {
                const target = event.target;
                if (!(target instanceof HTMLElement)) {
                    return;
                }

                if (target === lightbox) {
                    toggleLightbox(false);
                }
            });
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Tab' && lightbox && !lightbox.hasAttribute('hidden')) {
                const buttons = Array.from(lightbox.querySelectorAll('[role="dialog"] button:not([disabled])'));
                const first = buttons[0];
                const last = buttons[buttons.length - 1];
                if ((event.shiftKey && document.activeElement === first) || (!event.shiftKey && document.activeElement === last) || !lightbox.contains(document.activeElement)) {
                    event.preventDefault();
                    (event.shiftKey ? last : first)?.focus();
                }
            }
            if (event.key === 'Escape') {
                toggleLightbox(false);
            }

            if (event.key === 'ArrowLeft') {
                const isLightboxOpen = lightbox && !lightbox.hasAttribute('hidden');
                if (isLightboxOpen) {
                    event.preventDefault();
                    setSlide(currentIndex - 1);
                }
            }

            if (event.key === 'ArrowRight') {
                const isLightboxOpen = lightbox && !lightbox.hasAttribute('hidden');
                if (isLightboxOpen) {
                    event.preventDefault();
                    setSlide(currentIndex + 1);
                }
            }
        });

        setSlide(0);
    };

    const initNewsGalleries = () => {
        const galleries = document.querySelectorAll('[data-news-gallery]');
        galleries.forEach((gallery) => initNewsGallery(gallery));
    };

    const initSiteSearch = () => {
        const searchRoots = document.querySelectorAll('[data-site-search]');
        if (searchRoots.length === 0) {
            return;
        }

        const toAbsoluteUrl = (path) => {
            const value = String(path || '').trim();
            if (value === '') {
                return '';
            }

            try {
                return new URL(value, window.location.origin).href;
            } catch (_error) {
                return value;
            }
        };

        const isBlockedWordPressUrl = (url) => {
            const absoluteUrl = toAbsoluteUrl(url);
            if (absoluteUrl === '') {
                return true;
            }

            let parsedUrl = null;
            try {
                parsedUrl = new URL(absoluteUrl, window.location.origin);
            } catch (_error) {
                return true;
            }

            const normalizedPath = String(parsedUrl.pathname || '').toLowerCase();
            const normalizedSearch = String(parsedUrl.search || '').toLowerCase();
            const blockedPathTokens = ['/wp-admin', '/wp-content', '/wp-includes', '/wp-login.php', '/xmlrpc.php'];

            if (blockedPathTokens.some((token) => normalizedPath.includes(token))) {
                return true;
            }

            const blockedQueryTokens = ['wp-admin', 'wp-content', 'wp-includes', 'rest_route=/wp/', '/wp-json/wp/'];
            return blockedQueryTokens.some((token) => normalizedSearch.includes(token));
        };

        const homeUrl = searchRoots[0].querySelector('[data-search-form]').action;
        const homeLink = (suffix) => new URL(suffix, homeUrl).href;
        const recommendedEntries = [
            { label: wp.i18n.__("Permiso de circulacion", 'sitio-cero'), url: homeLink('?s=permiso+circulacion') },
            { label: wp.i18n.__("Pago de patentes", 'sitio-cero'), url: homeLink('?s=patentes') },
            { label: wp.i18n.__("Noticias municipales", 'sitio-cero'), url: homeLink('?categoria_noticia=noticias') },
            { label: wp.i18n.__("Categoria noticias", 'sitio-cero'), url: homeLink('?categoria_noticia=noticias') },
            { label: wp.i18n.__("Direcciones municipales", 'sitio-cero'), url: homeLink('?post_type=direccion_municipal') },
            { label: wp.i18n.__("Plan Regulador", 'sitio-cero'), url: homeLink('?post_type=plan_regulador') },
            { label: wp.i18n.__("Eventos en Concepcion", 'sitio-cero'), url: homeLink('?post_type=evento_municipal') },
            { label: wp.i18n.__("Avisos municipales", 'sitio-cero'), url: homeLink('?post_type=aviso') },
            { label: wp.i18n.__("Oficina virtual", 'sitio-cero'), url: homeLink('#canales') },
            { label: wp.i18n.__("Transparencia municipal", 'sitio-cero'), url: homeLink('?s=transparencia') }
        ];
        const noticiasCategoryEntry = recommendedEntries[3];

        const normalizeText = (value) => String(value || '')
            .trim()
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');

        const blockedSearchTokens = new Set([
            'wp-admin',
            'wp-content',
            'wp-includes',
            'wp-json',
            'wp-login',
            'xmlrpc',
            'wordpress',
            'wp'
        ]);

        const sanitizeQueryForMatching = (value) => normalizeText(value)
            .split(/\s+/)
            .map((token) => token.trim().replace(/[^a-z0-9_-]/g, ''))
            .filter((token) => token !== '' && !blockedSearchTokens.has(token))
            .join(' ');

        const siteLinkEntries = Array.from(document.querySelectorAll('a[href]'))
            .map((link) => {
                if (!(link instanceof HTMLAnchorElement)) {
                    return null;
                }

                const href = String(link.getAttribute('href') || '').trim();
                if (href === '' || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('tel:') || href.startsWith('mailto:')) {
                    return null;
                }

                let parsedUrl = null;
                try {
                    parsedUrl = new URL(href, window.location.origin);
                } catch (_error) {
                    return null;
                }

                if (parsedUrl.origin !== window.location.origin) {
                    return null;
                }

                const label = String(link.textContent || '').replace(/\s+/g, ' ').trim();
                const normalizedPath = `${parsedUrl.pathname}${parsedUrl.search}${parsedUrl.hash}`;
                const absoluteUrl = toAbsoluteUrl(normalizedPath);

                if (absoluteUrl === '' || isBlockedWordPressUrl(absoluteUrl)) {
                    return null;
                }

                return {
                    label: label !== '' ? label : absoluteUrl,
                    url: absoluteUrl
                };
            })
            .filter(Boolean);

        searchRoots.forEach((root) => {
            const trigger = root.querySelector('[data-search-trigger]');
            const panel = root.querySelector('[data-search-panel]');
            const form = root.querySelector('[data-search-form]');
            const input = root.querySelector('[data-search-input]');
            const suggestionPanel = root.querySelector('[data-search-suggestions-panel]');
            const suggestionsList = root.querySelector('[data-search-suggestions]');

            if (!form || !input || !suggestionPanel || !suggestionsList) {
                return;
            }

            const endpoint = root.dataset.searchEndpoint;
            const subtypes = (root.dataset.searchTypes || '').split(',').filter(Boolean);
            let isOpen = false;
            let closeTimer = null;
            let debounceTimer = null;
            let abortController = null;
            let activeIndex = -1;
            let renderedSuggestions = [];

            const setOpenState = (nextOpenState) => {
                isOpen = nextOpenState;
                root.classList.toggle('is-search-open', nextOpenState);
                trigger?.setAttribute('aria-expanded', String(nextOpenState));
                if (panel) panel.inert = !nextOpenState;
                suggestionPanel.hidden = !nextOpenState || renderedSuggestions.length === 0;
            };

            const openSearch = (focusInput = false) => {
                if (closeTimer) {
                    window.clearTimeout(closeTimer);
                    closeTimer = null;
                }
                setOpenState(true);
                if (focusInput) {
                    window.requestAnimationFrame(() => {
                        input.focus({ preventScroll: true });
                    });
                }
            };

            const closeSearch = () => {
                cancelSuggestionUpdate();
                setOpenState(false);
                setActiveSuggestion(-1);
            };

            const scheduleClose = () => {
                if (closeTimer) {
                    window.clearTimeout(closeTimer);
                }
                closeTimer = window.setTimeout(() => {
                    closeSearch();
                }, 220);
            };

            const toSuggestion = (item) => {
                if (typeof item === 'string') {
                    return {
                        label: item.trim(),
                        url: ''
                    };
                }

                if (!item || typeof item !== 'object') {
                    return {
                        label: '',
                        url: ''
                    };
                }

                const rawLabel = typeof item.label === 'string' ? item.label : '';
                const rawUrl = typeof item.url === 'string' ? item.url : '';
                const label = rawLabel.trim();
                const url = rawUrl.trim();

                if (label !== '') {
                    return { label, url };
                }

                return {
                    label: url,
                    url
                };
            };

            const dedupeSuggestions = (suggestions) => {
                const seen = new Set();
                return suggestions.filter((suggestion) => {
                    const key = suggestion.url || normalizeText(suggestion.label);
                    if (!key || seen.has(key)) {
                        return false;
                    }
                    seen.add(key);
                    return true;
                });
            };

            const isSubsequenceMatch = (candidate, query) => {
                if (query === '') {
                    return true;
                }

                let queryIndex = 0;
                for (let index = 0; index < candidate.length; index += 1) {
                    if (candidate[index] === query[queryIndex]) {
                        queryIndex += 1;
                        if (queryIndex >= query.length) {
                            return true;
                        }
                    }
                }

                return false;
            };

            const tokenizeQuery = (value) => sanitizeQueryForMatching(value)
                .split(/\s+/)
                .map((token) => token.trim())
                .filter((token) => token !== '');

            const levenshteinDistance = (left, right) => {
                const leftLength = left.length;
                const rightLength = right.length;

                if (leftLength === 0) {
                    return rightLength;
                }
                if (rightLength === 0) {
                    return leftLength;
                }

                const matrix = Array.from({ length: rightLength + 1 }, () => new Array(leftLength + 1).fill(0));
                for (let leftIndex = 0; leftIndex <= leftLength; leftIndex += 1) {
                    matrix[0][leftIndex] = leftIndex;
                }
                for (let rightIndex = 0; rightIndex <= rightLength; rightIndex += 1) {
                    matrix[rightIndex][0] = rightIndex;
                }

                for (let rightIndex = 1; rightIndex <= rightLength; rightIndex += 1) {
                    for (let leftIndex = 1; leftIndex <= leftLength; leftIndex += 1) {
                        const substitutionCost = left[leftIndex - 1] === right[rightIndex - 1] ? 0 : 1;
                        matrix[rightIndex][leftIndex] = Math.min(
                            matrix[rightIndex - 1][leftIndex] + 1,
                            matrix[rightIndex][leftIndex - 1] + 1,
                            matrix[rightIndex - 1][leftIndex - 1] + substitutionCost
                        );
                    }
                }

                return matrix[rightLength][leftLength];
            };

            const getSuggestionScore = (candidateText, queryText) => {
                const candidate = normalizeText(candidateText);
                const query = sanitizeQueryForMatching(queryText);
                const queryTokens = tokenizeQuery(query);

                if (candidate === '' || query === '') {
                    return 0;
                }

                let score = 0;

                if (candidate === query) {
                    score += 220;
                }

                if (candidate.startsWith(query)) {
                    score += 140;
                }

                const words = candidate.split(/\s+/).filter((word) => word !== '');
                if (words.some((word) => word.startsWith(query))) {
                    score += 120;
                }

                if (candidate.includes(query)) {
                    score += 98;
                }

                if (isSubsequenceMatch(candidate, query)) {
                    score += 76;
                }

                if (queryTokens.length > 1) {
                    let matchedExactTokenCount = 0;
                    let matchedPartialTokenCount = 0;
                    let matchedFuzzyTokenCount = 0;

                    queryTokens.forEach((token) => {
                        if (token === '') {
                            return;
                        }

                        if (candidate.includes(token) || words.some((word) => word.startsWith(token))) {
                            matchedExactTokenCount += 1;
                            return;
                        }

                        if (isSubsequenceMatch(candidate, token)) {
                            matchedPartialTokenCount += 1;
                            return;
                        }

                        const compactToken = token.replace(/[^a-z0-9]/g, '');
                        const compactCandidate = candidate.replace(/[^a-z0-9]/g, '');
                        if (compactToken === '' || compactCandidate === '') {
                            return;
                        }

                        const fuzzyWindow = compactCandidate.length > compactToken.length + 3
                            ? compactCandidate.slice(0, compactToken.length + 3)
                            : compactCandidate;
                        const tokenDistance = levenshteinDistance(fuzzyWindow, compactToken);
                        const tokenTolerance = compactToken.length <= 4 ? 1 : 2;

                        if (tokenDistance <= tokenTolerance) {
                            matchedFuzzyTokenCount += 1;
                        }
                    });

                    score += (matchedExactTokenCount * 34) + (matchedPartialTokenCount * 18) + (matchedFuzzyTokenCount * 12);

                    if (matchedExactTokenCount === queryTokens.length) {
                        score += 70;
                    } else if (matchedExactTokenCount + matchedPartialTokenCount === queryTokens.length) {
                        score += 48;
                    } else if (matchedExactTokenCount > 0) {
                        score += 22;
                    }
                }

                const compactCandidate = candidate.replace(/[^a-z0-9]/g, '');
                const compactQuery = query.replace(/[^a-z0-9]/g, '');
                if (compactCandidate === '' || compactQuery === '') {
                    return score;
                }

                const queryLength = compactQuery.length;
                const candidateWindow = compactCandidate.length > queryLength + 4
                    ? compactCandidate.slice(0, queryLength + 4)
                    : compactCandidate;

                const distance = levenshteinDistance(candidateWindow, compactQuery);
                const ratio = 1 - (distance / Math.max(candidateWindow.length, compactQuery.length, 1));

                if (queryLength <= 4 && distance <= 2) {
                    score += 52 + Math.round((ratio + 0.25) * 10);
                }

                if (ratio >= 0.58) {
                    score += 48 + Math.round(ratio * 18);
                }

                return score;
            };

            const sortSuggestionsBySensitivity = (items, query, limit = 8) => {
                const normalizedQuery = sanitizeQueryForMatching(query);
                const source = items.map(toSuggestion).filter((item) => item.label);

                if (normalizedQuery === '') {
                    return dedupeSuggestions(source).slice(0, limit);
                }

                const ranked = source
                    .map((item, index) => {
                        const labelScore = getSuggestionScore(item.label, normalizedQuery);
                        const urlScore = getSuggestionScore(item.url, normalizedQuery);
                        return {
                            item,
                            score: Math.max(labelScore, Math.round(urlScore * 0.95)),
                            index
                        };
                    })
                    .filter((entry) => entry.score > 0)
                    .sort((a, b) => {
                        if (b.score !== a.score) {
                            return b.score - a.score;
                        }
                        if (a.item.label.length !== b.item.label.length) {
                            return a.item.label.length - b.item.label.length;
                        }
                        return a.index - b.index;
                    })
                    .map((entry) => entry.item);
                return dedupeSuggestions(ranked).slice(0, limit);
            };

            const getRecommendedSuggestions = (query) => sortSuggestionsBySensitivity(recommendedEntries, query, 6);

            const selectSuggestion = (suggestion) => {
                if (suggestion.url) {
                    window.location.assign(suggestion.url);
                    return;
                }

                input.value = suggestion.label;
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
            };

            const renderSuggestions = (items) => {
                renderedSuggestions = items;
                activeIndex = -1;
                suggestionsList.replaceChildren(...items.map((item) => {
                    const listItem = document.createElement('li');
                    const button = document.createElement('button');
                    const label = document.createElement('span');
                    listItem.className = 'site-header-search-suggest__item';
                    button.type = 'button';
                    button.className = 'site-header-search-suggest__btn';
                    button.addEventListener('click', () => selectSuggestion(item));
                    label.className = 'site-header-search-suggest__label';
                    label.textContent = item.label;
                    button.append(label);
                    listItem.append(button);
                    return listItem;
                }));
                suggestionPanel.hidden = !isOpen || items.length === 0;
            };

            const setActiveSuggestion = (nextIndex) => {
                suggestionsList.querySelector('.is-active')?.classList.remove('is-active');
                activeIndex = nextIndex;
                if (activeIndex >= 0) {
                    const activeButton = suggestionsList.querySelectorAll('button')[activeIndex];
                    activeButton.classList.add('is-active');
                    activeButton.scrollIntoView({ block: 'nearest' });
                }
            };

            const fetchSiteSuggestions = async (query, signal) => {
                const normalizedQuery = sanitizeQueryForMatching(query);
                if (!normalizedQuery || !endpoint) {
                    return [];
                }

                const fetchSearch = (params) => {
                    const url = new URL(endpoint, window.location.href);
                    params.forEach((value, key) => url.searchParams.append(key, value));
                    return window.fetch(url, { credentials: 'same-origin', signal });
                };

                const buildEntries = (payload) => {
                    if (!Array.isArray(payload)) {
                        return [];
                    }

                    return payload
                        .map((item) => {
                            if (!item || typeof item !== 'object') {
                                return null;
                            }
                            const title = typeof item.title === 'string' ? item.title.trim() : '';
                            const url = typeof item.url === 'string' ? item.url.trim() : '';
                            if (title === '' && url === '') {
                                return null;
                            }
                            const normalizedUrl = toAbsoluteUrl(url);
                            if (isBlockedWordPressUrl(normalizedUrl)) {
                                return null;
                            }
                            return {
                                label: title !== '' ? title : url,
                                url: normalizedUrl
                            };
                        })
                        .filter(Boolean);
                };

                const postParams = new URLSearchParams();
                postParams.set('search', normalizedQuery);
                postParams.set('per_page', '12');
                postParams.set('_fields', 'title,url,subtype');
                subtypes.forEach((subtype) => {
                    postParams.append('subtype[]', subtype);
                });

                const termParams = new URLSearchParams();
                termParams.set('type', 'term');
                termParams.set('search', normalizedQuery);
                termParams.set('per_page', '8');
                termParams.set('_fields', 'title,url,subtype');
                termParams.append('subtype[]', 'categoria_noticia');

                try {
                    const settledResponses = await Promise.allSettled([fetchSearch(postParams), fetchSearch(termParams)]);
                    const responsePayloads = await Promise.all(
                        settledResponses.map(async (settled) => {
                            if (settled.status !== 'fulfilled') {
                                return null;
                            }
                            const response = settled.value;
                            if (!response.ok) {
                                return null;
                            }

                            try {
                                return await response.json();
                            } catch (_error) {
                                return null;
                            }
                        })
                    );

                    const mergedEntries = responsePayloads.flatMap((payload) => buildEntries(payload));
                    return sortSuggestionsBySensitivity(mergedEntries, normalizedQuery, 12);
                } catch (_error) {
                    return [];
                }
            };

            const cancelSuggestionUpdate = () => {
                window.clearTimeout(debounceTimer);
                abortController?.abort();
            };

            const updateSuggestions = () => {
                cancelSuggestionUpdate();
                setActiveSuggestion(-1);
                const query = input.value.trim();
                abortController = new AbortController();
                const { signal } = abortController;

                debounceTimer = window.setTimeout(async () => {
                    const recommended = getRecommendedSuggestions(query);
                    const siteSuggestions = await fetchSiteSuggestions(query, signal);
                    if (signal.aborted) return;
                    const normalizedQuery = sanitizeQueryForMatching(query);
                    const mustPrioritizeNoticias = normalizedQuery.includes('noticia');
                    const merged = sortSuggestionsBySensitivity(
                        [
                            ...(mustPrioritizeNoticias ? [noticiasCategoryEntry] : []),
                            ...recommended,
                            ...siteSuggestions,
                            ...siteLinkEntries
                        ],
                        query,
                        10
                    );
                    renderSuggestions(merged);
                }, 70);
            };

            if (trigger) {
                trigger.addEventListener('mouseenter', () => {
                    openSearch();
                    updateSuggestions();
                });
                trigger.addEventListener('click', () => {
                    openSearch(true);
                    updateSuggestions();
                });
                root.addEventListener('mouseenter', () => openSearch());
                root.addEventListener('mouseleave', () => {
                    if (!root.contains(document.activeElement)) scheduleClose();
                });
            }

            root.addEventListener('focusin', (event) => {
                if (event.target !== trigger) openSearch();
            });

            root.addEventListener('focusout', (event) => {
                if (!root.contains(event.relatedTarget)) scheduleClose();
            });

            input.addEventListener('focus', updateSuggestions);
            input.addEventListener('input', () => {
                openSearch();
                updateSuggestions();
            });

            input.addEventListener('keydown', (event) => {
                const count = renderedSuggestions.length;
                if (!isOpen || !count) {
                    return;
                }

                if (event.key === 'Enter' && activeIndex >= 0) {
                    event.preventDefault();
                    if (!event.isComposing && event.keyCode !== 229) {
                        selectSuggestion(renderedSuggestions[activeIndex]);
                    }
                    return;
                }

                if (!event.isComposing && event.key === 'ArrowDown') {
                    event.preventDefault();
                    setActiveSuggestion((activeIndex + 1) % count);
                } else if (!event.isComposing && event.key === 'ArrowUp') {
                    event.preventDefault();
                    setActiveSuggestion(activeIndex > 0 ? activeIndex - 1 : count - 1);
                }
            });

            form.addEventListener('submit', (event) => {
                const value = input.value.trim();
                if (value === '') {
                    event.preventDefault();
                    input.focus();
                }
            });

            document.addEventListener('click', (event) => {
                const target = event.target;
                if (target instanceof Node && root.contains(target)) {
                    return;
                }
                closeSearch();
            });

            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape' || event.defaultPrevented || event.isComposing || !isOpen) {
                    return;
                }
                const hadFocus = root.contains(document.activeElement);
                closeSearch();
                if (hadFocus) {
                    event.preventDefault();
                    trigger?.focus({ preventScroll: true });
                }
            });

            setOpenState(false);
            renderSuggestions(getRecommendedSuggestions(''));
        });
    };

    initPageScroll();
    initNavigation();
    initHeroSliders();
    initAvisosCarousels();
    initNewsCarousels();
    initNewsGalleries();
    initSiteSearch();
})();
