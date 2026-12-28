/* ==========================================================
   Portal DPRD Tangerang Selatan - Global Interactive Layer
   Works seamlessly on Desktop & Mobile (Zero build step needed)
   ========================================================== */
(function () {
    'use strict';

    const prefersReducedMotion = window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ----------------------------------------------------------
       1. Toast Notification Helper
       ---------------------------------------------------------- */
    function getToastContainer() {
        let el = document.getElementById('portalToastContainer');
        if (!el) {
            el = document.createElement('div');
            el.id = 'portalToastContainer';
            el.className = 'portal-toast-container';
            el.setAttribute('aria-live', 'polite');
            document.body.appendChild(el);
        }
        return el;
    }

    window.portalToast = function (message, type = 'success') {
        const container = getToastContainer();
        const toast = document.createElement('div');
        toast.className = 'portal-toast portal-toast--' + type;
        const icon = type === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle';
        toast.innerHTML = '<i class="fas ' + icon + '" aria-hidden="true"></i><span></span>';
        toast.querySelector('span').textContent = message;
        container.appendChild(toast);

        requestAnimationFrame(() => toast.classList.add('is-visible'));

        setTimeout(() => {
            toast.classList.remove('is-visible');
            setTimeout(() => toast.remove(), 260);
        }, 3000);
    };

    /* ----------------------------------------------------------
       2. Scroll Progress Bar, Header State & Back-to-Top
       ---------------------------------------------------------- */
    const header = document.querySelector('.header');
    const progressBar = document.getElementById('scrollProgressBar');
    const backToTop = document.getElementById('backToTopBtn');

    let ticking = false;
    function onScroll() {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
            const scrollTop = window.scrollY || document.documentElement.scrollTop;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const ratio = docHeight > 0 ? Math.min(Math.max(scrollTop / docHeight, 0), 1) : 0;

            if (progressBar) {
                progressBar.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
            }
            if (header) {
                header.classList.toggle('is-scrolled', scrollTop > 16);
            }
            if (backToTop) {
                backToTop.classList.toggle('is-visible', scrollTop > 320);
            }
            ticking = false;
        });
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    if (backToTop) {
        backToTop.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: prefersReducedMotion ? 'auto' : 'smooth'
            });
        });
    }

    /* ----------------------------------------------------------
       3. Mobile Navigation Drawer + Backdrop + Scroll Lock
       ---------------------------------------------------------- */
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');
    const navBackdrop = document.getElementById('navBackdrop');
    const dropdownItems = document.querySelectorAll('.nav-item.has-dropdown');

    function setMobileMenuState(open) {
        if (!navMenu || !menuToggle) return;
        navMenu.classList.toggle('is-open', open);
        menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        document.body.classList.toggle('nav-open', open);
        if (navBackdrop) {
            navBackdrop.classList.toggle('is-visible', open);
        }
        const icon = menuToggle.querySelector('i');
        if (icon) {
            icon.classList.toggle('fa-bars', !open);
            icon.classList.toggle('fa-times', open);
        }
    }

    function setDropdownState(item, open) {
        if (!item) return;
        const toggle = item.querySelector('.nav-link-dropdown');
        item.classList.toggle('is-open', open);
        if (toggle) {
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
    }

    function closeAllDropdowns(exceptItem = null) {
        dropdownItems.forEach((item) => {
            if (item !== exceptItem) {
                setDropdownState(item, false);
            }
        });
    }

    if (menuToggle && navMenu) {
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.addEventListener('click', (event) => {
            event.stopPropagation();
            const isOpen = navMenu.classList.contains('is-open');
            setMobileMenuState(!isOpen);
            if (isOpen) closeAllDropdowns();
        });
    }

    if (navBackdrop) {
        navBackdrop.addEventListener('click', () => {
            closeAllDropdowns();
            setMobileMenuState(false);
        });
    }

    dropdownItems.forEach((item) => {
        const toggle = item.querySelector('.nav-link-dropdown');
        if (!toggle) return;
        toggle.addEventListener('click', (event) => {
            if (window.innerWidth < 1024) {
                event.preventDefault();
                const willOpen = !item.classList.contains('is-open');
                closeAllDropdowns(item);
                setDropdownState(item, willOpen);
            }
        });
    });

    // Close mobile menu after navigating via a normal link
    if (navMenu) {
        navMenu.querySelectorAll('a:not(.nav-link-dropdown)').forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    setMobileMenuState(false);
                }
            });
        });
    }

    document.addEventListener('click', (event) => {
        if (!event.target.closest('.nav-main') && !event.target.closest('#navBackdrop')) {
            closeAllDropdowns();
            if (window.innerWidth < 1024) {
                setMobileMenuState(false);
            }
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            setMobileMenuState(false);
            closeAllDropdowns();
        }
    });

    /* ----------------------------------------------------------
       4. Keyboard Shortcuts ('/' or Ctrl+K to search, Esc to close)
       ---------------------------------------------------------- */
    document.addEventListener('keydown', (event) => {
        const tag = (event.target.tagName || '').toLowerCase();
        const isTyping = tag === 'input' || tag === 'textarea' || tag === 'select' || event.target.isContentEditable;

        if (event.key === 'Escape') {
            closeAllDropdowns();
            if (window.innerWidth < 1024) {
                setMobileMenuState(false);
            }
            if (isTyping && event.target.classList.contains('search-input')) {
                event.target.blur();
            }
            return;
        }

        if ((event.key === '/' && !isTyping) || ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k')) {
            const desktopSearch = document.querySelector('.nav-desktop-search .search-input');
            if (desktopSearch && window.innerWidth >= 1024) {
                event.preventDefault();
                desktopSearch.focus();
                desktopSearch.select();
            }
        }
    });

    /* ----------------------------------------------------------
       5. Smooth Scroll Reveal (cards, rows, timeline)
       ---------------------------------------------------------- */
    const revealTargets = document.querySelectorAll(
        '.quick-service-card, .card, .tv-panel, .doc-row, .agenda-card, .timeline-card, .empty-state-box'
    );

    if (!prefersReducedMotion && 'IntersectionObserver' in window && revealTargets.length > 0) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.06, rootMargin: '0px 0px -30px 0px' });

        revealTargets.forEach((el, idx) => {
            // Do not hide elements already visible above the fold
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight * 0.95) {
                el.classList.add('is-revealed');
            } else {
                el.classList.add('reveal-item');
                el.style.transitionDelay = ((idx % 4) * 55) + 'ms';
                revealObserver.observe(el);
            }
        });
    }

    /* ----------------------------------------------------------
       6. Animated Stat Counters (integers inside big stat cards)
       ---------------------------------------------------------- */
    if (!prefersReducedMotion && 'IntersectionObserver' in window) {
        const statNodes = document.querySelectorAll('.card-body div[style*="font-weight: 700"]');
        const counterObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                observer.unobserve(el);
                const raw = el.textContent.trim();
                // Match pure integers (excluding 4-digit years like 2008, 2024)
                if (!/^\d{1,3}$/.test(raw)) return;
                const target = parseInt(raw, 10);
                if (isNaN(target) || target <= 0) return;

                const duration = 650;
                const startTime = performance.now();
                function step(now) {
                    const progress = Math.min((now - startTime) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    el.textContent = Math.round(eased * target);
                    if (progress < 1) {
                        requestAnimationFrame(step);
                    } else {
                        el.textContent = raw;
                    }
                }
                requestAnimationFrame(step);
            });
        }, { threshold: 0.35 });

        statNodes.forEach((el) => {
            if (/^\d{1,3}$/.test(el.textContent.trim())) {
                counterObserver.observe(el);
            }
        });
    }

    /* ----------------------------------------------------------
       7. Animated Progress Bars (Legislasi & Anggaran)
       ---------------------------------------------------------- */
    const progressFills = document.querySelectorAll('.progress-fill');
    if (!prefersReducedMotion && 'IntersectionObserver' in window && progressFills.length > 0) {
        const barObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const targetWidth = el.dataset.targetWidth;
                if (targetWidth) {
                    el.style.width = targetWidth;
                }
                observer.unobserve(el);
            });
        }, { threshold: 0.25 });

        progressFills.forEach((el) => {
            const targetWidth = el.style.width;
            if (targetWidth) {
                el.dataset.targetWidth = targetWidth;
                el.style.width = '0%';
                barObserver.observe(el);
            }
        });
    }

    /* ----------------------------------------------------------
       8. Smart Filter Forms: Auto-submit selects + Clear Search
       ---------------------------------------------------------- */
    document.querySelectorAll('main form[method="GET"], main form[method="get"]').forEach((form) => {
        if (form.classList.contains('search-box')) return;

        // Auto-submit when a select dropdown changes
        form.querySelectorAll('select').forEach((select) => {
            select.addEventListener('change', () => {
                form.classList.add('is-loading');
                form.submit();
            });
        });

        // Add subtle clear (×) button for text inputs
        form.querySelectorAll('input[type="text"], input[type="search"]').forEach((input) => {
            const wrapper = document.createElement('div');
            wrapper.className = 'input-clear-wrap';
            input.parentNode.insertBefore(wrapper, input);
            wrapper.appendChild(input);

            const clearBtn = document.createElement('button');
            clearBtn.type = 'button';
            clearBtn.className = 'input-clear-btn';
            clearBtn.setAttribute('aria-label', 'Hapus pencarian');
            clearBtn.innerHTML = '<i class="fas fa-times" aria-hidden="true"></i>';
            clearBtn.style.display = input.value.trim() ? 'inline-flex' : 'none';
            wrapper.appendChild(clearBtn);

            input.addEventListener('input', () => {
                clearBtn.style.display = input.value.trim() ? 'inline-flex' : 'none';
            });

            clearBtn.addEventListener('click', () => {
                input.value = '';
                clearBtn.style.display = 'none';
                input.focus();
            });
        });
    });

    /* ----------------------------------------------------------
       9. Active Subnav Auto-Scroll on Mobile
       ---------------------------------------------------------- */
    document.querySelectorAll('.page-subnav-list, .tentang-subnav-list').forEach((list) => {
        const activeLink = list.querySelector('.active');
        if (activeLink && list.scrollWidth > list.clientWidth) {
            const offset = activeLink.offsetLeft - (list.clientWidth / 2) + (activeLink.clientWidth / 2);
            list.scrollLeft = Math.max(0, offset);
        }
    });

    /* ----------------------------------------------------------
       10. Table Horizontal Scroll Hint on Mobile
       ---------------------------------------------------------- */
    function updateTableHints() {
        document.querySelectorAll('.data-table-wrap').forEach((wrap) => {
            const isScrollable = wrap.scrollWidth > wrap.clientWidth + 4;
            let hint = wrap.previousElementSibling;
            const hasHint = hint && hint.classList.contains('table-scroll-hint');

            if (isScrollable && !hasHint) {
                hint = document.createElement('div');
                hint.className = 'table-scroll-hint';
                hint.innerHTML = '<i class="fas fa-arrows-alt-h" aria-hidden="true"></i> Geser tabel ke samping untuk melihat seluruh kolom';
                wrap.parentNode.insertBefore(hint, wrap);
            } else if (!isScrollable && hasHint) {
                hint.remove();
            }
        });
    }
    updateTableHints();
    window.addEventListener('resize', updateTableHints);

    /* ----------------------------------------------------------
       11. Auto Share / Copy Link Bar on Detail Pages
       ---------------------------------------------------------- */
    const path = window.location.pathname;
    const isDetailPage = /\/(berita|anggota|dokumen)\/[^/]+$/.test(path) &&
        !/\/(berita|anggota|dokumen)\/(kategori|partai|komisi|tipe|jdih)$/.test(path);

    if (isDetailPage) {
        const targetContainer = document.querySelector('main article .card-body, main .card > div[style*="padding: 2rem"]');
        if (targetContainer && !document.getElementById('portalShareBar')) {
            const shareBar = document.createElement('div');
            shareBar.id = 'portalShareBar';
            shareBar.className = 'portal-share-bar';

            const copyBtn = document.createElement('button');
            copyBtn.type = 'button';
            copyBtn.className = 'btn btn-sm btn-secondary';
            copyBtn.innerHTML = '<i class="fas fa-link" aria-hidden="true"></i> Salin Tautan';
            copyBtn.addEventListener('click', () => {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(window.location.href).then(() => {
                        window.portalToast('Tautan halaman berhasil disalin.');
                    }).catch(() => {
                        window.portalToast('Gagal menyalin tautan.', 'error');
                    });
                } else {
                    const tmp = document.createElement('input');
                    tmp.value = window.location.href;
                    document.body.appendChild(tmp);
                    tmp.select();
                    document.execCommand('copy');
                    tmp.remove();
                    window.portalToast('Tautan halaman berhasil disalin.');
                }
            });

            shareBar.innerHTML = '<span class="portal-share-label"><i class="fas fa-share-alt" aria-hidden="true"></i> Bagikan:</span>';
            shareBar.appendChild(copyBtn);

            if (navigator.share) {
                const nativeBtn = document.createElement('button');
                nativeBtn.type = 'button';
                nativeBtn.className = 'btn btn-sm btn-primary';
                nativeBtn.innerHTML = '<i class="fas fa-paper-plane" aria-hidden="true"></i> Kirim';
                nativeBtn.addEventListener('click', () => {
                    navigator.share({
                        title: document.title,
                        url: window.location.href
                    }).catch(() => {});
                });
                shareBar.appendChild(nativeBtn);
            }

            targetContainer.appendChild(shareBar);
        }
    }
})();
