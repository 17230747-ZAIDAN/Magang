/* ==========================================================
   Admin Panel DPRD Tangerang Selatan - Interactive Helpers
   ========================================================== */
(function () {
    'use strict';

    /* 1. Mobile Sidebar Drawer + Backdrop + Escape */
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('adminSidebar');
    const backdrop = document.getElementById('adminSidebarBackdrop');

    function setSidebarOpen(open) {
        if (!sidebar) return;
        sidebar.classList.toggle('show', open);
        if (backdrop) {
            backdrop.classList.toggle('show', open);
        }
        document.body.classList.toggle('adm-sidebar-open', open);
    }

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            setSidebarOpen(!sidebar.classList.contains('show'));
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', () => setSidebarOpen(false));
    }

    if (sidebar) {
        sidebar.querySelectorAll('a.menu-link').forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 992) {
                    setSidebarOpen(false);
                }
            });
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            setSidebarOpen(false);
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 992) {
            setSidebarOpen(false);
        }
    });

    /* 2. Dismissible & Auto-hiding Alerts */
    document.querySelectorAll('.admin-content .alert').forEach((alert) => {
        if (alert.querySelector('.alert-close')) return;
        alert.style.position = 'relative';
        alert.style.paddingRight = '2.5rem';

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'alert-close';
        closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
        closeBtn.innerHTML = '&times;';
        closeBtn.addEventListener('click', () => alert.remove());
        alert.appendChild(closeBtn);

        if (alert.classList.contains('alert-success')) {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-6px)';
                setTimeout(() => alert.remove(), 360);
            }, 4500);
        }
    });

    /* 3. Password Show / Hide Toggle */
    document.querySelectorAll('input[type="password"]').forEach((input) => {
        const parent = input.parentNode;
        if (!parent || parent.dataset.pwToggleReady) return;
        parent.dataset.pwToggleReady = '1';

        if (getComputedStyle(parent).position === 'static') {
            parent.style.position = 'relative';
        }
        input.style.paddingRight = '2.6rem';

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'pw-toggle-btn';
        btn.setAttribute('aria-label', 'Tampilkan password');
        btn.innerHTML = '<i class="far fa-eye" aria-hidden="true"></i>';
        btn.addEventListener('click', () => {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.innerHTML = '<i class="far ' + (isHidden ? 'fa-eye-slash' : 'fa-eye') + '" aria-hidden="true"></i>';
            btn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
        });
        parent.appendChild(btn);
    });

    /* 4. Live Image Upload Preview */
    document.querySelectorAll('input[type="file"][accept*="image"]').forEach((input) => {
        input.addEventListener('change', () => {
            const file = input.files && input.files[0];
            const existing = input.parentNode.querySelector('.live-img-preview');
            if (existing) existing.remove();
            if (!file || !file.type.startsWith('image/')) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                const wrap = document.createElement('div');
                wrap.className = 'live-img-preview';
                const img = document.createElement('img');
                img.src = e.target.result;
                img.alt = 'Pratinjau gambar';
                const label = document.createElement('span');
                label.textContent = file.name + ' (' + Math.round(file.size / 1024) + ' KB)';
                wrap.appendChild(img);
                wrap.appendChild(label);
                input.insertAdjacentElement('afterend', wrap);
            };
            reader.readAsDataURL(file);
        });
    });

    /* 5. Double-submit Guard on POST/PUT Forms */
    document.querySelectorAll('form').forEach((form) => {
        const method = (form.getAttribute('method') || 'GET').toUpperCase();
        if (method === 'GET') return;
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (btn && !btn.dataset.submitted) {
                btn.dataset.submitted = '1';
                setTimeout(() => {
                    btn.disabled = true;
                    btn.style.opacity = '0.75';
                }, 0);
            }
        });
    });
})();
