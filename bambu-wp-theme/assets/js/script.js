document.addEventListener('DOMContentLoaded', () => {
    // --- Typewriter Effect ---
    const typewriterEl = document.getElementById('typewriter-heading');
    if (typewriterEl) {
        const lines = [
            'Rooted in tradition',
            'Refined with elegance.',
            'Served with warmth'
        ];
        let lineIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        
        function type() {
            const currentLine = lines[lineIndex];
            
            if (isDeleting) {
                typewriterEl.innerHTML = currentLine.substring(0, charIndex - 1);
                charIndex--;
            } else {
                typewriterEl.innerHTML = currentLine.substring(0, charIndex + 1);
                charIndex++;
            }
            
            let speed = isDeleting ? 40 : 80;
            
            if (!isDeleting && charIndex === currentLine.length) {
                speed = 2000; // Wait 2s before erasing
                isDeleting = true;
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                lineIndex = (lineIndex + 1) % lines.length;
                speed = 500; // Wait 0.5s before typing next line
            }
            
            setTimeout(type, speed);
        }
        setTimeout(type, 800);
    }
    // --- Navbar Scroll Effect ---
    const navbar = document.querySelector('.navbar');
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.style.background = 'rgba(10, 8, 7, 0.95)';
        } else {
            navbar.style.background = 'linear-gradient(to bottom, rgba(10, 8, 7, 0.8) 0%, rgba(10, 8, 7, 0) 100%)';
        }
    });

    // --- Date input: set min to today + populate time slots dynamically ---
    const dateInput = document.getElementById('booking-date');
    const timeSelect = document.getElementById('booking-time');

    if (dateInput && timeSelect) {
        // Prevent past dates
        const today = new Intl.DateTimeFormat('en-CA', {timeZone:'Europe/Dublin',year:'numeric',month:'2-digit',day:'2-digit'}).format(new Date());
        dateInput.min = today;

        dateInput.addEventListener('change', function() {
            if (!this.value) return;

            // Use UTC to avoid timezone day-shift bug
            const parts = this.value.split('-');
            const selectedDate = new Date(Date.UTC(parts[0], parts[1]-1, parts[2]));
            const day = selectedDate.getUTCDay(); // 0=Sun, 1=Mon ... 6=Sat

            timeSelect.innerHTML = '<option value="" disabled selected>Select Time</option>';
            let times = [];

            if (day === 0) {
                // Sunday: 14:00 – 22:00
                for (let h = 14; h <= 21; h++) {
                    times.push(`${String(h).padStart(2,'0')}:00`);
                    times.push(`${String(h).padStart(2,'0')}:30`);
                }
                times.push('22:00');
            } else if (day === 6) {
                // Saturday: 17:00 – 22:45
                for (let h = 17; h <= 22; h++) {
                    times.push(`${String(h).padStart(2,'0')}:00`);
                    if (h < 22) times.push(`${String(h).padStart(2,'0')}:30`);
                }
                times.push('22:45');
            } else {
                // Mon–Fri: 17:00 – 22:45
                for (let h = 17; h <= 22; h++) {
                    times.push(`${String(h).padStart(2,'0')}:00`);
                    if (h < 22) times.push(`${String(h).padStart(2,'0')}:30`);
                }
                times.push('22:45');
            }

            times.forEach(t => {
                const opt = document.createElement('option');
                opt.value = t;
                opt.textContent = t;
                timeSelect.appendChild(opt);
            });
        });
    }

    // Modal Logic — declared FIRST so form handler can reference it
    const modal = document.getElementById('booking-modal');
    const bookBtns = document.querySelectorAll('.btn-book');
    const closeBtn = document.querySelector('.close-modal');
    const modalOverlay = document.querySelector('.modal-overlay');

    if(modal && closeBtn) {
        bookBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                modal.classList.add('show');
            });
        });

        closeBtn.addEventListener('click', () => {
            modal.classList.remove('show');
        });

        window.addEventListener('click', (e) => {
            if (e.target === modal || e.target === modalOverlay) {
                modal.classList.remove('show');
            }
        });
    }

    const form = document.getElementById('premium-booking-form');
    if (form) {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (!form.reportValidity()) return;
            const button = form.querySelector('[type="submit"]');
            const status = document.getElementById('booking-status');
            button.disabled = true;
            button.textContent = 'Sending request…';
            status.textContent = '';
            const controller = new AbortController();
            const timeout = setTimeout(() => controller.abort(), 45000);
            try {
                const endpoint = window.bambuBooking?.ajaxUrl;
                if (!endpoint) throw new Error('Booking is unavailable. Please call +353 61 217 661.');
                const tokenResponse = await fetch(endpoint + '?action=bambu_booking_token', {credentials:'same-origin',cache:'no-store',signal:controller.signal});
                const token = await tokenResponse.json();
                if (!token.success) throw new Error('Could not start booking. Please retry.');
                const data = new FormData(form);
                data.set('action','bambu_booking');
                data.set('nonce',token.data.nonce);
                const response = await fetch(endpoint, {method:'POST',credentials:'same-origin',body:data,signal:controller.signal});
                const result = await response.json();
                if (!result.success) throw new Error(result.data?.message || 'Could not send your request. Please retry or call us.');
                status.textContent = result.data.message;
                form.reset();
                document.getElementById('booking-time').innerHTML = '<option value="" disabled selected>Select a Date First</option>';
            } catch(error) {
                status.textContent = error.name === 'AbortError'
                    ? 'We could not verify delivery. Please call +353 61 217 661 before submitting again.'
                    : (error.message || 'Connection problem. Please call +353 61 217 661.');
            } finally {
                clearTimeout(timeout);
                button.disabled = false;
                button.textContent = 'Request a Table';
            }
        });
    }

    // Mobile Menu Toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const mobileMenu = document.querySelector('.mobile-nav-menu');
    if(menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('open');
        });

        // Close menu on link click
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.remove('open');
            });
        });
    }

    // ===== MENU VIEWER MODAL =====
    // Pages sit side by side in a scroll-snap strip, so a finger swipe moves
    // between them natively. Double-tap or pinch zooms a page; while zoomed,
    // one finger pans around the page instead of turning it.
    const menuModal = document.getElementById('menu-modal');
    const menuStrip = document.getElementById('menu-pages-wrapper');
    if (menuModal && menuStrip) {
        const pages = Array.from(menuStrip.querySelectorAll('.menu-page'));
        const total = pages.length;
        const closeBtn = document.getElementById('menu-close-btn');
        const prevBtn = document.getElementById('menu-prev');
        const nextBtn = document.getElementById('menu-next');
        const counter = document.getElementById('menu-current-page');
        const hint = document.getElementById('menu-hint');
        const sectionBar = menuModal.querySelector('.menu-sections');
        const sectionBtns = Array.from(menuModal.querySelectorAll('.menu-section-btn'));
        const MAX_ZOOM = 4;
        let current = 1;
        let opener = null;
        let isOpen = false;
        let zoomed = null; // { page, img, scale }

        const loadImage = (n) => {
            const img = pages[n - 1] && pages[n - 1].querySelector('img[data-src]');
            if (img) { img.src = img.dataset.src; img.removeAttribute('data-src'); }
        };
        const loadAround = (n) => { loadImage(n); loadImage(n + 1); loadImage(n - 1); };

        const updateUi = () => {
            if (counter) counter.textContent = current;
            if (prevBtn) prevBtn.disabled = current === 1;
            if (nextBtn) nextBtn.disabled = current === total;
            pages.forEach((p, i) => p.setAttribute('aria-hidden', String(i + 1 !== current)));
            let active = null;
            sectionBtns.forEach(btn => { if (+btn.dataset.page <= current) active = btn; });
            sectionBtns.forEach(btn => {
                const on = btn === active;
                btn.classList.toggle('active', on);
                if (on) btn.setAttribute('aria-current', 'true'); else btn.removeAttribute('aria-current');
            });
            if (active && sectionBar) {
                const left = active.offsetLeft - (sectionBar.clientWidth - active.offsetWidth) / 2;
                sectionBar.scrollTo({ left: Math.max(0, left), behavior: 'smooth' });
            }
            loadAround(current);
        };

        const hideHint = () => { if (hint) hint.classList.add('is-hidden'); };

        // ── Zoom ────────────────────────────────────────────────────────────
        const fitWidth = (page, img) => {
            const ratio = (img.naturalWidth || 1065) / (img.naturalHeight || 1477);
            const w = page.clientWidth, h = page.clientHeight;
            return Math.min(w, h * ratio);
        };
        // Zoom `page` to `scale`, keeping the point (fx, fy) inside the page still.
        const setZoom = (page, scale, fx, fy) => {
            const img = page.querySelector('img');
            // Only the page on screen can zoom (not one still sliding past).
            if (!img || +page.dataset.page !== current) return;
            scale = Math.min(MAX_ZOOM, Math.max(1, scale));
            const before = zoomed && zoomed.page === page ? zoomed.scale : 1;
            if (scale <= 1.02) { resetZoom(); return; }
            const base = fitWidth(page, img);
            const contentX = page.scrollLeft + fx;
            const contentY = page.scrollTop + fy;
            if (!zoomed || zoomed.page !== page) {
                resetZoom();
                page.classList.add('is-zoomed');
                menuStrip.classList.add('is-zoomed');
            }
            img.style.width = Math.round(base * scale) + 'px';
            const r = scale / before;
            // Before zooming in, the image is centred, so measure from its own edges.
            const offX = before === 1 ? Math.max(0, (page.clientWidth - base) / 2) : 0;
            const offY = before === 1 ? Math.max(0, (page.clientHeight - base / ((img.naturalWidth || 1065) / (img.naturalHeight || 1477))) / 2) : 0;
            page.scrollTo({ left: (contentX - offX) * r - fx, top: (contentY - offY) * r - fy, behavior: 'instant' });
            zoomed = { page, img, scale };
            hideHint();
        };
        function resetZoom() {
            if (!zoomed) return;
            zoomed.img.style.width = '';
            zoomed.page.classList.remove('is-zoomed');
            zoomed.page.scrollTo({ left: 0, top: 0, behavior: 'instant' });
            menuStrip.classList.remove('is-zoomed');
            zoomed = null;
        }

        // ── Turning pages ───────────────────────────────────────────────────
        // While a button-started slide is running, ignore the in-between
        // scroll positions so the page number doesn't flicker back.
        let sliding = 0, slideTimer;
        const goTo = (n, smooth = true) => {
            n = Math.min(total, Math.max(1, n));
            resetZoom();
            sliding = n;
            clearTimeout(slideTimer);
            slideTimer = setTimeout(() => { sliding = 0; }, 1200);
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            menuStrip.scrollTo({ left: (n - 1) * menuStrip.clientWidth, behavior: smooth && !reduce ? 'smooth' : 'instant' });
            if (n !== current) { current = n; updateUi(); }
        };
        let scrollTimer;
        menuStrip.addEventListener('scroll', () => {
            if (zoomed) return;
            if (sliding) {
                if (Math.abs(menuStrip.scrollLeft - (sliding - 1) * menuStrip.clientWidth) < 2) sliding = 0;
                return;
            }
            const n = Math.round(menuStrip.scrollLeft / Math.max(1, menuStrip.clientWidth)) + 1;
            if (n !== current) { current = Math.min(total, Math.max(1, n)); updateUi(); }
            clearTimeout(scrollTimer);
            scrollTimer = setTimeout(hideHint, 150);
        }, { passive: true });
        window.addEventListener('resize', () => { if (isOpen) { resetZoom(); goTo(current, false); } });
        // A finger on the strip always takes over from a button-started slide.
        menuStrip.addEventListener('touchstart', () => { sliding = 0; }, { passive: true });

        // ── Gestures ────────────────────────────────────────────────────────
        let lastTap = { time: 0, x: 0, y: 0 };
        let pinch = null;
        const pointIn = (page, clientX, clientY) => {
            const r = page.getBoundingClientRect();
            return { x: clientX - r.left, y: clientY - r.top };
        };
        pages.forEach(page => {
            page.addEventListener('touchstart', (e) => {
                if (e.touches.length === 2) {
                    const [a, b] = e.touches;
                    const mid = pointIn(page, (a.clientX + b.clientX) / 2, (a.clientY + b.clientY) / 2);
                    pinch = { dist: Math.hypot(a.clientX - b.clientX, a.clientY - b.clientY), scale: zoomed && zoomed.page === page ? zoomed.scale : 1, mid };
                    e.preventDefault();
                }
            }, { passive: false });
            page.addEventListener('touchmove', (e) => {
                if (!pinch || e.touches.length !== 2) return;
                e.preventDefault();
                const [a, b] = e.touches;
                const dist = Math.hypot(a.clientX - b.clientX, a.clientY - b.clientY);
                const target = pinch.scale * dist / pinch.dist;
                if (target > 1.02 || zoomed) setZoom(page, target, pinch.mid.x, pinch.mid.y);
            }, { passive: false });
            page.addEventListener('touchend', (e) => {
                if (pinch) {
                    if (e.touches.length < 2) pinch = null;
                    lastTap.time = 0;
                    return;
                }
                if (e.changedTouches.length !== 1 || e.touches.length) return;
                const t = e.changedTouches[0];
                const now = Date.now();
                if (now - lastTap.time < 320 && Math.hypot(t.clientX - lastTap.x, t.clientY - lastTap.y) < 30) {
                    e.preventDefault();
                    const pt = pointIn(page, t.clientX, t.clientY);
                    if (zoomed) resetZoom(); else setZoom(page, 2.5, pt.x, pt.y);
                    lastTap.time = 0;
                } else {
                    lastTap = { time: now, x: t.clientX, y: t.clientY };
                }
            });
            // Mouse: double-click to zoom, drag to pan while zoomed.
            page.addEventListener('dblclick', (e) => {
                const pt = pointIn(page, e.clientX, e.clientY);
                if (zoomed) resetZoom(); else setZoom(page, 2.5, pt.x, pt.y);
            });
            let drag = null;
            page.addEventListener('mousedown', (e) => {
                if (!zoomed || zoomed.page !== page) return;
                drag = { x: e.clientX, y: e.clientY, left: page.scrollLeft, top: page.scrollTop };
                page.classList.add('is-dragging');
                e.preventDefault();
            });
            window.addEventListener('mousemove', (e) => {
                if (!drag) return;
                page.scrollTo({ left: drag.left - (e.clientX - drag.x), top: drag.top - (e.clientY - drag.y), behavior: 'instant' });
            });
            window.addEventListener('mouseup', () => { drag = null; page.classList.remove('is-dragging'); });
        });

        // ── Open / close ────────────────────────────────────────────────────
        const showMenu = (page = 1) => {
            opener = document.activeElement;
            isOpen = true;
            menuModal.classList.add('show');
            document.documentElement.classList.add('menu-viewer-open');
            document.body.style.overflow = 'hidden';
            loadAround(page);
            current = 0;
            // Wait one frame so the strip has its size before scrolling to the page.
            requestAnimationFrame(() => {
                goTo(page, false);
                if (current !== page) { current = page; updateUi(); }
                setTimeout(() => pages.forEach((_, i) => loadImage(i + 1)), 800);
            });
            let seen = false;
            try { seen = sessionStorage.getItem('bambu-menu-hint') === '1'; sessionStorage.setItem('bambu-menu-hint', '1'); } catch (_) {}
            if (hint) {
                hint.classList.toggle('is-hidden', seen);
                if (!seen) setTimeout(hideHint, 5000);
            }
            // The phone's back button should close the menu, not leave the page.
            try { history.pushState({ bambuMenu: true }, ''); } catch (_) {}
            if (closeBtn) closeBtn.focus({ preventScroll: true });
        };
        const hideMenu = () => {
            if (!isOpen) return;
            isOpen = false;
            resetZoom();
            menuModal.classList.remove('show');
            document.documentElement.classList.remove('menu-viewer-open');
            document.body.style.overflow = '';
            if (opener && opener.focus) opener.focus({ preventScroll: true });
        };
        const requestClose = () => {
            if (history.state && history.state.bambuMenu) history.back(); // popstate closes it
            else hideMenu();
        };
        window.addEventListener('popstate', () => { if (isOpen) hideMenu(); });

        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('#open-menu-btn, #open-menu-mobile, [data-open-menu], [data-menu-page]');
            if (!trigger) return;
            e.preventDefault();
            showMenu(parseInt(trigger.dataset.menuPage, 10) || 1);
        });
        if (closeBtn) closeBtn.addEventListener('click', requestClose);
        menuModal.querySelector('.menu-modal-overlay')?.addEventListener('click', requestClose);
        if (prevBtn) prevBtn.addEventListener('click', () => goTo(current - 1));
        if (nextBtn) nextBtn.addEventListener('click', () => goTo(current + 1));
        sectionBtns.forEach(btn => btn.addEventListener('click', () => goTo(+btn.dataset.page)));

        document.addEventListener('keydown', (e) => {
            if (!isOpen) return;
            if (e.key === 'ArrowRight') goTo(current + 1);
            else if (e.key === 'ArrowLeft') goTo(current - 1);
            else if (e.key === 'Escape') requestClose();
            else if (e.key === 'Tab') {
                // Keep keyboard focus inside the viewer.
                const items = Array.from(menuModal.querySelectorAll('button:not([disabled])'));
                const first = items[0], last = items[items.length - 1];
                if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
                else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
            }
        });
    }

    // --- Lazy Load Slideshow Images after window load event ---
    window.addEventListener('load', () => {
        const lazySlides = document.querySelectorAll('.hero-slide[data-bg]');
        lazySlides.forEach(slide => {
            const bgUrl = slide.getAttribute('data-bg');
            if (bgUrl) {
                slide.style.backgroundImage = `url('${bgUrl}')`;
            }
        });
    });
});

// Open booking popup when URL ends with #book (used by Google Ads sitelink)
document.addEventListener('DOMContentLoaded', () => {
    if (window.location.hash === '#book') {
        const bookingModal = document.getElementById('booking-modal');
        if (bookingModal) bookingModal.classList.add('show');
    }
});

// The Book a Table page (bambu.ie/book-a-table/) opens the booking form straight away.
document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('[data-auto-book]')) {
        const bookingModal = document.getElementById('booking-modal');
        if (bookingModal) bookingModal.classList.add('show');
    }
});
