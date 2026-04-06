/**
 * PharmaPlus — Cart Functionality (AJAX)
 * File: assets/js/cart.js
 */

const Cart = {
    /**
     * Add a product to the cart
     * @param {number} productId 
     * @param {number} quantity 
     */
    add: function(productId, quantity = 1) {
        const formData = new FormData();
        formData.append('action', 'add');
        formData.append('product_id', productId);
        formData.append('quantity', quantity);

        fetch('ajax/cart_action.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    title: 'Added!',
                    text: data.message,
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
                // Update cart badge if it exists
                this.updateBadge();
            } else {
                Swal.fire('Oops!', data.message, 'error');
                if (data.message.includes('login')) {
                    window.location.href = 'login.php';
                }
            }
        })
        .catch(error => {
            console.error('Error adding to cart:', error);
            Swal.fire('Error', 'Something went wrong. Please try again.', 'error');
        });
    },

    /**
     * Update quantity of a cart item
     * @param {number} cartId 
     * @param {number} quantity 
     */
    update: function(cartId, quantity) {
        const formData = new FormData();
        formData.append('action', 'update');
        formData.append('cart_id', cartId);
        formData.append('quantity', quantity);

        return fetch('ajax/cart_action.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                return true;
            } else {
                Swal.fire('Error', data.message, 'error');
                return false;
            }
        });
    },

    /**
     * Remove item from cart
     * @param {number} cartId 
     */
    remove: function(cartId) {
        const formData = new FormData();
        formData.append('action', 'remove');
        formData.append('cart_id', cartId);

        fetch('ajax/cart_action.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload(); // Simple reload for the cart page
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        });
    },

    /**
     * Update the cart badge in the navbar (placeholder logic)
     */
    updateBadge: function() {
        // Implement logic to fetch cart count via AJAX if needed, 
        // or just increment the current badge value.
        const badge = document.querySelector('.cart-badge');
        if (badge) {
            let count = parseInt(badge.innerText) || 0;
            badge.innerText = count + 1;
        }
    }
};

// Event listeners for "Add to Cart" buttons
document.addEventListener('DOMContentLoaded', function() {
    // Single product "Add to Cart" button (likely on Product Details page)
    const btnAddSingle = document.querySelector('.btn-add-to-cart-lg');
    if (btnAddSingle) {
        btnAddSingle.addEventListener('click', function() {
            const productId = new URLSearchParams(window.location.search).get('id');
            const qtyInput = document.getElementById('qty');
            const quantity = qtyInput ? parseInt(qtyInput.value) : 1;
            if (productId) {
                Cart.add(productId, quantity);
            }
        });
    }

    // Grid "Add to Cart" buttons (likely on Search/Home pages)
    document.querySelectorAll('.btn-add-to-cart').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-product-id');
            if (productId) {
                Cart.add(productId, 1);
            }
        });
    });
});
