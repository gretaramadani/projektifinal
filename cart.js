(function() {
    'use strict';

    let cartCount = 0;

    function initCart() {
        updateCartCount();
        const addToCartButtons = document.querySelectorAll('.add-to-cart-btn, #add-to-cart-btn');
        addToCartButtons.forEach(btn => {
            btn.addEventListener('click', addToCart);
        });
        const cartIcon = document.getElementById('cart-icon');
        if (cartIcon) {
            cartIcon.addEventListener('click', openCart);
        }
    }

    function addToCart(e) {
        e.preventDefault();

        const btn = e.target;
        const postId = btn.dataset.postId;
        let quantity = 1;
        const quantityInput = document.getElementById('quantity');
        if (quantityInput) {
            quantity = parseInt(quantityInput.value) || 1;
        }
        const originalText = btn.textContent;
        btn.disabled = true;
        btn.textContent = '✓ Added!';
        fetch(bookstoreData.ajaxurl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=bookstore_add_to_cart&post_id=' + postId + '&quantity=' + quantity + '&nonce=' + bookstoreData.nonce
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                cartCount = data.data.cart_count;
                updateCartCount();
                showNotification(data.data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error adding to cart', true);
        })
        .finally(() => {
            setTimeout(() => {
                btn.disabled = false;
                btn.textContent = originalText;
            }, 1500);
        });
    }

    function updateCartCount() {
        const cartCountEl = document.getElementById('cart-count');
        if (cartCountEl) {
            cartCountEl.textContent = cartCount;
        }
    }

    function openCart() {
        window.location.href = bookstoreData.ajaxurl.replace('admin-ajax.php', 'cart');
    }

    function showNotification(message, isError = false) {
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            background-color: ${isError ? '#e74c3c' : '#27ae60'};
            color: white;
            border-radius: 4px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            animation: slideIn 0.3s ease-in-out;
        `;
        notification.textContent = message;
        document.body.appendChild(notification);

        // Remove notification after 3 seconds
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease-in-out';
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 3000);
    }

    // Add CSS animations
    function addAnimations() {
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from {
                    transform: translateX(400px);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            
            @keyframes slideOut {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(400px);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            addAnimations();
            initCart();
        });
    } else {
        addAnimations();
        initCart();
    }
})();
