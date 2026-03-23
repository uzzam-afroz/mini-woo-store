/**
 * WooSingle Theme JavaScript
 * Vanilla JS - No jQuery dependency
 *
 * @package WooSingle
 */

(function() {
    'use strict';

    const ajaxUrl = woosingleData.ajaxUrl;
    let nonce = woosingleData.nonce;
    const homeUrl = woosingleData.homeUrl;

    /**
     * DOM Elements
     */
    const body = document.body;
    const notification = document.getElementById('notification');
    let currentSlide = 0;
    let slidesPerView = 4;
    let productCards = [];

    /**
     * Initialize
     */
    function init() {
        initProductSlider();
        initProductQuickView();
        initCartModal();
        initCheckoutModal();
        initFaqAccordion();
        initCartIcon();
        initAuthModal();
        initAddToCartCards();
        initContentModal();
    }

    /**
     * Flying to Cart Animation
     */
    function flyToCart(sourceElement) {
        const cartIcon = document.getElementById('header-cart');
        if (!cartIcon || !sourceElement) return;

        // Get the image from source
        const sourceImg = sourceElement.querySelector('img') || sourceElement.closest('.product-card').querySelector('img');
        if (!sourceImg) return;

        // Create flying clone
        const clone = document.createElement('div');
        clone.className = 'flying-to-cart';
        
        const img = document.createElement('img');
        img.src = sourceImg.src;
        img.alt = sourceImg.alt;
        clone.appendChild(img);
        
        document.body.appendChild(clone);

        // Get positions
        const sourceRect = sourceImg.getBoundingClientRect();
        const cartRect = cartIcon.getBoundingClientRect();

        // Starting position
        clone.style.left = sourceRect.left + 'px';
        clone.style.top = sourceRect.top + 'px';
        clone.style.width = sourceRect.width + 'px';
        clone.style.height = sourceRect.height + 'px';

        // Force reflow
        clone.offsetHeight;

        // Animate to cart
        const deltaX = cartRect.left + (cartRect.width / 2) - (sourceRect.left + sourceRect.width / 2);
        const deltaY = cartRect.top + (cartRect.height / 2) - (sourceRect.top + sourceRect.height / 2);

        clone.style.transition = 'all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
        clone.style.transform = `translate(${deltaX}px, ${deltaY}px) scale(0.2)`;
        clone.style.opacity = '0';

        // Cart bounce animation
        setTimeout(() => {
            cartIcon.classList.add('cart-bounce');
            setTimeout(() => {
                cartIcon.classList.remove('cart-bounce');
            }, 400);
        }, 500);

        // Remove clone after animation
        setTimeout(() => {
            if (clone.parentNode) {
                clone.parentNode.removeChild(clone);
            }
        }, 700);
    }

    /**
     * Content Modal (Pages, Case Studies, etc.)
     */
    function initContentModal() {
        const modal = document.getElementById('content-modal');
        const modalBody = document.getElementById('content-modal-body');
        const closeBtn = modal ? modal.querySelector('.modal__close') : null;

        if (!modal) return;

        // Click handler for content modal triggers
        document.addEventListener('click', async (e) => {
            const trigger = e.target.closest('.js-content-modal');
            if (!trigger) return;

            e.preventDefault();

            const contentType = trigger.dataset.contentType;
            const contentId = trigger.dataset.contentId;

            modal.classList.add('modal--active');
            body.style.overflow = 'hidden';
            modalBody.innerHTML = '<div class="loading"></div>';

            try {
                const response = await fetch(ajaxUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({
                        action: 'woosingle_get_content_modal',
                        security: nonce,
                        type: contentType,
                        id: contentId
                    })
                });

                const data = await response.json();

                if (data.success) {
                    modalBody.innerHTML = data.data.html;
                } else {
                    modalBody.innerHTML = '<p class="error">' + (data.data.message || 'Error loading content') + '</p>';
                }
            } catch (error) {
                console.error('Content load error:', error);
                modalBody.innerHTML = '<p class="error">Error loading content</p>';
            }
        });

        // Close modal
        if (closeBtn) {
            closeBtn.addEventListener('click', closeContentModal);
        }

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeContentModal();
            }
        });

        function closeContentModal() {
            modal.classList.remove('modal--active');
            body.style.overflow = '';
        }
    }

    /**
     * Add to Cart from Product Cards
     */
    function initAddToCartCards() {
        document.addEventListener('click', async (e) => {
            const btn = e.target.closest('.js-add-to-cart');
            if (!btn) return;

            e.preventDefault();
            e.stopPropagation();

            const productId = btn.dataset.productId;
            const originalText = btn.innerHTML;

            btn.disabled = true;
            btn.innerHTML = 'Adding...';

            try {
                const response = await fetch(ajaxUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({
                        action: 'woosingle_add_to_cart',
                        security: nonce,
                        product_id: productId,
                        quantity: 1
                    })
                });

                const data = await response.json();

                if (data.success) {
                    showNotification(data.data.message, 'success');
                    updateCartCount(data.data.cart_count);
                    btn.innerHTML = 'Added!';
                    
                    // Fly animation
                    flyToCart(btn.closest('.product-card'));
                    
                    setTimeout(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    }, 1500);
                } else {
                    showNotification(data.data.message || 'Error adding to cart', 'error');
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            } catch (error) {
                console.error('Add to cart error:', error);
                showNotification('Error adding to cart', 'error');
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        });
    }

    /**
     * Load checkout modal content (global)
     */
    async function loadCheckout() {
        const checkoutModal = document.getElementById('checkout-modal');
        const checkoutBody = document.getElementById('checkout-modal-body');
        
        if (!checkoutModal || !checkoutBody) return;

        try {
            const response = await fetch(ajaxUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    action: 'woosingle_get_checkout',
                    security: nonce
                })
            });

            const data = await response.json();

            if (data.success) {
                checkoutBody.innerHTML = data.data.html;
                initCheckoutForm(checkoutBody);
            } else {
                checkoutBody.innerHTML = '<p>' + (data.data.message || 'Error loading checkout') + '</p>';
            }
        } catch (error) {
            checkoutBody.innerHTML = '<p>Error loading checkout</p>';
        }
    }

    function initCheckoutForm(checkoutBody) {
        const form = checkoutBody.querySelector('#checkout-form');
        if (!form) return;

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(form);
            const data = {};
            formData.forEach((value, key) => {
                data[key] = value;
            });

            try {
                const response = await fetch(ajaxUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({
                        action: 'woosingle_process_checkout',
                        security: nonce,
                        data: JSON.stringify(data)
                    })
                });

                const responseData = await response.json();

                if (responseData.success) {
                    showNotification('Order placed! Redirecting...', 'success');
                    if (responseData.data.redirect) {
                        window.location.href = responseData.data.redirect;
                    } else {
                        window.location.href = homeUrl + 'checkout/';
                    }
                } else {
                    showNotification(responseData.data.message || 'Error processing order', 'error');
                    window.location.href = homeUrl + 'checkout/';
                }
            } catch (error) {
                showNotification('Redirecting to checkout...', 'success');
                window.location.href = homeUrl + 'checkout/';
            }
        });
    }

    /**
     * Product Slider - Scroll snap
     */
    function initProductSlider() {
        const track = document.getElementById('products-track');
        const prevBtn = document.querySelector('.products__nav--prev');
        const nextBtn = document.querySelector('.products__nav--next');

        if (!track) return;

        productCards = Array.from(track.querySelectorAll('.product-card'));

        function getCardWidth() {
            if (productCards[0]) {
                const style = window.getComputedStyle(track);
                const gap = parseInt(style.gap) || 32;
                return productCards[0].offsetWidth + gap;
            }
            return track.offsetWidth;
        }

        function slide(direction) {
            const cardWidth = getCardWidth();
            const currentScroll = track.scrollLeft;
            const viewportWidth = track.clientWidth - 100;
            const maxScroll = track.scrollWidth - viewportWidth;

            if (direction === 'next') {
                const nextScroll = Math.min(currentScroll + cardWidth, maxScroll);
                track.scrollTo({ left: nextScroll, behavior: 'smooth' });
            } else {
                const prevScroll = Math.max(currentScroll - cardWidth, 0);
                track.scrollTo({ left: prevScroll, behavior: 'smooth' });
            }
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => slide('prev'));
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => slide('next'));
        }
    }

    /**
     * Product Quick View Modal
     */
    function initProductQuickView() {
        const modal = document.getElementById('product-modal');
        const modalBody = document.getElementById('product-modal-body');
        const closeBtn = modal ? modal.querySelector('.modal__close') : null;

        if (!modal) return;

        // Open modal on quick view button click
        document.addEventListener('click', async (e) => {
            const btn = e.target.closest('.js-product-quick-view');
            if (!btn) return;

            e.preventDefault();
            const productId = btn.dataset.productId;

            modal.classList.add('modal--active');
            body.style.overflow = 'hidden';
            modalBody.innerHTML = '<div class="loading"></div>';

            try {
                const response = await fetch(ajaxUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({
                        action: 'woosingle_get_product',
                        security: nonce,
                        product_id: productId
                    })
                });

                const data = await response.json();

                if (data.success) {
                    modalBody.innerHTML = data.data.html;
                    initAddToCartForm();
                } else {
                    console.error('Product load error:', data.data);
                    modalBody.innerHTML = '<p class="error">' + (data.data.message || 'Error loading product') + '</p>';
                }
            } catch (error) {
                console.error('Product fetch error:', error);
                modalBody.innerHTML = '<p class="error">Error loading product</p>';
            }
        });

        // Close modal
        if (closeBtn) {
            closeBtn.addEventListener('click', closeModal);
        }

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });

        function closeModal() {
            modal.classList.remove('modal--active');
            body.style.overflow = '';
        }

        /**
         * Initialize add to cart form in modal
         */
        function initAddToCartForm() {
            const form = modalBody.querySelector('.product-quick-view__form');
            if (!form) return;

            // Quantity buttons handler
            const qtyBtns = modalBody.querySelectorAll('.js-modal-quantity');
            qtyBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const qtyDisplay = modalBody.querySelector('.quantity-value');
                    let qty = parseInt(qtyDisplay.textContent, 10) || 1;
                    const max = parseInt(qtyDisplay.dataset.max, 10) || 99;

                    if (btn.dataset.action === 'increase' && qty < max) {
                        qty++;
                    } else if (btn.dataset.action === 'decrease' && qty > 1) {
                        qty--;
                    }
                    qtyDisplay.textContent = qty;
                });
            });

            form.addEventListener('submit', async (e) => {
                e.preventDefault();

                const formData = new FormData(form);
                const productId = formData.get('product_id');
                const qtyDisplay = modalBody.querySelector('.quantity-value');
                const quantity = parseInt(qtyDisplay.textContent, 10) || 1;

                if (!productId) {
                    showNotification('Product not found. Please try again.', 'error');
                    return;
                }

                try {
                    const response = await fetch(ajaxUrl, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: new URLSearchParams({
                            action: 'woosingle_add_to_cart',
                            security: nonce,
                            product_id: productId,
                            quantity: quantity
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        showNotification(data.data.message, 'success');
                        updateCartCount(data.data.cart_count);
                        
                        // Fly animation
                        const productImage = modalBody.querySelector('.product-quick-view__image img');
                        if (productImage) {
                            flyToCart(productImage);
                        }
                        
                        closeModal();
                    } else {
                        showNotification(data.data.message || 'Error adding to cart', 'error');
                    }
                } catch (error) {
                    console.error('Add to cart error:', error);
                    showNotification('Error adding to cart', 'error');
                }
            });
        }
    }

    /**
     * Cart Modal
     */
    function initCartModal() {
        const cartBtn = document.getElementById('header-cart');
        const cartModal = document.getElementById('cart-modal');
        const checkoutBtn = document.getElementById('checkout-btn');
        const closeBtn = cartModal ? cartModal.querySelector('.modal__close') : null;

        if (!cartBtn || !cartModal) return;

        // Open cart modal
        cartBtn.addEventListener('click', async (e) => {
            e.preventDefault();
            cartModal.classList.add('modal--active');
            body.style.overflow = 'hidden';
            await loadCart();
        });

        // Close modal
        if (closeBtn) {
            closeBtn.addEventListener('click', closeCartModal);
        }

        cartModal.addEventListener('click', (e) => {
            if (e.target === cartModal) {
                closeCartModal();
            }
        });

        // Checkout button
        if (checkoutBtn) {
            checkoutBtn.addEventListener('click', () => {
                closeCartModal();
                const checkoutModal = document.getElementById('checkout-modal');
                if (checkoutModal) {
                    checkoutModal.classList.add('modal--active');
                    loadCheckout();
                }
            });
        }

        function closeCartModal() {
            cartModal.classList.remove('modal--active');
            body.style.overflow = '';
        }
    }

    /**
     * Load Cart - Global function
     */
    async function loadCart() {
        const cartItems = document.getElementById('cart-items');
        const cartTotal = document.getElementById('cart-total');
        
        if (!cartItems || !cartTotal) return;

        try {
            const response = await fetch(ajaxUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    action: 'woosingle_get_cart',
                    security: nonce
                })
            });

            const data = await response.json();

            if (data.success) {
                cartItems.innerHTML = data.data.html;
                cartTotal.innerHTML = data.data.total;
                initRemoveButtons();
                initQuantityButtons();
            }
        } catch (error) {
            cartItems.innerHTML = '<p>Error loading cart</p>';
        }
    }

    function initRemoveButtons() {
        const removeBtns = document.querySelectorAll('.js-remove-from-cart');
        removeBtns.forEach(btn => {
            btn.addEventListener('click', async () => {
                const cartKey = btn.dataset.cartKey;

                try {
                    const response = await fetch(ajaxUrl, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: new URLSearchParams({
                            action: 'woosingle_remove_from_cart',
                            security: nonce,
                            cart_key: cartKey
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        showNotification(data.data.message, 'success');
                        updateCartCount(data.data.cart_count);
                        await loadCart();
                    }
                } catch (error) {
                    showNotification('Error removing item', 'error');
                }
            });
        });
    }

    /**
     * Initialize quantity update buttons
     */
    function initQuantityButtons() {
        const qtyBtns = document.querySelectorAll('.js-quantity-update');
        qtyBtns.forEach(btn => {
            btn.addEventListener('click', async () => {
                const cartKey = btn.dataset.cartKey;
                const action = btn.dataset.action;
                const qtySpan = btn.closest('.cart-modal__item-quantity').querySelector('.quantity-value');
                let newQty = parseInt(qtySpan.textContent, 10);

                if (action === 'increase') {
                    newQty++;
                } else if (action === 'decrease') {
                    newQty--;
                    if (newQty < 1) newQty = 0;
                }

                try {
                    const response = await fetch(ajaxUrl, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: new URLSearchParams({
                            action: 'woosingle_update_cart_quantity',
                            security: nonce,
                            cart_key: cartKey,
                            quantity: newQty
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        if (newQty <= 0) {
                            showNotification(data.data.message, 'success');
                        }
                        updateCartCount(data.data.cart_count);
                        await loadCart();
                    }
                } catch (error) {
                    showNotification('Error updating quantity', 'error');
                }
            });
        });
    }

    /**
     * Checkout Modal
     */
    function initCheckoutModal() {
        const checkoutModal = document.getElementById('checkout-modal');
        const checkoutBody = document.getElementById('checkout-modal-body');
        const closeBtn = checkoutModal ? checkoutModal.querySelector('.modal__close') : null;

        if (!checkoutModal) return;

        // Close modal
        if (closeBtn) {
            closeBtn.addEventListener('click', closeCheckoutModal);
        }

        checkoutModal.addEventListener('click', (e) => {
            if (e.target === checkoutModal) {
                closeCheckoutModal();
            }
        });

        function closeCheckoutModal() {
            checkoutModal.classList.remove('modal--active');
            body.style.overflow = '';
        }
    }

    /**

                    const responseData = await response.json();

                    if (responseData.success) {
                        showNotification('Order placed! Redirecting...', 'success');
                        if (responseData.data.redirect) {
                            window.location.href = responseData.data.redirect;
                        } else {
                            window.location.href = homeUrl + 'checkout/';
                        }
                    } else {
                        showNotification(responseData.data.message || 'Error processing order', 'error');
                        window.location.href = homeUrl + 'checkout/';
                    }
                } catch (error) {
                    showNotification('Redirecting to checkout...', 'success');
                    window.location.href = homeUrl + 'checkout/';
                }
            });
        }
    }

    /**
     * FAQ Accordion
     */
    function initFaqAccordion() {
        const faqItems = document.querySelectorAll('.faq-item__question');

        faqItems.forEach(btn => {
            btn.addEventListener('click', () => {
                const answer = btn.nextElementSibling;
                const isExpanded = btn.getAttribute('aria-expanded') === 'true';

                // Close all others
                faqItems.forEach(otherBtn => {
                    if (otherBtn !== btn) {
                        otherBtn.setAttribute('aria-expanded', 'false');
                        otherBtn.nextElementSibling.style.maxHeight = null;
                    }
                });

                // Toggle current
                btn.setAttribute('aria-expanded', !isExpanded);
                if (!isExpanded) {
                    answer.style.maxHeight = answer.scrollHeight + 'px';
                } else {
                    answer.style.maxHeight = null;
                }
            });
        });
    }

    /**
     * Cart Icon - update count
     */
    function initCartIcon() {
        // Also listen for WooCommerce add to cart events on product cards
        document.addEventListener('click', async (e) => {
            const addToCartBtn = e.target.closest('.add_to_cart_button');
            if (addToCartBtn && !addToCartBtn.classList.contains('product_type_simple')) {
                return;
            }
        });
    }

    /**
     * Auth Modal (Login/Register)
     */
    function initAuthModal() {
        const authBtn = document.getElementById('header-auth');
        const guestBtn = document.getElementById('header-auth-guest');
        const authModal = document.getElementById('auth-modal');
        const closeBtn = authModal ? authModal.querySelector('.modal__close') : null;
        const tabs = document.querySelectorAll('.auth-modal__tab');
        const loginWrapper = document.querySelector('.auth-modal__form-wrapper--login');
        const registerWrapper = document.querySelector('.auth-modal__form-wrapper--register');
        const messages = document.getElementById('auth-messages');

        if (!authModal) return;

        // Guest login button - opens modal
        if (guestBtn) {
            guestBtn.addEventListener('click', (e) => {
                e.preventDefault();
                authModal.classList.add('modal--active');
                body.style.overflow = 'hidden';
            });
        }

        // Logged-in auth button - shows dropdown
        if (authBtn) {
            authBtn.addEventListener('click', (e) => {
                e.preventDefault();
                
                const dropdown = authBtn.nextElementSibling;
                if (dropdown && dropdown.classList.contains('header__auth-dropdown')) {
                    dropdown.classList.toggle('header__auth-dropdown--active');
                }
            });
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.header__auth-wrapper')) {
                const dropdowns = document.querySelectorAll('.header__auth-dropdown--active');
                dropdowns.forEach(d => d.classList.remove('header__auth-dropdown--active'));
            }
        });

        // Close modal
        if (closeBtn) {
            closeBtn.addEventListener('click', closeAuthModal);
        }

        authModal.addEventListener('click', (e) => {
            if (e.target === authModal) {
                closeAuthModal();
            }
        });

        // Tab switching
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const tabName = tab.dataset.tab;
                
                tabs.forEach(t => t.classList.remove('auth-modal__tab--active'));
                tab.classList.add('auth-modal__tab--active');

                if (tabName === 'login') {
                    loginWrapper.style.display = 'block';
                    registerWrapper.style.display = 'none';
                } else {
                    loginWrapper.style.display = 'none';
                    registerWrapper.style.display = 'block';
                }

                messages.innerHTML = '';
            });
        });

        function closeAuthModal() {
            authModal.classList.remove('modal--active');
            body.style.overflow = '';
            messages.innerHTML = '';
        }

        // Login form
        const loginForm = document.getElementById('login-form');
        if (loginForm) {
            loginForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                const formData = new FormData(loginForm);
                const username = formData.get('username');
                const password = formData.get('password');
                const remember = formData.get('remember') === 'true';

                const submitBtn = loginForm.querySelector('button[type="submit"]');
                submitBtn.disabled = true;
                submitBtn.textContent = 'Logging in...';

                try {
                    const response = await fetch(ajaxUrl, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: new URLSearchParams({
                            action: 'woosingle_login',
                            security: nonce,
                            username: username,
                            password: password,
                            remember: remember
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        showAuthSuccess(data.data.message);
                        updateAuthUI(data.data.user, true);
                        await refreshNonce();
                        setTimeout(() => {
                            closeAuthModal();
                        }, 1000);
                    } else {
                        showAuthError(data.data.message);
                    }
                } catch (error) {
                    showAuthError('Login failed. Please try again.');
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Login';
                }
            });
        }

        // Register form
        const registerForm = document.getElementById('register-form');
        if (registerForm) {
            registerForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                const formData = new FormData(registerForm);
                const username = formData.get('username');
                const email = formData.get('email');
                const password = formData.get('password');
                const passwordConfirm = formData.get('password_confirm');

                if (password !== passwordConfirm) {
                    showAuthError('Passwords do not match');
                    return;
                }

                if (password.length < 6) {
                    showAuthError('Password must be at least 6 characters');
                    return;
                }

                const submitBtn = registerForm.querySelector('button[type="submit"]');
                submitBtn.disabled = true;
                submitBtn.textContent = 'Registering...';

                try {
                    const response = await fetch(ajaxUrl, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: new URLSearchParams({
                            action: 'woosingle_register',
                            security: nonce,
                            username: username,
                            email: email,
                            password: password
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        if (data.data.user) {
                            showAuthSuccess(data.data.message);
                            updateAuthUI(data.data.user, true);
                            await refreshNonce();
                            setTimeout(() => {
                                closeAuthModal();
                            }, 1000);
                        } else {
                            showAuthSuccess(data.data.message);
                            // Switch to login tab
                            tabs.forEach(t => {
                                if (t.dataset.tab === 'login') {
                                    t.click();
                                }
                            });
                        }
                    } else {
                        showAuthError(data.data.message);
                    }
                } catch (error) {
                    showAuthError('Registration failed. Please try again.');
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Register';
                }
            });
        }

        function showAuthError(message) {
            messages.innerHTML = '<div class="auth-modal__message auth-modal__message--error">' + message + '</div>';
        }

        function showAuthSuccess(message) {
            messages.innerHTML = '<div class="auth-modal__message auth-modal__message--success">' + message + '</div>';
        }
    }

    /**
     * Update auth UI in header
     */
    function updateAuthUI(user, loggedIn) {
        const authWrapper = document.getElementById('header-auth-wrapper');
        const guestBtn = document.getElementById('header-auth-guest');
        const authBtn = document.getElementById('header-auth');

        if (!authWrapper) return;

        if (loggedIn && user) {
            // Show logged-in dropdown
            authWrapper.style.display = 'block';
            if (authBtn) {
                const authText = authBtn.querySelector('.header__auth-text');
                if (authText) {
                    authText.textContent = user.display_name || user.username;
                }
            }
            // Hide guest login button
            if (guestBtn) {
                guestBtn.style.display = 'none';
            }
        } else {
            // Hide logged-in dropdown
            authWrapper.style.display = 'none';
            // Show guest login button
            if (guestBtn) {
                guestBtn.style.display = 'flex';
            }
        }
    }

    /**
     * Check auth status on page load
     */
    async function checkAuthOnLoad() {
        const authBtn = document.getElementById('header-auth');
        if (!authBtn) return;

        try {
            const response = await fetch(ajaxUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    action: 'woosingle_get_auth_status',
                    security: nonce
                })
            });

            const data = await response.json();

            if (data.success && data.data.logged_in) {
                updateAuthUI(data.data.user, true);
            } else {
                updateAuthUI(null, false);
            }
        } catch (error) {
            console.error('Auth check failed:', error);
        }
    }

    // Check auth status on page load
    checkAuthOnLoad();

    /**
     * Refresh nonce after auth changes
     */
    async function refreshNonce() {
        try {
            const response = await fetch(ajaxUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    action: 'woosingle_refresh_nonce',
                    security: nonce
                })
            });

            const data = await response.json();

            if (data.success) {
                nonce = data.data.nonce;
            }
        } catch (error) {
            console.error('Failed to refresh nonce:', error);
        }
    }

    /**
     * Logout handler
     */
    async function handleLogout() {
        try {
            const response = await fetch(ajaxUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    action: 'woosingle_logout',
                    security: nonce
                })
            });

            const data = await response.json();

            if (data.success) {
                updateAuthUI(null, false);
                await refreshNonce();
                showNotification(data.data.message, 'success');
            }
        } catch (error) {
            showNotification('Logout failed', 'error');
        }
    }

    // Listen for logout clicks
    document.addEventListener('click', (e) => {
        const logoutBtn = e.target.closest('.js-logout');
        if (logoutBtn) {
            e.preventDefault();
            e.stopPropagation();
            handleLogout();
        }
    });

    /**
     * Update cart count in header
     */
    function updateCartCount(count) {
        const cartCount = document.getElementById('cart-count');
        if (cartCount) {
            cartCount.textContent = count;
        }
    }

    /**
     * Show notification
     */
    function showNotification(message, type = 'success') {
        notification.textContent = message;
        notification.className = 'notification notification--' + type + ' notification--active';

        setTimeout(() => {
            notification.classList.remove('notification--active');
        }, 3000);
    }

    /**
     * Keyboard navigation for modals
     */
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const activeModal = document.querySelector('.modal--active');
            if (activeModal) {
                activeModal.classList.remove('modal--active');
                body.style.overflow = '';
            }
        }
    });

    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
