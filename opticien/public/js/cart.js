// public/js/cart.js
// Script de gestion dynamique du panier via AJAX (Fetch API)

document.addEventListener('DOMContentLoaded', function() {
    updateCartBadge();

    document.querySelectorAll('.add-to-cart-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast('Succès', data.message, 'success');
                    updateCartBadge(data.count);
                } else {
                    showToast('Erreur', data.message, 'danger');
                }
            })
            .catch(() => showToast('Erreur', 'Impossible d\'ajouter l\'article.', 'danger'));
        });
    });

    document.querySelectorAll('.update-qty').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const action = this.getAttribute('data-action');
            const input = document.querySelector(`.qty-input[data-id="${id}"]`);
            let currentQty = parseInt(input.value);
            const maxVal = parseInt(input.getAttribute('max')) || 100;
            
            if (action === 'plus' && currentQty < maxVal) {
                currentQty++;
            } else if (action === 'minus' && currentQty > 1) {
                currentQty--;
            } else {
                return;
            }
            
            input.value = currentQty;
            updateCartQuantity(id, currentQty);
        });
    });

    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            if (confirm('Voulez-vous vraiment retirer ce produit de votre panier ?')) {
                removeCartItem(id);
            }
        });
function updateCartQuantity(productId, quantity) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);

    const baseUrl = getBaseUrl();
    fetch(baseUrl + 'cart/update', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            updateCartBadge(data.count);
            const lineTotalEl = document.getElementById(`line-total-${productId}`);
            if (lineTotalEl) lineTotalEl.textContent = formatPrice(data.lineTotal);
            const subtotalEl = document.getElementById('cart-subtotal');
            const totalEl = document.getElementById('cart-total');
            if (subtotalEl) subtotalEl.textContent = formatPrice(data.total);
            if (totalEl) totalEl.textContent = formatPrice(data.total);
            showToast('Panier mis à jour', data.message, 'success');
        } else {
            showToast('Erreur', data.message, 'danger');
        }
    });
}

function removeCartItem(productId) {
    const formData = new FormData();
    formData.append('product_id', productId);

    const baseUrl = getBaseUrl();
    fetch(baseUrl + 'cart/remove', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            updateCartBadge(data.count);
            const row = document.getElementById(`cart-item-${productId}`);
            if (row) row.remove();
            if (data.count === 0) {
                location.reload();
            } else {
                const subtotalEl = document.getElementById('cart-subtotal');
                const totalEl = document.getElementById('cart-total');
                if (subtotalEl) subtotalEl.textContent = formatPrice(data.total);
                if (totalEl) totalEl.textContent = formatPrice(data.total);
            }
            showToast('Article retiré', data.message, 'success');
        } else {
            showToast('Erreur', data.message, 'danger');
        }
    });
}

function updateCartBadge(count) {
    const badge = document.getElementById('cart-badge');
    if (!badge) return;

    if (count !== undefined) {
        badge.textContent = count;
        badge.classList.toggle('d-none', count === 0);
    } else {
        const baseUrl = getBaseUrl();
        fetch(baseUrl + 'cart/data')
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                badge.textContent = data.count;
                badge.classList.toggle('d-none', data.count === 0);
            }
        });
    }
}

function getBaseUrl() {
    const scripts = document.getElementsByTagName('script');
    for (let script of scripts) {
        if (script.src.includes('cart.js')) {
            return script.src.replace('js/cart.js', '');
        }
    }
    return '/optishop2026/opticien/public/';
}

function formatPrice(price) {
    return parseFloat(price).toFixed(3).replace(/\d(?=(\d{3})+\.)/g, '$& ');
}

function showToast(title, message, type = 'success') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        container.style.zIndex = '9999';
        document.body.appendChild(container);
    }

    const icon = type === 'success' ? 'bi-check-circle-fill text-success' : 'bi-exclamation-triangle-fill text-danger';
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-dark border-0 shadow`;
    toast.role = 'alert';
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2">
                <i class="bi ${icon}"></i>
                <div>
                    <strong class="d-block text-info" style="font-size: 0.8rem;">${title}</strong>
                    <span style="font-size: 0.85rem;">${message}</span>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    container.appendChild(toast);
    if (window.bootstrap) {
        const bsToast = new bootstrap.Toast(toast, { delay: 3500 });
        bsToast.show();
        toast.addEventListener('hidden.bs.toast', () => toast.remove());
    } else {
        toast.style.display = 'block';
        setTimeout(() => toast.remove(), 3500);
    }
}

    });
});
