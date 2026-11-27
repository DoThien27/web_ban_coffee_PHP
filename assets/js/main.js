/* ====================================================
   Coffee PHP - main.js
   Premium Animations & Effects
   ==================================================== */

document.addEventListener('DOMContentLoaded', function () {

    /* --------------------------------------------------
       1. NAVBAR SCROLL EFFECT
    -------------------------------------------------- */
    const nav = document.getElementById('mainNav');
    if (nav) {
        window.addEventListener('scroll', () => {
            nav.classList.toggle('scrolled', window.scrollY > 60);
        });
    }

    /* --------------------------------------------------
       3. SCROLL REVEAL
    -------------------------------------------------- */
    const reveals = document.querySelectorAll('.reveal');
    if (reveals.length) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    // Unobserve after first reveal for performance
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        reveals.forEach(el => observer.observe(el));
    }

    /* --------------------------------------------------
       4. COUNTER ANIMATION (hero stats)
    -------------------------------------------------- */
    document.querySelectorAll('.count-up').forEach(el => {
        const target = parseInt(el.dataset.target || el.textContent) || 0;
        const suffix = el.dataset.suffix || '';
        const duration = 1800;
        const start = performance.now();

        const counterObserver = new IntersectionObserver(([entry]) => {
            if (!entry.isIntersecting) return;
            counterObserver.disconnect();
            function step(now) {
                const elapsed = now - start;
                const progress = Math.min(elapsed / duration, 1);
                const ease = 1 - Math.pow(1 - progress, 4);
                el.textContent = Math.floor(ease * target) + suffix;
                if (progress < 1) requestAnimationFrame(step);
                else el.textContent = target + suffix;
            }
            requestAnimationFrame(step);
        }, { threshold: 0.5 });
        counterObserver.observe(el);
    });

    /* --------------------------------------------------
       5. RIPPLE EFFECT on buttons
    -------------------------------------------------- */
    document.querySelectorAll('.btn-coffee, .btn-add-cart, .btn-cart, .filter-btn').forEach(btn => {
        btn.classList.add('ripple-btn');
        btn.addEventListener('click', function (e) {
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height) * 2;
            const wave = document.createElement('span');
            wave.className = 'ripple-wave';
            wave.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX - rect.left - size / 2}px;top:${e.clientY - rect.top - size / 2}px`;
            this.appendChild(wave);
            wave.addEventListener('animationend', () => wave.remove());
        });
    });

    /* --------------------------------------------------
       6. FLOATING PARTICLES (hero section)
    -------------------------------------------------- */
    const particlesWrap = document.querySelector('.particles-wrap');
    if (particlesWrap) {
        const emojis = ['☕', '🫘', '✨', '🌿', '⭐', '🍃'];
        const count = 18;
        for (let i = 0; i < count; i++) {
            const p = document.createElement('div');
            p.className = 'particle';
            const size = Math.random() * 18 + 10;
            const left = Math.random() * 100;
            const delay = Math.random() * 10;
            const dur = Math.random() * 12 + 8;
            p.style.cssText = `
                left: ${left}%;
                font-size: ${size}px;
                animation-delay: ${delay}s;
                animation-duration: ${dur}s;
                filter: blur(${Math.random() > .7 ? 0 : 0.5}px);
            `;
            p.textContent = emojis[Math.floor(Math.random() * emojis.length)];
            particlesWrap.appendChild(p);
        }
    }

    /* --------------------------------------------------
       7. AJAX ADD TO CART (quick add buttons)
    -------------------------------------------------- */
    document.querySelectorAll('a.btn-add-cart[href*="cart-action.php?action=add"]').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const url = new URL(this.href, window.location.origin);
            const id   = url.searchParams.get('id');
            const size = url.searchParams.get('size') || 'M';
            const qty  = url.searchParams.get('qty') || '1';
            const origHtml = this.innerHTML;
            this.innerHTML = '<i class="bi bi-check2"></i> Đã thêm';
            fetch(BASE_URL + '/cart-action.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `action=add&id=${encodeURIComponent(id)}&size=${encodeURIComponent(size)}&qty=${encodeURIComponent(qty)}`
            })
            .then(r => r.json())
            .then(d => {
                if (d.success) {
                    updateCartUI(d);
                    showToast(d.message || 'Đã thêm vào giỏ hàng', 'success');
                } else {
                    showToast(d.message || 'Không thể thêm sản phẩm', 'danger');
                }
            })
            .catch(() => { window.location.href = this.href; })
            .finally(() => {
                setTimeout(() => { this.innerHTML = origHtml; }, 900);
            });
        });
    });

    /* --------------------------------------------------
       8. TYPING EFFECT (hero title)
    -------------------------------------------------- */
    const typingEl = document.getElementById('heroTyping');
    if (typingEl) {
        const words = ['Đích Thực', 'Tuyệt Vời', 'Khó Quên', 'Đặc Biệt'];
        let wIdx = 0, cIdx = 0, deleting = false;

        function typeLoop() {
            const word = words[wIdx];
            if (!deleting) {
                typingEl.textContent = word.slice(0, ++cIdx);
                if (cIdx === word.length) {
                    deleting = true;
                    setTimeout(typeLoop, 2000);
                    return;
                }
            } else {
                typingEl.textContent = word.slice(0, --cIdx);
                if (cIdx === 0) {
                    deleting = false;
                    wIdx = (wIdx + 1) % words.length;
                }
            }
            setTimeout(typeLoop, deleting ? 60 : 110);
        }
        typeLoop();
    }

    /* --------------------------------------------------
       9. SCROLL TO TOP BUTTON
    -------------------------------------------------- */
    const scrollBtn = document.getElementById('scrollTopBtn');
    if (scrollBtn) {
        window.addEventListener('scroll', () => {
            scrollBtn.classList.toggle('visible', window.scrollY > 400);
        });
        scrollBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* --------------------------------------------------
       10. ACTIVE NAV LINK highlight
    -------------------------------------------------- */
    const currentPage = location.pathname.split('/').pop() || 'index.php';
    document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
        if (link.getAttribute('href') && link.getAttribute('href').includes(currentPage)) {
            link.classList.add('active');
        }
    });

    /* --------------------------------------------------
       11. CART: AJAX quantity update
    -------------------------------------------------- */
    document.querySelectorAll('.cart-qty-input').forEach(input => {
        let timeout;
        input.addEventListener('change', function () {
            clearTimeout(timeout);
            const key = this.dataset.key;
            const qty = Math.max(1, parseInt(this.value) || 1);
            this.value = qty;
            timeout = setTimeout(() => {
                fetch(BASE_URL + '/cart-action.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=update&key=${encodeURIComponent(key)}&qty=${qty}`
                }).then(r => r.json()).then(d => {
                    if (d.success) { updateCartUI(d); showToast('Đã cập nhật giỏ hàng', 'success'); }
                });
            }, 500);
        });
    });

    /* --------------------------------------------------
       12. CART: Remove item
    -------------------------------------------------- */
    document.querySelectorAll('.btn-remove-item').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!confirm('Bạn có chắc muốn xóa sản phẩm này?')) return;
            const key = this.dataset.key;
            fetch(BASE_URL + '/cart-action.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=remove&key=${encodeURIComponent(key)}`
            }).then(r => r.json()).then(d => {
                if (d.success) {
                    const row = document.querySelector(`[data-row="${key}"]`);
                    if (row) {
                        row.style.transition = 'all .4s ease';
                        row.style.opacity = '0';
                        row.style.transform = 'translateX(30px)';
                        setTimeout(() => row.remove(), 400);
                    }
                    updateCartUI(d);
                    showToast('Đã xóa sản phẩm', 'info');
                    if (d.count === 0) setTimeout(() => location.reload(), 500);
                }
            });
        });
    });

    /* --------------------------------------------------
       13. UPDATE CART UI
    -------------------------------------------------- */
    function updateCartUI(data) {
        const badgeEl = document.querySelector('.badge-cart');
        if (badgeEl) {
            if (data.count > 0) {
                badgeEl.textContent = data.count;
                badgeEl.style.display = 'flex';
            } else {
                badgeEl.style.display = 'none';
            }
        }
        const totalEl = document.getElementById('cartTotal');
        if (totalEl && data.total_formatted) {
            totalEl.textContent = data.total_formatted;
            totalEl.style.animation = 'none';
            requestAnimationFrame(() => { totalEl.style.animation = 'counterPop .3s ease'; });
        }
        if (data.items) {
            Object.entries(data.items).forEach(([key, item]) => {
                const subEl = document.querySelector(`[data-subtotal="${key}"]`);
                if (subEl) subEl.textContent = item.subtotal_formatted;
            });
        }
    }

    /* --------------------------------------------------
       14. MENU: Filter by category (client-side)
    -------------------------------------------------- */
    document.querySelectorAll('.filter-btn[data-cat]').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.filter-btn[data-cat]').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const cat = this.dataset.cat;
            let count = 0;
            document.querySelectorAll('.product-item').forEach(card => {
                const match = cat === 'all' || card.dataset.cat === cat;
                if (match) {
                    card.style.display = '';
                    card.style.animation = 'none';
                    requestAnimationFrame(() => {
                        card.style.animation = 'slideUpFade .4s ease';
                    });
                    count++;
                } else {
                    card.style.display = 'none';
                }
            });
            const noResult = document.getElementById('noResults');
            if (noResult) noResult.style.display = count === 0 ? '' : 'none';
        });
    });

    /* --------------------------------------------------
       15. MENU: Search
    -------------------------------------------------- */
    const searchInput = document.getElementById('productSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            let count = 0;
            document.querySelectorAll('.product-item').forEach(card => {
                const name = (card.dataset.name || '').toLowerCase();
                const show = name.includes(q);
                card.style.display = show ? '' : 'none';
                if (show) count++;
            });
            const countEl = document.getElementById('productCount');
            if (countEl) countEl.textContent = count;
            const noResult = document.getElementById('noResults');
            if (noResult) noResult.style.display = count === 0 ? '' : 'none';
        });
    }

    /* --------------------------------------------------
       16. SIZE SELECTOR
    -------------------------------------------------- */
    document.querySelectorAll('.size-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            this.closest('.size-group').querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const hiddenInput = document.getElementById('selectedSize');
            if (hiddenInput) hiddenInput.value = this.dataset.size;
        });
    });

    /* --------------------------------------------------
       17. QTY CONTROLS
    -------------------------------------------------- */
    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const wrap = this.closest('.qty-control');
            const input = wrap.querySelector('.qty-input');
            let val = parseInt(input.value) || 1;
            if (this.dataset.action === 'increase') val = Math.min(val + 1, 99);
            if (this.dataset.action === 'decrease') val = Math.max(val - 1, 1);
            input.value = val;
        });
    });

    /* --------------------------------------------------
       18. TOAST NOTIFICATION
    -------------------------------------------------- */
    window.showToast = function (message, type = 'success') {
        const icons = { success: 'check-circle-fill', info: 'info-circle-fill', warning: 'exclamation-triangle-fill', danger: 'x-circle-fill' };
        const colors = { success: '#27ae60', info: '#3498db', warning: '#f39c12', danger: '#e74c3c' };
        const toast = document.createElement('div');
        toast.style.cssText = `position:fixed;bottom:24px;right:24px;z-index:9999;background:#fff;border-left:4px solid ${colors[type] || colors.success};padding:14px 20px;border-radius:12px;max-width:320px;display:flex;align-items:center;gap:10px;font-size:.87rem;font-weight:500;color:#1e1008;box-shadow:0 8px 30px rgba(0,0,0,.12);animation:slideInRight .35s cubic-bezier(.25,.46,.45,.94);`;
        toast.innerHTML = `<i class="bi bi-${icons[type] || icons.success}" style="color:${colors[type]};font-size:1.1rem;flex-shrink:0;"></i><span>${message}</span>`;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.style.animation = 'slideOutRight .35s ease forwards';
            setTimeout(() => toast.remove(), 350);
        }, 3200);
    };

    /* --------------------------------------------------
       Inject animation keyframes dynamically
    -------------------------------------------------- */
    const extra = document.createElement('style');
    extra.textContent = `
        @keyframes slideInRight  { from { transform: translateX(120px); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes slideOutRight { to   { transform: translateX(120px); opacity: 0; } }
        @keyframes slideUpFade   { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes counterPop    { 0% { transform: scale(.9); } 70% { transform: scale(1.07); } 100% { transform: scale(1); } }
    `;
    document.head.appendChild(extra);

}); // end DOMContentLoaded
