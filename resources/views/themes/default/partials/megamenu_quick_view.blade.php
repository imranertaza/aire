@pushOnce('styles')
    <link rel="stylesheet"
        href="{{ theme_asset('css/megamenu.css') }}?v={{ @filemtime(public_path('themes/default/assets/css/megamenu.css')) ?: time() }}">
@endpushOnce

<!-- Quick View Modal Blurred Backdrop -->
<div id="quickviewBackdrop" class="quickview-backdrop" aria-hidden="true"></div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const overlays = document.querySelectorAll('.megamenu-quickview-overlay');
        if (!overlays.length) return;

        // Ensure backdrop is a direct child of <body> to avoid stacking context traps
        const backdrop = document.getElementById('quickviewBackdrop');
        if (backdrop && backdrop.parentElement !== document.body) {
            document.body.appendChild(backdrop);
        }

        // Move modal showcase overlays to document.body so they are not trapped inside containers or affected by ancestor styling
        document.querySelectorAll('.category-showcase-quickview-overlay').forEach(ov => {
            ov.setAttribute('data-lenis-prevent', '');
            if (ov.parentElement !== document.body) {
                document.body.appendChild(ov);
            }
        });

        let activeOverlay = null;
        let activeTrigger = null;
        let hideTimer = null;
        let isManuallyClosed = false;
        let isPinnedByClick = false;

        function positionSidebarOverlay(overlay, trigger) {
            if (!overlay || !trigger) return;
            const mainContainer = trigger.closest('.main-container, main.container') || document.querySelector('.main-container');
            const aside = trigger.closest('aside') || (mainContainer ? mainContainer.querySelector('aside') : document.querySelector('aside'));
            const header = document.querySelector('.site-header');
            const centerFeed = mainContainer ? mainContainer.querySelector('.center-feed') : document.querySelector('.center-feed');

            const htmlZoom = parseFloat(getComputedStyle(document.documentElement).zoom) || 1;
            const headerRect = header ? header.getBoundingClientRect() : { bottom: 0 };
            const triggerRect = trigger.getBoundingClientRect();
            const asideRect = aside ? aside.getBoundingClientRect() : triggerRect;
            const targetAreaRect = centerFeed ? centerFeed.getBoundingClientRect() : (mainContainer ? mainContainer.getBoundingClientRect() : null);

            const leftPos = Math.round((asideRect.right / htmlZoom) + 12);
            const minTop = Math.round((headerRect.bottom / htmlZoom) + 8);
            let topPos = Math.round(Math.max(minTop, (triggerRect.top / htmlZoom) - 4));
            const widthPx = targetAreaRect ? Math.max(320, Math.round((targetAreaRect.width / htmlZoom) - 24)) : 720;

            const viewportCssHeight = Math.round(window.innerHeight / htmlZoom);
            const cardEl = overlay.querySelector('.air-purifiers-quickview-card');
            const naturalCardHeight = cardEl ? cardEl.scrollHeight : 520;
            if (topPos + naturalCardHeight > viewportCssHeight - 16) {
                topPos = Math.max(minTop, viewportCssHeight - naturalCardHeight - 16);
            }

            overlay.style.setProperty('--qv-zoom', htmlZoom);
            overlay.style.setProperty('--qv-sidebar-left', leftPos + 'px');
            overlay.style.setProperty('--qv-sidebar-top', topPos + 'px');
            overlay.style.setProperty('--qv-sidebar-width', widthPx + 'px');

            if (backdrop) {
                backdrop.classList.add('is-sidebar-mode');
                backdrop.style.setProperty('--qv-backdrop-top', Math.max(0, Math.round(headerRect.bottom / htmlZoom)) + 'px');
                backdrop.style.setProperty('--qv-backdrop-left', Math.round(asideRect.right / htmlZoom) + 'px');
            }
        }

        function openOverlay(overlay, trigger) {
            if (isManuallyClosed && activeOverlay === overlay) return;
            clearTimeout(hideTimer);

            // If another overlay is open, close it instantly
            if (activeOverlay && activeOverlay !== overlay) {
                closeOverlay(activeOverlay, true);
            }

            activeOverlay = overlay;
            activeTrigger = trigger || null;
            isManuallyClosed = false;

            const isCategoryFlyoutTrigger = !!(trigger && (
                trigger.classList.contains('sidebar-quickview-btn') ||
                trigger.classList.contains('category-quickview-trigger') ||
                trigger.closest('.sidebar-quickview-wrapper')
            ));
            if (isCategoryFlyoutTrigger) {
                overlay.classList.add('sidebar-megamenu-overlay');
                document.body.classList.add('quickview-sidebar-open');
                positionSidebarOverlay(overlay, trigger);
                void overlay.offsetHeight; // Force reflow so slide-down transition plays smoothly
            } else {
                overlay.classList.remove('sidebar-megamenu-overlay');
                document.body.classList.remove('quickview-sidebar-open');
                if (backdrop) {
                    backdrop.classList.remove('is-sidebar-mode');
                }
            }

            overlay.classList.add('is-active');
            overlay.setAttribute('aria-hidden', 'false');
            overlay.closest('.category-section-header')?.classList.add('quickview-open');
            if (overlay.closest('.site-header')) {
                document.body.classList.add('quickview-header-open');
            }
            if (trigger) {
                trigger.setAttribute('aria-expanded', 'true');
            }
            if (backdrop) {
                backdrop.classList.add('is-active');
            }
            document.documentElement.classList.add('quickview-modal-open');
            document.body.classList.add('quickview-modal-open');
            if (window.lenisInstance && typeof window.lenisInstance.stop === 'function') {
                window.lenisInstance.stop();
            }
        }

        function scheduleClose(delay = 180) {
            if (isPinnedByClick) return;
            clearTimeout(hideTimer);
            hideTimer = setTimeout(function() {
                if (activeOverlay) {
                    closeOverlay(activeOverlay);
                }
            }, delay);
        }

        function closeOverlay(overlay, instant = false) {
            if (!overlay) return;
            clearTimeout(hideTimer);
            isPinnedByClick = false;
            overlay.classList.remove('is-active', 'sidebar-megamenu-overlay');
            overlay.style.removeProperty('--qv-sidebar-left');
            overlay.style.removeProperty('--qv-sidebar-top');
            overlay.style.removeProperty('--qv-sidebar-width');
            overlay.setAttribute('aria-hidden', 'true');
            overlay.closest('.category-section-header')?.classList.remove('quickview-open');
            document.body.classList.remove('quickview-header-open', 'quickview-sidebar-open');
            const targetId = overlay.id;
            const triggers = document.querySelectorAll('[data-megamenu-target="' + targetId + '"]');
            triggers.forEach(t => t.setAttribute('aria-expanded', 'false'));
            if (activeOverlay === overlay) {
                activeOverlay = null;
                activeTrigger = null;
            }
            if (backdrop) {
                backdrop.classList.remove('is-active', 'is-sidebar-mode');
                backdrop.style.removeProperty('--qv-backdrop-top');
                backdrop.style.removeProperty('--qv-backdrop-left');
            }
            document.documentElement.classList.remove('quickview-modal-open');
            document.body.classList.remove('quickview-modal-open');
            if (window.lenisInstance && typeof window.lenisInstance.start === 'function') {
                window.lenisInstance.start();
            }
        }

        window.addEventListener('resize', function() {
            if (activeOverlay && activeTrigger && activeOverlay.classList.contains('sidebar-megamenu-overlay')) {
                positionSidebarOverlay(activeOverlay, activeTrigger);
            }
        });

        // Backdrop click closes the active modal
        if (backdrop) {
            backdrop.addEventListener('click', function(e) {
                if (activeOverlay) {
                    isManuallyClosed = true;
                    isPinnedByClick = false;
                    closeOverlay(activeOverlay, true);
                }
            });
        }

        // Attach listeners to all triggers
        const allTriggers = document.querySelectorAll('[data-megamenu-target]');
        allTriggers.forEach(trigger => {
            const targetId = trigger.getAttribute('data-megamenu-target');
            const targetOverlay = document.getElementById(targetId) ||
                document.querySelector('[data-megamenu-alias="' + targetId + '"]') ||
                document.querySelector('[data-megamenu-id="' + targetId + '"]');
            if (!targetOverlay) return;

            const isClickOnly = trigger.classList.contains('category-quickview-trigger') ||
                                trigger.classList.contains('sidebar-quickview-btn') ||
                                trigger.getAttribute('data-megamenu-click') === 'true' ||
                                (targetId && targetId.startsWith('quickViewSectionCat-'));

            // Only attach hover events if this trigger is NOT click-only
            if (!isClickOnly) {
                trigger.addEventListener('mouseenter', function() {
                    isManuallyClosed = false;
                    openOverlay(targetOverlay, trigger);
                });
                trigger.addEventListener('mouseleave', function() {
                    scheduleClose(220);
                });
                trigger.addEventListener('focus', function() {
                    isManuallyClosed = false;
                    openOverlay(targetOverlay, trigger);
                });
                trigger.addEventListener('blur', function() {
                    scheduleClose(220);
                });
            }

            trigger.addEventListener('click', function(e) {
                const isAnchor = trigger.tagName.toLowerCase() === 'a';
                const href = trigger.getAttribute('href');
                if (!isAnchor || !href || href === '#' || href.startsWith('javascript:')) {
                    e.preventDefault();
                }
                if (activeOverlay === targetOverlay) {
                    isManuallyClosed = true;
                    isPinnedByClick = false;
                    closeOverlay(targetOverlay, true);
                } else {
                    isManuallyClosed = false;
                    isPinnedByClick = true;
                    openOverlay(targetOverlay, trigger);
                }
            });
        });

        // Hover & click handling for each overlay
        overlays.forEach(overlay => {
            // Clicking directly on the backdrop area outside the card closes the modal
            overlay.addEventListener('click', function(e) {
                if (e.target === overlay) {
                    isManuallyClosed = true;
                    isPinnedByClick = false;
                    closeOverlay(overlay, true);
                }
            });

            overlay.addEventListener('mouseenter', function() {
                clearTimeout(hideTimer);
                activeOverlay = overlay;
            });
            overlay.addEventListener('mouseleave', function() {
                isManuallyClosed = false;
                scheduleClose(180);
            });

            // Close button inside overlay
            const closeBtn = overlay.querySelector('.quickview-close-btn');
            if (closeBtn) {
                closeBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    isManuallyClosed = true;
                    closeOverlay(overlay, true);
                });
            }

            // Carousel scroll buttons
            const carouselWrapper = overlay.querySelector('.quickview-carousel-wrapper');
            if (carouselWrapper) {
                const track = carouselWrapper.querySelector('.quickview-groups-track');
                const prevBtn = carouselWrapper.querySelector('.quickview-scroll-btn.prev');
                const nextBtn = carouselWrapper.querySelector('.quickview-scroll-btn.next');

                if (track && prevBtn) {
                    prevBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        track.scrollBy({
                            left: -380,
                            behavior: 'smooth'
                        });
                    });
                }
                if (track && nextBtn) {
                    nextBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        track.scrollBy({
                            left: 380,
                            behavior: 'smooth'
                        });
                    });
                }
            }
        });

        // Escape key closes open overlay
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && activeOverlay) {
                isManuallyClosed = true;
                closeOverlay(activeOverlay, true);
            }
        });

        // Outside click closes open overlay
        document.addEventListener('click', function(e) {
            if (activeOverlay && !activeOverlay.contains(e.target)) {
                let isTriggerClick = false;
                allTriggers.forEach(t => {
                    if (t.contains(e.target)) isTriggerClick = true;
                });
                if (!isTriggerClick) {
                    closeOverlay(activeOverlay, true);
                }
            }
        });
    });
</script>