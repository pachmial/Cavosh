// Cavosh Coffee - Menu & Cart JS
(function () {
    'use strict';

    let cart = [];
    let currentCategory = 'food';

    // ── Fetch & Render Menu ─────────────────────────────────────
    async function loadMenu(category) {
        const grid = document.getElementById('menuGrid');
        grid.innerHTML = '<div class="loading-state"><i class="fa-solid fa-spinner fa-spin"></i> Memuat menu...</div>';

        try {
            const res = await fetch(`/menu/data?category=${category}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const menus = await res.json();
            renderMenu(menus);
        } catch (e) {
            grid.innerHTML = '<div class="loading-state">Gagal memuat menu.</div>';
        }
    }

    function renderMenu(menus) {
        const grid = document.getElementById('menuGrid');
        if (!menus.length) {
            grid.innerHTML = '<div class="loading-state">Tidak ada menu tersedia.</div>';
            return;
        }

        grid.innerHTML = menus.map(menu => `
            <div class="menu-card"
                data-id="${menu.id}"
                data-name="${escHtml(menu.name)}"
                data-price="${menu.price}"
                data-category="${menu.category}">
                <div class="menu-card-img">
                    ${menu.image
                        ? `<img src="/storage/${menu.image}" alt="${escHtml(menu.name)}">`
                        : `<i class="fa-solid fa-${menu.category === 'drink' ? 'mug-hot' : 'utensils'}"></i>`}
                </div>
                <div class="menu-card-name">${escHtml(menu.name)}</div>
                <div class="menu-card-price">Rp. ${fmtPrice(menu.price)}</div>
                <button class="menu-card-add">
                    <i class="fa-solid fa-plus"></i>
                </button>
            </div>
        `).join('');

        grid.querySelectorAll('.menu-card').forEach(card => {
            card.addEventListener('click', () => {
                addToCart(
                    Number(card.dataset.id),
                    card.dataset.name,
                    Number(card.dataset.price),
                    card.dataset.category
                );
            });
            card.querySelector('.menu-card-add').addEventListener('click', e => {
                e.stopPropagation();
                addToCart(
                    Number(card.dataset.id),
                    card.dataset.name,
                    Number(card.dataset.price),
                    card.dataset.category
                );
            });
        });
    }

    // ── Cart Functions ──────────────────────────────────────────
    window.addToCart = function (id, name, price, category) {
        const existing = cart.find(i => i.id === id);
        if (existing) {
            existing.qty++;
        } else {
            cart.push({ id, name, price, category, qty: 1 });
        }
        renderCart();
        animateBump();
    };

    window.changeQty = function (id, delta) {
        const idx = cart.findIndex(i => i.id === id);
        if (idx === -1) return;
        cart[idx].qty += delta;
        if (cart[idx].qty <= 0) cart.splice(idx, 1);
        renderCart();
    };

    function renderCart() {
        const container = document.getElementById('cartItems');
        const countEl   = document.getElementById('cartCount');
        const totalEl   = document.getElementById('cartTotal');
        const btnEl     = document.getElementById('btnCheckout');

        const total = cart.reduce((s, i) => s + i.price * i.qty, 0);
        const count = cart.reduce((s, i) => s + i.qty, 0);

        countEl.textContent = `${count} item`;
        totalEl.textContent = `Rp. ${fmtPrice(total)}`;
        btnEl.disabled = cart.length === 0;

        if (!cart.length) {
            container.innerHTML = `
                <div class="cart-empty">
                    <i class="fa-solid fa-mug-hot"></i>
                    <p>Belum ada pesanan</p>
                </div>`;
            return;
        }

        container.innerHTML = cart.map(item => `
            <div class="cart-item">
                <div class="cart-item-info" style="flex:1">
                    <div class="cart-item-name">${escHtml(item.name)}</div>
                    <div class="cart-item-price">Rp. ${fmtPrice(item.price)}</div>
                </div>
                <div class="qty-controls">
                    <button class="qty-btn" onclick="changeQty(${item.id}, -1)">
                        <i class="fa-solid fa-minus"></i>
                    </button>
                    <span class="qty-num">${item.qty}</span>
                    <button class="qty-btn" onclick="changeQty(${item.id}, 1)">
                        <i class="fa-solid fa-plus"></i>
                    </button>
                </div>
            </div>
        `).join('');
    }

    function animateBump() {
        const count = document.getElementById('cartCount');
        count.style.transform = 'scale(1.3)';
        setTimeout(() => { count.style.transform = 'scale(1)'; }, 200);
    }

    // ── Checkout ────────────────────────────────────────────────
    document.getElementById('btnCheckout').addEventListener('click', () => {
        if (!cart.length) return;
        document.getElementById('checkoutItems').value = JSON.stringify(cart);
        document.getElementById('checkoutForm').submit();
    });

    // ── Category Tabs ───────────────────────────────────────────
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentCategory = this.dataset.category;
            loadMenu(currentCategory);
        });
    });

    // ── Helpers ─────────────────────────────────────────────────
    function fmtPrice(n) {
        return Number(n).toLocaleString('id-ID');
    }

    function escHtml(s) {
        return String(s).replace(/[&<>"']/g, c =>
            ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    }

    // ── Init ─────────────────────────────────────────────────────
    loadMenu('food');
})();

// ── Logout Dropdown ───────────────────────────────────────────
function toggleDropdown() {
    const dd = document.getElementById('logoutDropdown');
    dd.style.display = dd.style.display === 'block' ? 'none' : 'block';
}
document.addEventListener('click', function(e) {
    if (!e.target.closest('.customer-info')) {
        const dd = document.getElementById('logoutDropdown');
        if (dd) dd.style.display = 'none';
    }
});