/**
 * Moroccan Travel Agency - Main JavaScript
 * Comprehensive functionality for travel booking and management
 */

(function() {
    'use strict';

    // =========================================================================
    // CONFIGURATION & STATE
    // =========================================================================

    const AppConfig = {
        apiBaseUrl: '/api',
        cartStorageKey: 'moroccan_travel_cart',
        userStorageKey: 'moroccan_travel_user',
        toastDuration: 4000,
        animationDuration: 300,
        scrollOffset: 80,
        lazyLoadThreshold: '50px',
        debounceDelay: 250,
        parallaxStrength: 0.5
    };

    const AppState = {
        cart: JSON.parse(localStorage.getItem(AppConfig.cartStorageKey)) || [],
        user: JSON.parse(localStorage.getItem(AppConfig.userStorageKey)) || null,
        isMenuOpen: false,
        currentTab: 'destinations',
        activeModal: null,
        scrollPosition: 0,
        filters: {
            priceMin: 0,
            priceMax: 10000,
            category: 'all',
            rating: 0,
            location: 'all'
        },
        budget: {
            total: 5000,
            allocation: {
                transport: 20,
                accommodation: 35,
                food: 20,
                activities: 15,
                shopping: 10
            }
        }
    };

    // =========================================================================
    // TOAST NOTIFICATIONS
    // =========================================================================

    function showToast(message, type = 'info') {
        const toastContainer = getOrCreateToastContainer();
        
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'polite');
        
        const icon = getToastIcon(type);
        const dismissButton = `
            <button class="toast-dismiss" aria-label="Close notification">
                <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" fill="none" stroke-width="2">
                    <path d="M18 6L6 18M6 6l12 12"/>
                </svg>
            </button>
        `;
        
        toast.innerHTML = `
            <div class="toast-icon">${icon}</div>
            <div class="toast-message">${message}</div>
            ${dismissButton}
        `;
        
        toastContainer.appendChild(toast);
        
        requestAnimationFrame(() => {
            toast.classList.add('toast-show');
        });
        
        const dismissBtn = toast.querySelector('.toast-dismiss');
        dismissBtn.addEventListener('click', () => removeToast(toast));
        
        setTimeout(() => removeToast(toast), AppConfig.toastDuration);
    }

    function getOrCreateToastContainer() {
        let container = document.querySelector('.toast-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-container';
            container.setAttribute('aria-label', 'Notifications');
            document.body.appendChild(container);
        }
        return container;
    }

    function getToastIcon(type) {
        const icons = {
            success: '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
            error: '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
            warning: '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
            info: '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>'
        };
        return icons[type] || icons.info;
    }

    function removeToast(toast) {
        toast.classList.remove('toast-show');
        toast.classList.add('toast-hide');
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, AppConfig.animationDuration);
    }

    // =========================================================================
    // MOBILE MENU TOGGLE
    // =========================================================================

    function toggleMenu() {
        const navMenu = document.querySelector('.nav-menu');
        const menuToggle = document.querySelector('.menu-toggle');
        const body = document.body;
        
        if (!navMenu || !menuToggle) return;
        
        AppState.isMenuOpen = !AppState.isMenuOpen;
        
        navMenu.classList.toggle('active', AppState.isMenuOpen);
        menuToggle.classList.toggle('active', AppState.isMenuOpen);
        body.classList.toggle('menu-open', AppState.isMenuOpen);
        
        const ariaExpanded = AppState.isMenuOpen ? 'true' : 'false';
        menuToggle.setAttribute('aria-expanded', ariaExpanded);
        
        if (AppState.isMenuOpen) {
            const firstFocusable = navMenu.querySelector('a, button');
            if (firstFocusable) firstFocusable.focus();
        }
    }

    function closeMenu() {
        if (!AppState.isMenuOpen) return;
        
        const navMenu = document.querySelector('.nav-menu');
        const menuToggle = document.querySelector('.menu-toggle');
        
        AppState.isMenuOpen = false;
        
        if (navMenu) navMenu.classList.remove('active');
        if (menuToggle) {
            menuToggle.classList.remove('active');
            menuToggle.setAttribute('aria-expanded', 'false');
        }
        document.body.classList.remove('menu-open');
    }

    function initMenuToggle() {
        const menuToggle = document.querySelector('.menu-toggle');
        if (!menuToggle) return;
        
        menuToggle.addEventListener('click', toggleMenu);
        
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && AppState.isMenuOpen) {
                closeMenu();
            }
        });
        
        document.addEventListener('click', (e) => {
            const navMenu = document.querySelector('.nav-menu');
            if (AppState.isMenuOpen && navMenu && !navMenu.contains(e.target) && !e.target.closest('.menu-toggle')) {
                closeMenu();
            }
        });
        
        const menuLinks = document.querySelectorAll('.nav-menu a');
        menuLinks.forEach(link => {
            link.addEventListener('click', closeMenu);
        });
    }

    // =========================================================================
    // SCROLL REVEAL ANIMATIONS (Intersection Observer)
    // =========================================================================

    function initScrollReveal() {
        const revealElements = document.querySelectorAll('.reveal, .reveal-up, .reveal-down, .reveal-left, .reveal-right');
        
        if (!revealElements.length) return;
        
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.1
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    const delay = parseInt(element.dataset.delay) || index * 100;
                    
                    setTimeout(() => {
                        element.classList.add('revealed');
                    }, delay);
                    
                    observer.unobserve(element);
                }
            });
        }, observerOptions);
        
        revealElements.forEach(el => observer.observe(el));
        
        observeMultipleElements();
    }

    function observeMultipleElements() {
        const staggerElements = document.querySelectorAll('.stagger-item');
        
        if (!staggerElements.length) return;
        
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.2
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const container = entry.target.closest('.stagger-container');
                    if (container) {
                        const items = container.querySelectorAll('.stagger-item');
                        items.forEach((item, index) => {
                            setTimeout(() => {
                                item.classList.add('revealed');
                            }, index * 100);
                        });
                    }
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        staggerElements.forEach(el => observer.observe(el));
    }

    // =========================================================================
    // PARALLAX EFFECT
    // =========================================================================

    function initParallax() {
        const parallaxElements = document.querySelectorAll('[data-parallax], .parallax-bg');
        
        if (!parallaxElements.length) return;
        
        let ticking = false;
        
        function updateParallax() {
            const scrollY = window.pageYOffset;
            
            parallaxElements.forEach(el => {
                const speed = parseFloat(el.dataset.parallax) || AppConfig.parallaxStrength;
                const rect = el.getBoundingClientRect();
                const offsetTop = rect.top + scrollY - window.innerHeight;
                
                if (rect.bottom > 0 && rect.top < window.innerHeight) {
                    const yPos = (scrollY - offsetTop) * speed;
                    el.style.transform = `translateY(${yPos}px)`;
                }
            });
            
            ticking = false;
        }
        
        window.addEventListener('scroll', () => {
            if (!ticking) {
                requestAnimationFrame(updateParallax);
                ticking = true;
            }
        }, { passive: true });
        
        initHeroParallax();
    }

    function initHeroParallax() {
        const heroSection = document.querySelector('.hero-section, .hero');
        
        if (!heroSection) return;
        
        const heroBg = heroSection.querySelector('.hero-background, .hero-bg');
        
        if (!heroBg) {
            const bgDiv = document.createElement('div');
            bgDiv.className = 'hero-background';
            bgDiv.style.cssText = `
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 120%;
                background-size: cover;
                background-position: center;
                z-index: -1;
                transform: translateY(0);
                will-change: transform;
            `;
            heroSection.insertBefore(bgDiv, heroSection.firstChild);
        }
        
        let ticking = false;
        
        function updateHeroParallax() {
            const scrollY = window.pageYOffset;
            const heroHeight = heroSection.offsetHeight;
            
            if (scrollY <= heroHeight) {
                const bg = heroSection.querySelector('.hero-background');
                if (bg) {
                    const yPos = scrollY * 0.4;
                    bg.style.transform = `translateY(${yPos}px)`;
                }
            }
            
            ticking = false;
        }
        
        window.addEventListener('scroll', () => {
            if (!ticking) {
                requestAnimationFrame(updateHeroParallax);
                ticking = true;
            }
        }, { passive: true });
    }

    // =========================================================================
    // TABS FUNCTIONALITY
    // =========================================================================

    function initTabs() {
        const tabContainers = document.querySelectorAll('.tabs-container, .tabs-wrapper');
        
        tabContainers.forEach(container => {
            const tabButtons = container.querySelectorAll('.tab-btn, .tab-button');
            const tabPanels = container.querySelectorAll('.tab-panel, .tab-content');
            
            tabButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    const targetTab = btn.dataset.tab;
                    
                    tabButtons.forEach(b => b.classList.remove('active'));
                    tabPanels.forEach(p => p.classList.remove('active'));
                    
                    btn.classList.add('active');
                    const targetPanel = container.querySelector(`#${targetTab}, [data-tab="${targetTab}"]`);
                    if (targetPanel) {
                        targetPanel.classList.add('active');
                    }
                    
                    AppState.currentTab = targetTab;
                });
            });
        });
        
        initFilterTabs();
    }

    function initFilterTabs() {
        const filterTabs = document.querySelectorAll('[data-filter-tab]');
        
        filterTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const filterType = tab.dataset.filterTab;
                const isActive = tab.classList.contains('active');
                
                filterTabs.forEach(t => t.classList.remove('active'));
                
                if (!isActive) {
                    tab.classList.add('active');
                    applyFilter(filterType);
                }
            });
        });
    }

    function applyFilter(type) {
        const items = document.querySelectorAll('.filter-item, .destination-card, .hotel-card');
        
        items.forEach(item => {
            if (type === 'all' || item.dataset.category === type) {
                item.style.display = '';
                setTimeout(() => item.classList.add('visible'), 10);
            } else {
                item.classList.remove('visible');
                setTimeout(() => {
                    if (!item.classList.contains('visible')) {
                        item.style.display = 'none';
                    }
                }, AppConfig.animationDuration);
            }
        });
    }

    // =========================================================================
    // ADD TO CART (AJAX / Form Submission)
    // =========================================================================

    function addToCart(id, type, name, price) {
        const cartItem = {
            id: id,
            type: type,
            name: name,
            price: parseFloat(price),
            quantity: 1,
            addedAt: new Date().toISOString()
        };
        
        const existingIndex = AppState.cart.findIndex(
            item => item.id === id && item.type === type
        );
        
        if (existingIndex !== -1) {
            AppState.cart[existingIndex].quantity += 1;
            showToast(`${name} quantity updated in cart!`, 'info');
        } else {
            AppState.cart.push(cartItem);
            showToast(`${name} added to cart!`, 'success');
        }
        
        saveCart();
        updateCartUI();
        updateCartCount();
        
        if (typeof animateCartButton === 'function') {
            animateCartButton();
        }
    }

    function addToCartAsync(id, type, name, price, quantity = 1) {
        const formData = new FormData();
        formData.append('id', id);
        formData.append('type', type);
        formData.append('name', name);
        formData.append('price', price);
        formData.append('quantity', quantity);
        
        fetch(`${AppConfig.apiBaseUrl}/cart/add`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                addToCart(id, type, name, price);
                showToast(data.message || 'Item added to cart!', 'success');
            } else {
                showToast(data.message || 'Failed to add item', 'error');
            }
        })
        .catch(error => {
            console.error('Add to cart error:', error);
            addToCart(id, type, name, price);
        });
    }

    function initAddToCartButtons() {
        document.addEventListener('click', (e) => {
            const addBtn = e.target.closest('.add-to-cart, .btn-add-cart');
            
            if (addBtn) {
                e.preventDefault();
                
                const id = addBtn.dataset.id;
                const type = addBtn.dataset.type;
                const name = addBtn.dataset.name;
                const price = addBtn.dataset.price;
                
                if (addBtn.dataset.ajax === 'true') {
                    addToCartAsync(id, type, name, price);
                } else {
                    addToCart(id, type, name, price);
                }
            }
        });
    }

    // =========================================================================
    // CART MANAGEMENT
    // =========================================================================

    function removeFromCart(id, type) {
        const index = AppState.cart.findIndex(
            item => item.id === id && item.type === type
        );
        
        if (index !== -1) {
            const item = AppState.cart[index];
            AppState.cart.splice(index, 1);
            
            saveCart();
            updateCartUI();
            updateCartCount();
            
            showToast(`${item.name} removed from cart`, 'info');
        }
    }

    function updateCartQuantity(id, type, change) {
        const item = AppState.cart.find(i => i.id === id && i.type === type);
        
        if (item) {
            item.quantity += change;
            
            if (item.quantity <= 0) {
                removeFromCart(id, type);
            } else {
                saveCart();
                updateCartUI();
                updateCartCount();
            }
        }
    }

    function clearCart() {
        AppState.cart = [];
        saveCart();
        updateCartUI();
        updateCartCount();
        showToast('Cart cleared successfully', 'info');
    }

    function updateCart() {
        saveCart();
        updateCartUI();
        updateCartCount();
    }

    function saveCart() {
        try {
            localStorage.setItem(AppConfig.cartStorageKey, JSON.stringify(AppState.cart));
        } catch (e) {
            console.error('Failed to save cart:', e);
        }
    }

    function updateCartUI() {
        const cartContainer = document.querySelector('.cart-items, .cart-container');
        
        if (!cartContainer) return;
        
        if (AppState.cart.length === 0) {
            cartContainer.innerHTML = `
                <div class="cart-empty">
                    <svg viewBox="0 0 24 24" width="64" height="64" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                    </svg>
                    <p>Your cart is empty</p>
                    <a href="/destinations" class="btn btn-primary">Explore Destinations</a>
                </div>
            `;
            return;
        }
        
        let cartHTML = '';
        
        AppState.cart.forEach(item => {
            cartHTML += renderCartItem(item);
        });
        
        cartHTML += renderCartSummary();
        
        cartContainer.innerHTML = cartHTML;
        
        attachCartEventListeners();
    }

    function renderCartItem(item) {
        const itemTotal = (item.price * item.quantity).toFixed(2);
        
        return `
            <div class="cart-item" data-id="${item.id}" data-type="${item.type}">
                <div class="cart-item-image">
                    <img src="/assets/images/${item.type}-${item.id}.jpg" 
                         alt="${item.name}" 
                         onerror="this.src='/assets/images/placeholder.jpg'">
                </div>
                <div class="cart-item-details">
                    <h4 class="cart-item-name">${item.name}</h4>
                    <p class="cart-item-type">${capitalizeFirst(item.type)}</p>
                    <p class="cart-item-price">${item.price.toFixed(2)} MAD</p>
                </div>
                <div class="cart-item-quantity">
                    <button class="qty-btn qty-decrease" data-id="${item.id}" data-type="${item.type}">-</button>
                    <span class="qty-value">${item.quantity}</span>
                    <button class="qty-btn qty-increase" data-id="${item.id}" data-type="${item.type}">+</button>
                </div>
                <div class="cart-item-total">
                    <span>${itemTotal} MAD</span>
                </div>
                <button class="cart-item-remove" data-id="${item.id}" data-type="${item.type}">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/>
                    </svg>
                </button>
            </div>
        `;
    }

    function renderCartSummary() {
        const subtotal = getCartTotal();
        const tax = subtotal * 0.1;
        const total = subtotal + tax;
        
        return `
            <div class="cart-summary">
                <div class="cart-summary-row">
                    <span>Subtotal</span>
                    <span>${subtotal.toFixed(2)} MAD</span>
                </div>
                <div class="cart-summary-row">
                    <span>Tax (10%)</span>
                    <span>${tax.toFixed(2)} MAD</span>
                </div>
                <div class="cart-summary-row cart-total">
                    <span>Total</span>
                    <span>${total.toFixed(2)} MAD</span>
                </div>
                <div class="cart-actions">
                    <button class="btn btn-secondary" onclick="clearCart()">Clear Cart</button>
                    <button class="btn btn-primary" onclick="proceedToCheckout()">Checkout</button>
                </div>
            </div>
        `;
    }

    function attachCartEventListeners() {
        const decreaseBtns = document.querySelectorAll('.qty-decrease');
        const increaseBtns = document.querySelectorAll('.qty-increase');
        const removeBtns = document.querySelectorAll('.cart-item-remove');
        
        decreaseBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const type = btn.dataset.type;
                updateCartQuantity(id, type, -1);
            });
        });
        
        increaseBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const type = btn.dataset.type;
                updateCartQuantity(id, type, 1);
            });
        });
        
        removeBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const type = btn.dataset.type;
                removeFromCart(id, type);
            });
        });
    }

    function getCartTotal() {
        return AppState.cart.reduce((total, item) => {
            return total + (item.price * item.quantity);
        }, 0);
    }

    function updateCartCount() {
        const cartCountElements = document.querySelectorAll('.cart-count, .header-cart-count');
        const totalItems = AppState.cart.reduce((sum, item) => sum + item.quantity, 0);
        
        cartCountElements.forEach(el => {
            el.textContent = totalItems;
            el.style.display = totalItems > 0 ? 'inline-block' : 'none';
        });
        
        const cartBadge = document.querySelector('.cart-badge');
        if (cartBadge) {
            cartBadge.textContent = totalItems;
            cartBadge.classList.toggle('hidden', totalItems === 0);
        }
    }

    // =========================================================================
    // BUDGET CALCULATOR
    // =========================================================================

    function initBudgetCalculator() {
        const budgetForm = document.getElementById('budget-form');
        
        if (!budgetForm) return;
        
        const totalInput = document.getElementById('budget-total');
        const sliders = document.querySelectorAll('.budget-slider');
        
        if (totalInput) {
            totalInput.addEventListener('input', (e) => {
                AppState.budget.total = parseFloat(e.target.value) || 0;
                updateBudgetAllocation();
            });
        }
        
        sliders.forEach(slider => {
            slider.addEventListener('input', (e) => {
                const category = e.target.dataset.category;
                const value = parseInt(e.target.value);
                
                AppState.budget.allocation[category] = value;
                updateBudgetAllocation();
            });
        });
        
        updateBudgetAllocation();
    }

    function updateBudgetAllocation() {
        const total = AppState.budget.total;
        const allocation = AppState.budget.allocation;
        
        const amounts = {
            transport: (total * allocation.transport / 100).toFixed(0),
            accommodation: (total * allocation.accommodation / 100).toFixed(0),
            food: (total * allocation.food / 100).toFixed(0),
            activities: (total * allocation.activities / 100).toFixed(0),
            shopping: (total * allocation.shopping / 100).toFixed(0)
        };
        
        updateBudgetDisplays(amounts);
        updateBudgetChart(amounts, total);
    }

    function updateBudgetDisplays(amounts) {
        Object.keys(amounts).forEach(category => {
            const display = document.querySelector(`.budget-amount-${category}`);
            if (display) {
                display.textContent = `${amounts[category]} MAD`;
            }
            
            const slider = document.querySelector(`.budget-slider[data-category="${category}"]`);
            if (slider) {
                const valueDisplay = slider.parentElement.querySelector('.slider-value');
                if (valueDisplay) {
                    valueDisplay.textContent = `${slider.value}%`;
                }
            }
        });
    }

    function updateBudgetChart(amounts, total) {
        const chartContainer = document.querySelector('.budget-chart');
        
        if (!chartContainer) return;
        
        const percentage = (amount) => total > 0 ? (amount / total * 100).toFixed(1) : 0;
        
        let chartHTML = '<div class="budget-bar-container">';
        
        const colors = {
            transport: '#3498db',
            accommodation: '#e74c3c',
            food: '#2ecc71',
            activities: '#9b59b6',
            shopping: '#f39c12'
        };
        
        Object.keys(amounts).forEach(category => {
            const pct = percentage(amounts[category]);
            chartHTML += `
                <div class="budget-bar-segment" 
                     style="width: ${pct}%; background-color: ${colors[category]}"
                     title="${capitalizeFirst(category)}: ${amounts[category]} MAD (${pct}%)">
                </div>
            `;
        });
        
        chartHTML += '</div>';
        
        const existingChart = chartContainer.querySelector('.budget-bar-container');
        if (existingChart) {
            existingChart.remove();
        }
        chartContainer.insertAdjacentHTML('beforeend', chartHTML);
    }

    function generatePlan() {
        const total = AppState.budget.total;
        const allocation = AppState.budget.allocation;
        
        const plan = {
            total: total,
            breakdown: {
                transport: {
                    amount: Math.round(total * allocation.transport / 100),
                    percentage: allocation.transport,
                    recommendations: getTransportRecommendations()
                },
                accommodation: {
                    amount: Math.round(total * allocation.accommodation / 100),
                    percentage: allocation.accommodation,
                    recommendations: getAccommodationRecommendations()
                },
                food: {
                    amount: Math.round(total * allocation.food / 100),
                    percentage: allocation.food,
                    recommendations: getFoodRecommendations()
                },
                activities: {
                    amount: Math.round(total * allocation.activities / 100),
                    percentage: allocation.activities,
                    recommendations: getActivityRecommendations()
                },
                shopping: {
                    amount: Math.round(total * allocation.shopping / 100),
                    percentage: allocation.shopping,
                    recommendations: getShoppingRecommendations()
                }
            }
        };
        
        displayGeneratedPlan(plan);
        
        saveTravelPlan(plan);
        
        showToast('Travel plan generated successfully!', 'success');
        
        return plan;
    }

    function getTransportRecommendations() {
        return [
            'Consider flights for long distances (6-8 hours)',
            'Train is a comfortable option between major cities',
            'CTM buses offer reliable inter-city transport',
            'Grand taxis for shared rides in rural areas'
        ];
    }

    function getAccommodationRecommendations() {
        return [
            'Riads in medinas offer authentic Moroccan experience',
            'Hotels in modern areas for better amenities',
            'Consider hostels for budget travel',
            'Desert camps for unique overnight experiences'
        ];
    }

    function getFoodRecommendations() {
        return [
            'Try local tagines and couscous',
            'Visit food markets for budget-friendly meals',
            'Restaurant prices vary by location',
            'Street food is delicious and affordable'
        ];
    }

    function getActivityRecommendations() {
        return [
            'Book guided tours for historical sites',
            'Hammams provide authentic spa experience',
            'Desert excursions worth the investment',
            'Free walking tours available in major cities'
        ];
    }

    function getShoppingRecommendations() {
        return [
            'Bargaining is expected in souks',
            'Marrakech offers best deals',
            'Crafts make great souvenirs',
            'Leather goods and spices are popular'
        ];
    }

    function displayGeneratedPlan(plan) {
        const planContainer = document.getElementById('generated-plan');
        
        if (!planContainer) return;
        
        let planHTML = `
            <div class="travel-plan">
                <h3>Your ${plan.total} MAD Travel Plan</h3>
                <div class="plan-breakdown">
        `;
        
        Object.keys(plan.breakdown).forEach(category => {
            const item = plan.breakdown[category];
            planHTML += `
                <div class="plan-category">
                    <h4>${capitalizeFirst(category)}</h4>
                    <p class="plan-amount">${item.amount} MAD (${item.percentage}%)</p>
                    <ul class="plan-recommendations">
                        ${item.recommendations.map(r => `<li>${r}</li>`).join('')}
                    </ul>
                </div>
            `;
        });
        
        planHTML += '</div></div>';
        
        planContainer.innerHTML = planHTML;
        planContainer.scrollIntoView({ behavior: 'smooth' });
    }

    function saveTravelPlan(plan) {
        try {
            const plans = JSON.parse(localStorage.getItem('travel_plans') || '[]');
            plans.push({
                ...plan,
                createdAt: new Date().toISOString()
            });
            localStorage.setItem('travel_plans', JSON.stringify(plans));
        } catch (e) {
            console.error('Failed to save plan:', e);
        }
    }

    function initGeneratePlanButton() {
        const generateBtn = document.getElementById('generate-plan');
        
        if (generateBtn) {
            generateBtn.addEventListener('click', generatePlan);
        }
    }

    // =========================================================================
    // MODAL MANAGEMENT
    // =========================================================================

    function showModal(type, id = null) {
        const modal = document.querySelector(`.modal-${type}`);
        
        if (!modal) {
            console.warn(`Modal type "${type}" not found`);
            return;
        }
        
        AppState.activeModal = type;
        
        modal.classList.add('active');
        document.body.classList.add('modal-open');
        
        const focusable = modal.querySelector('input, button, select, textarea');
        if (focusable) {
            setTimeout(() => focusable.focus(), 100);
        }
        
        if (id) {
            loadModalData(type, id);
        }
        
        const closeBtn = modal.querySelector('.modal-close, .close-modal');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => closeModal(type));
        }
        
        const overlay = modal.querySelector('.modal-overlay');
        if (overlay) {
            overlay.addEventListener('click', () => closeModal(type));
        }
    }

    function closeModal(type) {
        const modal = document.querySelector(`.modal-${type}`);
        
        if (!modal) return;
        
        modal.classList.remove('active');
        document.body.classList.remove('modal-open');
        AppState.activeModal = null;
        
        const activeElement = document.activeElement;
        if (activeElement) {
            activeElement.blur();
        }
    }

    function editItem(type, id) {
        showModal('edit', id);
        
        loadItemForEdit(type, id);
    }

    function loadModalData(type, id) {
        const dataContainer = document.querySelector(`#modal-data-${type}`);
        
        if (!dataContainer) return;
        
        fetch(`${AppConfig.apiBaseUrl}/${type}/${id}`)
            .then(response => response.json())
            .then(data => {
                populateModalFields(type, data);
            })
            .catch(error => {
                console.error('Failed to load modal data:', error);
            });
    }

    function populateModalFields(type, data) {
        Object.keys(data).forEach(key => {
            const field = document.querySelector(`#edit-${key}, #modal-${key}`);
            if (field) {
                if (field.type === 'checkbox') {
                    field.checked = data[key];
                } else {
                    field.value = data[key];
                }
            }
        });
    }

    function loadItemForEdit(type, id) {
        const editForm = document.querySelector(`#edit-${type}-form`);
        
        if (!editForm) return;
        
        fetch(`${AppConfig.apiBaseUrl}/${type}/${id}`)
            .then(response => response.json())
            .then(data => {
                const formData = new FormData(editForm);
                
                Object.keys(data).forEach(key => {
                    const input = editForm.querySelector(`[name="${key}"]`);
                    if (input) {
                        input.value = data[key];
                    }
                });
                
                const idInput = editForm.querySelector('[name="id"]');
                if (idInput) {
                    idInput.value = id;
                }
            })
            .catch(error => {
                console.error('Failed to load item for edit:', error);
                showToast('Failed to load item data', 'error');
            });
    }

    function initModalTriggers() {
        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('[data-modal], [data-toggle="modal"]');
            
            if (trigger) {
                e.preventDefault();
                
                const type = trigger.dataset.modal || trigger.dataset.toggle;
                const id = trigger.dataset.id;
                
                showModal(type, id);
            }
        });
        
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && AppState.activeModal) {
                closeModal(AppState.activeModal);
            }
        });
    }

    // =========================================================================
    // FORM VALIDATION
    // =========================================================================

    function initFormValidation() {
        const forms = document.querySelectorAll('form[data-validate]');
        
        forms.forEach(form => {
            form.addEventListener('submit', (e) => {
                if (!validateForm(form)) {
                    e.preventDefault();
                    showToast('Please fix the errors in the form', 'error');
                }
            });
            
            const inputs = form.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                input.addEventListener('blur', () => validateField(input));
                input.addEventListener('input', () => {
                    if (input.classList.contains('error')) {
                        validateField(input);
                    }
                });
            });
        });
        
        initInlineValidation();
    }

    function validateForm(form) {
        let isValid = true;
        const inputs = form.querySelectorAll('input, select, textarea, [required]');
        
        inputs.forEach(input => {
            if (!validateField(input)) {
                isValid = false;
            }
        });
        
        return isValid;
    }

    function validateField(input) {
        const value = input.value.trim();
        const type = input.type;
        const required = input.hasAttribute('required');
        const minLength = input.dataset.minLength;
        const maxLength = input.dataset.maxLength;
        const pattern = input.dataset.pattern;
        const email = input.dataset.validate === 'email';
        const phone = input.dataset.validate === 'phone';
        const number = input.dataset.validate === 'number';
        
        let isValid = true;
        let errorMessage = '';
        
        if (required && !value) {
            isValid = false;
            errorMessage = 'This field is required';
        } else if (value) {
            if (minLength && value.length < parseInt(minLength)) {
                isValid = false;
                errorMessage = `Minimum ${minLength} characters required`;
            }
            
            if (maxLength && value.length > parseInt(maxLength)) {
                isValid = false;
                errorMessage = `Maximum ${maxLength} characters allowed`;
            }
            
            if (email && !isValidEmail(value)) {
                isValid = false;
                errorMessage = 'Please enter a valid email address';
            }
            
            if (phone && !isValidPhone(value)) {
                isValid = false;
                errorMessage = 'Please enter a valid phone number';
            }
            
            if (number && isNaN(parseFloat(value))) {
                isValid = false;
                errorMessage = 'Please enter a valid number';
            }
            
            if (pattern && !new RegExp(pattern).test(value)) {
                isValid = false;
                errorMessage = 'Invalid format';
            }
        }
        
        setFieldValidationState(input, isValid, errorMessage);
        
        return isValid;
    }

    function setFieldValidationState(input, isValid, message) {
        const formGroup = input.closest('.form-group, .field');
        
        if (!formGroup) return;
        
        const errorDisplay = formGroup.querySelector('.error-message, .help-block');
        
        if (isValid) {
            input.classList.remove('error');
            input.classList.add('valid');
            if (errorDisplay) {
                errorDisplay.textContent = '';
                errorDisplay.style.display = 'none';
            }
        } else {
            input.classList.remove('valid');
            input.classList.add('error');
            if (errorDisplay) {
                errorDisplay.textContent = message;
                errorDisplay.style.display = 'block';
            } else {
                const newError = document.createElement('div');
                newError.className = 'error-message';
                newError.textContent = message;
                formGroup.appendChild(newError);
            }
        }
    }

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function isValidPhone(phone) {
        const phoneRegex = /^[\d\s\-\+\(\)]{8,20}$/;
        return phoneRegex.test(phone);
    }

    function initInlineValidation() {
        const inlineForms = document.querySelectorAll('.inline-validate input');
        
        inlineForms.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value) {
                    validateField(this);
                }
            });
        });
    }

    function showFieldError(input, message) {
        const formGroup = input.closest('.form-group');
        if (!formGroup) return;
        
        let errorEl = formGroup.querySelector('.field-error');
        
        if (!errorEl) {
            errorEl = document.createElement('div');
            errorEl.className = 'field-error';
            formGroup.appendChild(errorEl);
        }
        
        errorEl.textContent = message;
        input.classList.add('has-error');
    }

    function clearFieldError(input) {
        const formGroup = input.closest('.form-group');
        if (!formGroup) return;
        
        const errorEl = formGroup.querySelector('.field-error');
        if (errorEl) {
            errorEl.textContent = '';
        }
        
        input.classList.remove('has-error');
    }

    // =========================================================================
    // SMOOTH SCROLL
    // =========================================================================

    function initSmoothScroll() {
        const links = document.querySelectorAll('a[href^="#"], a[href^="/#"]');
        
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                
                if (href === '#' || href === '/#') return;
                
                const targetId = href.replace(/^#/, '').replace(/^\/+/, '');
                
                if (!targetId) return;
                
                const target = document.getElementById(targetId);
                
                if (target) {
                    e.preventDefault();
                    
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - AppConfig.scrollOffset;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                    
                    history.pushState(null, null, href);
                    
                    target.focus({ preventScroll: true });
                }
            });
        });
        
        initScrollToTop();
    }

    function initScrollToTop() {
        const scrollBtn = document.querySelector('.scroll-to-top, .back-to-top');
        
        if (!scrollBtn) return;
        
        window.addEventListener('scroll', debounce(() => {
            if (window.pageYOffset > 300) {
                scrollBtn.classList.add('visible');
            } else {
                scrollBtn.classList.remove('visible');
            }
        }, 100), { passive: true });
        
        scrollBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // =========================================================================
    // LAZY LOADING IMAGES
    // =========================================================================

    function initLazyLoad() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        loadImage(img);
                        observer.unobserve(img);
                    }
                });
            }, {
                rootMargin: AppConfig.lazyLoadThreshold
            });
            
            const lazyImages = document.querySelectorAll('img[data-src], img.lazy');
            lazyImages.forEach(img => imageObserver.observe(img));
            
            const lazyBackgrounds = document.querySelectorAll('[data-bg]');
            lazyBackgrounds.forEach(el => {
                imageObserver.observe(el);
                if (isInViewport(el)) {
                    loadBackground(el);
                }
            });
        } else {
            loadAllImages();
        }
    }

    function loadImage(img) {
        const src = img.dataset.src || img.dataset.srcset;
        
        if (!src) return;
        
        if (img.dataset.srcset) {
            img.srcset = src;
        } else {
            img.src = src;
        }
        
        img.classList.add('loaded');
        img.classList.remove('lazy');
        
        if (img.dataset.bg) {
            img.style.backgroundImage = `url(${src})`;
        }
    }

    function loadBackground(el) {
        const bg = el.dataset.bg;
        
        if (bg) {
            el.style.backgroundImage = `url(${bg})`;
            el.classList.add('bg-loaded');
        }
    }

    function isInViewport(el) {
        const rect = el.getBoundingClientRect();
        return (
            rect.top < window.innerHeight + parseInt(AppConfig.lazyLoadThreshold) &&
            rect.bottom > 0
        );
    }

    function loadAllImages() {
        const lazyImages = document.querySelectorAll('img[data-src]');
        
        lazyImages.forEach(img => {
            img.src = img.dataset.src;
            img.classList.add('loaded');
        });
    }

    // =========================================================================
    // STICKY HEADER ON SCROLL
    // =========================================================================

    function initStickyHeader() {
        const header = document.querySelector('.header, .site-header, .navbar');
        
        if (!header) return;
        
        let lastScroll = 0;
        const scrollThreshold = 100;
        
        window.addEventListener('scroll', debounce(() => {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > scrollThreshold) {
                header.classList.add('sticky', 'scrolled');
            } else {
                header.classList.remove('sticky', 'scrolled');
            }
            
            if (currentScroll > lastScroll && currentScroll > 200) {
                header.classList.add('hidden');
            } else {
                header.classList.remove('hidden');
            }
            
            lastScroll = currentScroll;
            AppState.scrollPosition = currentScroll;
        }, AppConfig.debounceDelay), { passive: true });
        
        checkHeaderState();
    }

    function checkHeaderState() {
        const header = document.querySelector('.header, .site-header, .navbar');
        
        if (!header) return;
        
        if (window.pageYOffset > 100) {
            header.classList.add('scrolled');
        }
    }

    function addStickyStyles() {
        const style = document.createElement('style');
        style.textContent = `
            .header.sticky, .site-header.sticky, .navbar.sticky {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                z-index: 1000;
                transition: transform 0.3s ease, background-color 0.3s ease, box-shadow 0.3s ease;
            }
            .header.sticky.scrolled, .site-header.sticky.scrolled, .navbar.sticky.scrolled {
                background-color: rgba(255, 255, 255, 0.98);
                box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            }
            .header.hidden, .site-header.hidden, .navbar.hidden {
                transform: translateY(-100%);
            }
            body.menu-open {
                overflow: hidden;
            }
        `;
        document.head.appendChild(style);
    }

    // =========================================================================
    // PRICE SLIDER FOR FILTERS
    // =========================================================================

    function initPriceSlider() {
        const sliderContainers = document.querySelectorAll('.price-filter, .price-slider-container');
        
        sliderContainers.forEach(container => {
            const minInput = container.querySelector('.price-min');
            const maxInput = container.querySelector('.price-max');
            const rangeInput = container.querySelector('.price-range');
            const displayMin = container.querySelector('.display-min');
            const displayMax = container.querySelector('.display-max');
            
            if (!rangeInput || !minInput || !maxInput) return;
            
            const min = parseInt(rangeInput.min) || 0;
            const max = parseInt(rangeInput.max) || 10000;
            const value = parseInt(rangeInput.value) || max / 2;
            
            if (displayMin) displayMin.textContent = `${min} MAD`;
            if (displayMax) displayMax.textContent = `${max} MAD`;
            
            rangeInput.addEventListener('input', function() {
                const val = parseInt(this.value);
                
                if (minInput) minInput.value = min;
                if (maxInput) maxInput.value = val;
                
                if (displayMax) displayMax.textContent = `${val} MAD`;
                
                AppState.filters.priceMax = val;
                
                filterByPrice();
            });
            
            if (minInput) {
                minInput.addEventListener('input', function() {
                    AppState.filters.priceMin = parseInt(this.value) || 0;
                    filterByPrice();
                });
            }
            
            if (maxInput) {
                maxInput.addEventListener('input', function() {
                    AppState.filters.priceMax = parseInt(this.value) || max;
                    filterByPrice();
                });
            }
        });
        
        initDualRangeSlider();
    }

    function initDualRangeSlider() {
        const dualSliders = document.querySelectorAll('.dual-range-slider');
        
        dualSliders.forEach(slider => {
            const minRange = slider.querySelector('.range-min');
            const maxRange = slider.querySelector('.range-max');
            const track = slider.querySelector('.range-track');
            
            if (!minRange || !maxRange) return;
            
            const min = parseInt(minRange.min) || 0;
            const max = parseInt(minRange.max) || 10000;
            
            function updateTrack() {
                const minVal = parseInt(minRange.value);
                const maxVal = parseInt(maxRange.value);
                
                const minPercent = ((minVal - min) / (max - min)) * 100;
                const maxPercent = ((maxVal - min) / (max - min)) * 100;
                
                if (track) {
                    track.style.left = `${minPercent}%`;
                    track.style.width = `${maxPercent - minPercent}%`;
                }
            }
            
            minRange.addEventListener('input', () => {
                if (parseInt(minRange.value) > parseInt(maxRange.value)) {
                    minRange.value = maxRange.value;
                }
                updateTrack();
                filterByPrice();
            });
            
            maxRange.addEventListener('input', () => {
                if (parseInt(maxRange.value) < parseInt(minRange.value)) {
                    maxRange.value = minRange.value;
                }
                updateTrack();
                filterByPrice();
            });
            
            updateTrack();
        });
    }

    function filterByPrice() {
        const min = AppState.filters.priceMin;
        const max = AppState.filters.priceMax;
        
        const filterableItems = document.querySelectorAll('[data-price], .filter-price');
        
        filterableItems.forEach(item => {
            const price = parseFloat(item.dataset.price);
            
            if (price >= min && price <= max) {
                item.style.display = '';
                item.classList.add('visible');
            } else {
                item.classList.remove('visible');
                setTimeout(() => {
                    if (!item.classList.contains('visible')) {
                        item.style.display = 'none';
                    }
                }, AppConfig.animationDuration);
            }
        });
        
        updateFilterCount();
    }

    function updateFilterCount() {
        const visibleItems = document.querySelectorAll('[data-price].visible, .filter-price.visible');
        const countElement = document.querySelector('.filter-count, .results-count');
        
        if (countElement) {
            countElement.textContent = `${visibleItems.length} results found`;
        }
    }

    function resetFilters() {
        AppState.filters = {
            priceMin: 0,
            priceMax: 10000,
            category: 'all',
            rating: 0,
            location: 'all'
        };
        
        const inputs = document.querySelectorAll('.filter-input, .filter-select');
        inputs.forEach(input => {
            if (input.type === 'checkbox' || input.type === 'radio') {
                input.checked = input.value === 'all' || input.value === '';
            } else {
                input.value = '';
            }
        });
        
        const items = document.querySelectorAll('[data-price], .filter-price');
        items.forEach(item => {
            item.style.display = '';
            item.classList.add('visible');
        });
        
        showToast('Filters reset', 'info');
    }

    function initFilterReset() {
        const resetBtn = document.querySelector('.reset-filters, .clear-filters');
        
        if (resetBtn) {
            resetBtn.addEventListener('click', resetFilters);
        }
    }

    // =========================================================================
    // UTILITY FUNCTIONS
    // =========================================================================

    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    function throttle(func, limit) {
        let inThrottle;
        return function(...args) {
            if (!inThrottle) {
                func.apply(this, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }

    function capitalizeFirst(str) {
        if (!str) return '';
        return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
    }

    function formatCurrency(amount, currency = 'MAD') {
        return `${parseFloat(amount).toFixed(2)} ${currency}`;
    }

    function formatDate(date) {
        const d = new Date(date);
        return d.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    }

    function getQueryParams() {
        const params = {};
        const searchParams = new URLSearchParams(window.location.search);
        
        for (const [key, value] of searchParams) {
            params[key] = value;
        }
        
        return params;
    }

    function setQueryParams(params) {
        const url = new URL(window.location);
        
        Object.keys(params).forEach(key => {
            if (params[key] === null || params[key] === undefined) {
                url.searchParams.delete(key);
            } else {
                url.searchParams.set(key, params[key]);
            }
        });
        
        window.history.pushState({}, '', url);
    }

    // =========================================================================
    // BOOKING & RESERVATION FUNCTIONS
    // =========================================================================

    function initBookingForms() {
        const bookingForms = document.querySelectorAll('.booking-form, .reserve-form');
        
        bookingForms.forEach(form => {
            form.addEventListener('submit', handleBookingSubmit);
        });
    }

    function handleBookingSubmit(e) {
        e.preventDefault();
        
        const form = e.target;
        const submitBtn = form.querySelector('button[type="submit"]');
        
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Processing...';
        }
        
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());
        
        fetch(`${AppConfig.apiBaseUrl}/booking`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                showToast(result.message || 'Booking confirmed!', 'success');
                form.reset();
                
                if (result.booking_id) {
                    window.location.href = `/booking/confirmation?id=${result.booking_id}`;
                }
            } else {
                showToast(result.message || 'Booking failed', 'error');
            }
        })
        .catch(error => {
            console.error('Booking error:', error);
            showToast('An error occurred. Please try again.', 'error');
        })
        .finally(() => {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Book Now';
            }
        });
    }

    // =========================================================================
    // SEARCH FUNCTIONALITY
    // =========================================================================

    function initSearch() {
        const searchInputs = document.querySelectorAll('.search-input, #search');
        
        searchInputs.forEach(input => {
            const debouncedSearch = debounce((query) => {
                performSearch(query);
            }, 300);
            
            input.addEventListener('input', (e) => {
                debouncedSearch(e.target.value);
            });
            
            const searchForm = input.closest('.search-form');
            if (searchForm) {
                searchForm.addEventListener('submit', (e) => {
                    e.preventDefault();
                    performSearch(input.value);
                });
            }
        });
        
        initSearchFilters();
    }

    function performSearch(query) {
        if (!query || query.length < 2) {
            clearSearchResults();
            return;
        }
        
        const searchResults = document.querySelector('.search-results');
        
        if (!searchResults) return;
        
        searchResults.classList.add('loading');
        
        fetch(`${AppConfig.apiBaseUrl}/search?q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                displaySearchResults(data);
            })
            .catch(error => {
                console.error('Search error:', error);
            })
            .finally(() => {
                searchResults.classList.remove('loading');
            });
    }

    function displaySearchResults(results) {
        const container = document.querySelector('.search-results');
        
        if (!container) return;
        
        if (results.length === 0) {
            container.innerHTML = '<p class="no-results">No results found</p>';
            return;
        }
        
        let html = '<div class="search-results-list">';
        
        results.forEach(item => {
            html += `
                <a href="/${item.type}/${item.id}" class="search-result-item">
                    <img src="${item.image || '/assets/images/placeholder.jpg'}" alt="${item.name}">
                    <div class="result-info">
                        <h4>${item.name}</h4>
                        <p>${item.type} - ${item.price} MAD</p>
                    </div>
                </a>
            `;
        });
        
        html += '</div>';
        
        container.innerHTML = html;
    }

    function clearSearchResults() {
        const container = document.querySelector('.search-results');
        if (container) {
            container.innerHTML = '';
        }
    }

    function initSearchFilters() {
        const filterBtns = document.querySelectorAll('.search-filter-btn');
        
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const filter = btn.dataset.filter;
                
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                applySearchFilter(filter);
            });
        });
    }

    function applySearchFilter(filter) {
        const items = document.querySelectorAll('.search-result-item');
        
        items.forEach(item => {
            const type = item.dataset.type;
            
            if (filter === 'all' || type === filter) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    }

    // =========================================================================
    // DATE PICKER & BOOKING CALENDAR
    // =========================================================================

    function initDatePicker() {
        const dateInputs = document.querySelectorAll('input[type="date"], .date-picker input');
        
        dateInputs.forEach(input => {
            input.addEventListener('change', handleDateChange);
        });
        
        initBookingCalendar();
    }

    function handleDateChange(e) {
        const input = e.target;
        const date = new Date(input.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (date < today) {
            showToast('Please select a future date', 'warning');
            input.value = '';
            return;
        }
        
        checkAvailability(input.value);
    }

    function checkAvailability(date) {
        const availabilityEl = document.querySelector('.availability-status');
        
        if (!availabilityEl) return;
        
        availabilityEl.classList.add('loading');
        
        fetch(`${AppConfig.apiBaseUrl}/availability?date=${date}`)
            .then(response => response.json())
            .then(data => {
                if (data.available) {
                    availabilityEl.innerHTML = '<span class="available">Available</span>';
                } else {
                    availabilityEl.innerHTML = '<span class="unavailable">Not Available</span>';
                }
            })
            .catch(error => {
                console.error('Availability check failed:', error);
            })
            .finally(() => {
                availabilityEl.classList.remove('loading');
            });
    }

    function initBookingCalendar() {
        const calendars = document.querySelectorAll('.booking-calendar, .calendar-picker');
        
        calendars.forEach(calendar => {
            generateCalendar(calendar);
        });
    }

    function generateCalendar(container) {
        const today = new Date();
        const year = today.getFullYear();
        const month = today.getMonth();
        
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const firstDay = new Date(year, month, 1).getDay();
        
        let calendarHTML = `
            <div class="calendar-header">
                <button class="cal-prev">&lt;</button>
                <span class="cal-month">${new Date(year, month).toLocaleDateString('en-US', { month: 'long', year: 'numeric' })}</span>
                <button class="cal-next">&gt;</button>
            </div>
            <div class="calendar-grid">
                <div class="cal-day-names">
                    <span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
                </div>
                <div class="cal-days">
        `;
        
        for (let i = 0; i < firstDay; i++) {
            calendarHTML += '<span class="cal-day empty"></span>';
        }
        
        for (let day = 1; day <= daysInMonth; day++) {
            const date = new Date(year, month, day);
            const isPast = date < today;
            const isToday = date.toDateString() === today.toDateString();
            
            calendarHTML += `
                <button class="cal-day ${isPast ? 'disabled' : ''} ${isToday ? 'today' : ''}" 
                        data-date="${year}-${month + 1}-${day}"
                        ${isPast ? 'disabled' : ''}>
                    ${day}
                </button>
            `;
        }
        
        calendarHTML += '</div></div>';
        
        container.innerHTML = calendarHTML;
        
        const days = container.querySelectorAll('.cal-day:not(.disabled):not(.empty)');
        days.forEach(day => {
            day.addEventListener('click', () => {
                days.forEach(d => d.classList.remove('selected'));
                day.classList.add('selected');
                
                const input = container.querySelector('input');
                if (input) {
                    input.value = day.dataset.date;
                    input.dispatchEvent(new Event('change'));
                }
            });
        });
    }

    // =========================================================================
    // IMAGE GALLERY
    // =========================================================================

    function initGallery() {
        const galleries = document.querySelectorAll('.gallery, .image-gallery');
        
        galleries.forEach(gallery => {
            const items = gallery.querySelectorAll('.gallery-item, .gallery-image');
            
            items.forEach(item => {
                item.addEventListener('click', () => {
                    const imageSrc = item.dataset.full || item.querySelector('img').src;
                    openLightbox(imageSrc);
                });
            });
        });
    }

    function openLightbox(imageSrc) {
        let lightbox = document.querySelector('.lightbox');
        
        if (!lightbox) {
            lightbox = document.createElement('div');
            lightbox.className = 'lightbox';
            lightbox.innerHTML = `
                <div class="lightbox-content">
                    <button class="lightbox-close">&times;</button>
                    <img src="${imageSrc}" alt="Gallery Image">
                </div>
            `;
            document.body.appendChild(lightbox);
            
            lightbox.addEventListener('click', (e) => {
                if (e.target === lightbox || e.target.classList.contains('lightbox-close')) {
                    closeLightbox();
                }
            });
        }
        
        const img = lightbox.querySelector('img');
        img.src = imageSrc;
        
        lightbox.classList.add('active');
        document.body.classList.add('lightbox-open');
    }

    function closeLightbox() {
        const lightbox = document.querySelector('.lightbox');
        
        if (lightbox) {
            lightbox.classList.remove('active');
            document.body.classList.remove('lightbox-open');
        }
    }

    // =========================================================================
    // RATING & REVIEWS
    // =========================================================================

    function initRating() {
        const ratingInputs = document.querySelectorAll('.rating-input, .star-rating input');
        
        ratingInputs.forEach(input => {
            input.addEventListener('change', handleRatingSelect);
        });
        
        const ratingDisplays = document.querySelectorAll('.rating-display, .star-rating-static');
        
        ratingDisplays.forEach(display => {
            const rating = parseFloat(display.dataset.rating) || 0;
            display.innerHTML = generateStars(rating);
        });
    }

    function handleRatingSelect(e) {
        const rating = parseInt(e.target.value);
        const container = e.target.closest('.rating-container');
        
        if (!container) return;
        
        const stars = container.querySelectorAll('.star');
        stars.forEach((star, index) => {
            star.classList.toggle('active', index < rating);
        });
        
        const display = container.querySelector('.rating-value');
        if (display) {
            display.textContent = rating;
        }
    }

    function generateStars(rating) {
        let stars = '';
        const fullStars = Math.floor(rating);
        const hasHalfStar = rating % 1 >= 0.5;
        
        for (let i = 0; i < 5; i++) {
            if (i < fullStars) {
                stars += '<span class="star full">&#9733;</span>';
            } else if (i === fullStars && hasHalfStar) {
                stars += '<span class="star half">&#9733;</span>';
            } else {
                stars += '<span class="star empty">&#9734;</span>';
            }
        }
        
        return stars;
    }

    function initReviewForm() {
        const reviewForm = document.getElementById('review-form');
        
        if (!reviewForm) return;
        
        reviewForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            const formData = new FormData(reviewForm);
            const rating = formData.get('rating');
            
            if (!rating) {
                showToast('Please select a rating', 'warning');
                return;
            }
            
            fetch(`${AppConfig.apiBaseUrl}/reviews`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Review submitted successfully!', 'success');
                    reviewForm.reset();
                } else {
                    showToast(data.message || 'Failed to submit review', 'error');
                }
            })
            .catch(error => {
                console.error('Review submission error:', error);
            });
        });
    }

    // =========================================================================
    // WISHLIST FUNCTIONALITY
    // =========================================================================

    function initWishlist() {
        const wishlistBtns = document.querySelectorAll('.wishlist-btn, .add-to-wishlist');
        
        wishlistBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                toggleWishlist(btn);
            });
        });
    }

    function toggleWishlist(btn) {
        const id = btn.dataset.id;
        const type = btn.dataset.type;
        
        if (!id || !type) return;
        
        const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
        
        const existingIndex = wishlist.findIndex(item => item.id === id && item.type === type);
        
        if (existingIndex !== -1) {
            wishlist.splice(existingIndex, 1);
            btn.classList.remove('active');
            showToast('Removed from wishlist', 'info');
        } else {
            wishlist.push({
                id: id,
                type: type,
                addedAt: new Date().toISOString()
            });
            btn.classList.add('active');
            showToast('Added to wishlist!', 'success');
        }
        
        localStorage.setItem('wishlist', JSON.stringify(wishlist));
        updateWishlistCount();
    }

    function updateWishlistCount() {
        const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
        const countElements = document.querySelectorAll('.wishlist-count');
        
        countElements.forEach(el => {
            el.textContent = wishlist.length;
        });
    }

    // =========================================================================
    // LOAD MORE / PAGINATION
    // =========================================================================

    function initLoadMore() {
        const loadMoreBtns = document.querySelectorAll('.load-more, .btn-load-more');
        
        loadMoreBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                loadMoreItems(btn);
            });
        });
    }

    function loadMoreItems(btn) {
        const container = btn.closest('.items-container');
        const page = parseInt(btn.dataset.page) || 1;
        const type = btn.dataset.type;
        
        btn.disabled = true;
        btn.textContent = 'Loading...';
        
        fetch(`${AppConfig.apiBaseUrl}/${type}?page=${page + 1}`)
            .then(response => response.json())
            .then(data => {
                if (data.items && data.items.length > 0) {
                    appendItems(container, data.items);
                    btn.dataset.page = page + 1;
                    
                    if (!data.hasMore) {
                        btn.style.display = 'none';
                    }
                } else {
                    btn.style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Load more error:', error);
                showToast('Failed to load more items', 'error');
            })
            .finally(() => {
                btn.disabled = false;
                btn.textContent = 'Load More';
            });
    }

    function appendItems(container, items) {
        if (!container) return;
        
        items.forEach(item => {
            const itemEl = createItemElement(item);
            container.appendChild(itemEl);
        });
    }

    function createItemElement(item) {
        const div = document.createElement('div');
        div.className = 'item-card';
        div.dataset.id = item.id;
        
        div.innerHTML = `
            <img src="${item.image || '/assets/images/placeholder.jpg'}" alt="${item.name}">
            <h3>${item.name}</h3>
            <p>${item.description || ''}</p>
            <span class="price">${item.price} MAD</span>
            <button class="btn-add-cart" data-id="${item.id}" data-type="${item.type}" data-name="${item.name}" data-price="${item.price}">Add to Cart</button>
        `;
        
        return div;
    }

    // =========================================================================
    // COUNTRY/REGION SELECTOR (Morocco Specific)
    // =========================================================================

    function initLocationSelector() {
        const selectors = document.querySelectorAll('.location-selector, #region-select');
        
        const moroccoRegions = [
            { value: 'tangier', label: 'Tangier & Northern' },
            { value: 'fes', label: 'Fes & Middle Atlas' },
            { value: 'marrakech', label: 'Marrakech & Haouz' },
            { value: 'essaouira', label: 'Essaouira & Atlantic Coast' },
            { value: 'agadir', label: 'Agadir & Souss-Massa' },
            { value: 'ouarzazate', label: 'Ouarzazate & Sahara' },
            { value: 'meknes', label: 'Meknes & Volubilis' },
            { value: 'casablanca', label: 'Casablanca & Rabat' },
            { value: 'chefchaouen', label: 'Chefchaouen' },
            { value: 'merzouga', label: 'Merzouga & Erg Chebbi' }
        ];
        
        selectors.forEach(select => {
            moroccoRegions.forEach(region => {
                const option = document.createElement('option');
                option.value = region.value;
                option.textContent = region.label;
                select.appendChild(option);
            });
            
            select.addEventListener('change', (e) => {
                filterByLocation(e.target.value);
            });
        });
    }

    function filterByLocation(location) {
        AppState.filters.location = location;
        
        const items = document.querySelectorAll('[data-location]');
        
        items.forEach(item => {
            if (location === 'all' || item.dataset.location === location) {
                item.style.display = '';
                item.classList.add('visible');
            } else {
                item.classList.remove('visible');
                setTimeout(() => {
                    if (!item.classList.contains('visible')) {
                        item.style.display = 'none';
                    }
                }, AppConfig.animationDuration);
            }
        });
        
        updateFilterCount();
    }

    // =========================================================================
    // NEWSLETTER SUBSCRIPTION
    // =========================================================================

    function initNewsletter() {
        const forms = document.querySelectorAll('.newsletter-form, .subscribe-form');
        
        forms.forEach(form => {
            form.addEventListener('submit', handleNewsletterSubmit);
        });
    }

    function handleNewsletterSubmit(e) {
        e.preventDefault();
        
        const form = e.target;
        const email = form.querySelector('input[type="email"]').value;
        
        fetch(`${AppConfig.apiBaseUrl}/newsletter/subscribe`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ email })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Successfully subscribed to newsletter!', 'success');
                form.reset();
            } else {
                showToast(data.message || 'Subscription failed', 'error');
            }
        })
        .catch(error => {
            console.error('Newsletter subscription error:', error);
            showToast('An error occurred. Please try again.', 'error');
        });
    }

    // =========================================================================
    // COOKIE CONSENT
    // =========================================================================

    function initCookieConsent() {
        const consentBanner = document.querySelector('.cookie-consent, .cookie-banner');
        
        if (!consentBanner) return;
        
        const hasConsent = localStorage.getItem('cookie_consent');
        
        if (!hasConsent) {
            consentBanner.classList.add('visible');
        }
        
        const acceptBtn = consentBanner.querySelector('.cookie-accept, .accept-cookies');
        const declineBtn = consentBanner.querySelector('.cookie-decline, .decline-cookies');
        
        if (acceptBtn) {
            acceptBtn.addEventListener('click', () => {
                localStorage.setItem('cookie_consent', 'accepted');
                consentBanner.classList.remove('visible');
                showToast('Cookies accepted', 'info');
            });
        }
        
        if (declineBtn) {
            declineBtn.addEventListener('click', () => {
                localStorage.setItem('cookie_consent', 'declined');
                consentBanner.classList.remove('visible');
            });
        }
    }

    // =========================================================================
    // ACCESSIBILITY FEATURES
    // =========================================================================

    function initAccessibility() {
        initKeyboardNavigation();
        initFocusManagement();
        initSkipLinks();
        initDarkModeToggle();
    }

    function initKeyboardNavigation() {
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Tab') {
                document.body.classList.add('keyboard-nav');
            }
        });
        
        document.addEventListener('mousedown', () => {
            document.body.classList.remove('keyboard-nav');
        });
    }

    function initFocusManagement() {
        const focusableSelectors = 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';
        
        document.addEventListener('focus', (e) => {
            const target = e.target;
            if (target.matches(focusableSelectors)) {
                target.classList.add('focus-visible');
            }
        }, true);
        
        document.addEventListener('blur', (e) => {
            const target = e.target;
            target.classList.remove('focus-visible');
        }, true);
    }

    function initSkipLinks() {
        const skipLink = document.querySelector('.skip-link, .skip-to-content');
        
        if (!skipLink) return;
        
        skipLink.addEventListener('click', (e) => {
            e.preventDefault();
            
            const targetId = skipLink.getAttribute('href').replace('#', '');
            const target = document.getElementById(targetId);
            
            if (target) {
                target.tabIndex = -1;
                target.focus();
                target.scrollIntoView();
            }
        });
    }

    function initDarkModeToggle() {
        const toggle = document.querySelector('.dark-mode-toggle, .theme-toggle');
        
        if (!toggle) return;
        
        const isDark = localStorage.getItem('dark_mode') === 'true';
        
        if (isDark) {
            document.body.classList.add('dark-mode');
        }
        
        toggle.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            const isDarkMode = document.body.classList.contains('dark-mode');
            localStorage.setItem('dark_mode', isDarkMode);
            
            showToast(`Switched to ${isDarkMode ? 'dark' : 'light'} mode`, 'info');
        });
    }

    // =========================================================================
    // PERFORMANCE OPTIMIZATION
    // =========================================================================

    function initPerformance() {
        initImageOptimization();
        initResourceHints();
    }

    function initImageOptimization() {
        const images = document.querySelectorAll('img[data-optimize]');
        
        if ('loading' in HTMLImageElement.prototype) {
            images.forEach(img => {
                img.loading = 'lazy';
            });
        }
    }

    function initResourceHints() {
        const domains = ['fonts.googleapis.com', 'fonts.gstatic.com'];
        
        domains.forEach(domain => {
            const link = document.createElement('link');
            link.rel = 'dns-prefetch';
            link.href = `//${domain}`;
            document.head.appendChild(link);
        });
    }

    // =========================================================================
    // ENHANCED SCROLL REVEAL ANIMATIONS
    // =========================================================================

    function initEnhancedScrollReveal() {
        const revealElements = document.querySelectorAll('.reveal, .reveal-up, .reveal-down, .reveal-left, .reveal-right, .reveal-scale, .reveal-rotate, .reveal-flip');
        
        if (!revealElements.length) return;
        
        const observerOptions = {
            root: null,
            rootMargin: '0px 0px -100px 0px',
            threshold: 0.1
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    const delay = parseInt(element.dataset.delay) || index * 100;
                    
                    setTimeout(() => {
                        element.classList.add('active');
                    }, delay);
                    
                    observer.unobserve(element);
                }
            });
        }, observerOptions);
        
        revealElements.forEach(el => {
            el.style.opacity = '0';
            el.style.transition = 'all 0.8s ease';
            observer.observe(el);
        });
    }

    // =========================================================================
    // COUNTER ANIMATION FOR STATS
    // =========================================================================

    function initCounterAnimation() {
        const counters = document.querySelectorAll('.counter, .stat-number, .count-number');
        
        if (!counters.length) return;
        
        const observerOptions = {
            root: null,
            threshold: 0.5
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const target = parseInt(counter.dataset.target) || 0;
                    const duration = parseInt(counter.dataset.duration) || 2000;
                    const suffix = counter.dataset.suffix || '';
                    const prefix = counter.dataset.prefix || '';
                    
                    animateCounter(counter, target, duration, prefix, suffix);
                    observer.unobserve(counter);
                }
            });
        }, observerOptions);
        
        counters.forEach(counter => observer.observe(counter));
    }

    function animateCounter(element, target, duration, prefix = '', suffix = '') {
        let start = 0;
        const startTime = performance.now();
        
        function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            const easeOut = 1 - Math.pow(1 - progress, 3);
            const current = Math.floor(start + (target - start) * easeOut);
            
            element.textContent = prefix + current.toLocaleString() + suffix;
            
            if (progress < 1) {
                requestAnimationFrame(update);
            } else {
                element.textContent = prefix + target.toLocaleString() + suffix;
            }
        }
        
        requestAnimationFrame(update);
    }

    // =========================================================================
    // HERO ANIMATIONS
    // =========================================================================

    function initHeroAnimations() {
        const heroContent = document.querySelector('.hero-content, .hero-section .content');
        
        if (!heroContent) return;
        
        const children = heroContent.children;
        
        Array.from(children).forEach((child, index) => {
            child.style.opacity = '0';
            child.style.transform = 'translateY(30px)';
            child.style.transition = 'all 0.8s ease';
            
            setTimeout(() => {
                child.style.opacity = '1';
                child.style.transform = 'translateY(0)';
            }, 200 + (index * 150));
        });
        
        const searchForm = document.querySelector('.hero-search-form, .search-form');
        if (searchForm) {
            searchForm.style.opacity = '0';
            searchForm.style.transform = 'translateY(20px)';
            searchForm.style.transition = 'all 0.8s ease 1s';
            
            setTimeout(() => {
                searchForm.style.opacity = '1';
                searchForm.style.transform = 'translateY(0)';
            }, 1000);
        }
    }

    // =========================================================================
    // BUTTON HOVER EFFECTS
    // =========================================================================

    function initButtonAnimations() {
        const buttons = document.querySelectorAll('.btn, .btn-primary, .btn-secondary, .btn-outline, .btn-ghost');
        
        buttons.forEach(btn => {
            btn.addEventListener('mouseenter', (e) => {
                const rect = btn.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                btn.style.setProperty('--mouse-x', `${x}px`);
                btn.style.setProperty('--mouse-y', `${y}px`);
            });
        });
    }

    // =========================================================================
    // CARD HOVER ANIMATIONS
    // =========================================================================

    function initCardAnimations() {
        const cards = document.querySelectorAll('.card, .destination-card, .hotel-card, .restaurant-card, .activity-card, .transport-card, .offer-card');
        
        cards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-8px)';
            });
            
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0)';
            });
        });
    }

    // =========================================================================
    // ENHANCED PARALLAX
    // =========================================================================

    function initEnhancedParallax() {
        const parallaxElements = document.querySelectorAll('[data-parallax-speed]');
        
        if (!parallaxElements.length) return;
        
        let ticking = false;
        
        function updateParallax() {
            const scrollY = window.pageYOffset;
            
            parallaxElements.forEach(el => {
                const speed = parseFloat(el.dataset.parallaxSpeed) || 0.5;
                const yPos = scrollY * speed;
                
                el.style.transform = `translateY(${yPos}px)`;
            });
            
            ticking = false;
        }
        
        window.addEventListener('scroll', () => {
            if (!ticking) {
                requestAnimationFrame(updateParallax);
                ticking = true;
            }
        }, { passive: true });
    }

    // =========================================================================
    // TYPEWRITER EFFECT
    // =========================================================================

    function initTypewriter() {
        const typewriterElements = document.querySelectorAll('.typewriter, [data-typewriter]');
        
        typewriterElements.forEach(element => {
            const text = element.dataset.text || element.textContent;
            const speed = parseInt(element.dataset.speed) || 50;
            const deleteSpeed = parseInt(element.dataset.deleteSpeed) || 30;
            const pauseTime = parseInt(element.dataset.pause) || 2000;
            
            element.textContent = '';
            element.dataset.originalText = text;
            
            typeWriter(element, text, speed, deleteSpeed, pauseTime);
        });
    }

    function typeWriter(element, text, speed, deleteSpeed, pauseTime, index = 0, isDeleting = false) {
        if (!isDeleting && index <= text.length) {
            element.textContent = text.substring(0, index);
            setTimeout(() => typeWriter(element, text, speed, deleteSpeed, pauseTime, index + 1, false), speed);
        } else if (!isDeleting && index > text.length) {
            setTimeout(() => typeWriter(element, text, speed, deleteSpeed, pauseTime, text.length, true), pauseTime);
        } else if (isDeleting && index >= 0) {
            element.textContent = text.substring(0, index);
            setTimeout(() => typeWriter(element, text, speed, deleteSpeed, pauseTime, index - 1, true), deleteSpeed);
        } else if (isDeleting && index < 0) {
            setTimeout(() => typeWriter(element, text, speed, deleteSpeed, pauseTime, 1, false), speed);
        }
    }

    // =========================================================================
    // SKELETON LOADING ANIMATION
    // =========================================================================

    function initSkeletonLoading() {
        const skeletons = document.querySelectorAll('.skeleton, .skeleton-loader');
        
        skeletons.forEach(skeleton => {
            skeleton.classList.add('skeleton-animate');
        });
    }

    // =========================================================================
    // PROGRESS BAR ANIMATION
    // =========================================================================

    function initProgressBars() {
        const progressBars = document.querySelectorAll('.progress-bar, .progress-fill, .skill-progress');
        
        const observerOptions = {
            root: null,
            threshold: 0.5
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const progressBar = entry.target;
                    const targetWidth = progressBar.dataset.width || progressBar.style.width;
                    
                    progressBar.style.width = '0%';
                    
                    setTimeout(() => {
                        progressBar.style.width = targetWidth;
                    }, 100);
                    
                    observer.unobserve(progressBar);
                }
            });
        }, observerOptions);
        
        progressBars.forEach(bar => observer.observe(bar));
    }

    // =========================================================================
    // STAGGERED ANIMATION FOR LISTS
    // =========================================================================

    function initStaggeredAnimations() {
        const staggerContainers = document.querySelectorAll('.stagger-list, [data-stagger]');
        
        staggerContainers.forEach(container => {
            const items = container.querySelectorAll('li, .stagger-item, .item');
            const delay = parseInt(container.dataset.stagger) || 100;
            
            items.forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
                item.style.transition = 'all 0.5s ease';
                
                const observer = new IntersectionObserver((entries) => {
                    if (entries[0].isIntersecting) {
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'translateY(0)';
                        }, index * delay);
                        observer.unobserve(item);
                    }
                }, { threshold: 0.1 });
                
                observer.observe(item);
            });
        });
    }

    // =========================================================================
    // ENHANCED BACK TO TOP
    // =========================================================================

    function initEnhancedBackToTop() {
        const backToTopBtn = document.querySelector('.back-to-top, .scroll-to-top');
        
        if (!backToTopBtn) return;
        
        let isAnimating = false;
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 500) {
                backToTopBtn.classList.add('visible');
            } else {
                backToTopBtn.classList.remove('visible');
            }
        });
        
        backToTopBtn.addEventListener('click', (e) => {
            e.preventDefault();
            
            if (isAnimating) return;
            isAnimating = true;
            
            const scrollHeight = window.pageYOffset;
            const duration = 800;
            const startTime = performance.now();
            
            function scrollStep(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                
                const easeOut = 1 - Math.pow(1 - progress, 4);
                const currentScroll = scrollHeight * (1 - easeOut);
                
                window.scrollTo(0, currentScroll);
                
                if (progress < 1) {
                    requestAnimationFrame(scrollStep);
                } else {
                    isAnimating = false;
                }
            }
            
            requestAnimationFrame(scrollStep);
        });
    }

    // =========================================================================
    // RIPPLE EFFECT FOR BUTTONS
    // =========================================================================

    function initRippleEffect() {
        document.addEventListener('click', (e) => {
            const button = e.target.closest('.btn, button, .ripple');
            
            if (!button || button.classList.contains('no-ripple')) return;
            
            const rect = button.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const ripple = document.createElement('span');
            ripple.className = 'ripple-effect';
            ripple.style.cssText = `
                position: absolute;
                background: rgba(255, 255, 255, 0.5);
                border-radius: 50%;
                pointer-events: none;
                width: 20px;
                height: 20px;
                left: ${x - 10}px;
                top: ${y - 10}px;
                transform: scale(0);
                animation: ripple 0.6s ease-out;
            `;
            
            button.style.position = 'relative';
            button.style.overflow = 'hidden';
            button.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);
        });
    }

    // =========================================================================
    // SMOOTH IMAGE LOAD
    // =========================================================================

    function initImageFadeIn() {
        const images = document.querySelectorAll('img[data-src], .lazy-image, img.lazy');
        
        const observerOptions = {
            root: null,
            rootMargin: '50px',
            threshold: 0.1
        };
        
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    const src = img.dataset.src || img.src;
                    
                    img.style.opacity = '0';
                    img.style.transition = 'opacity 0.5s ease';
                    
                    img.onload = () => {
                        img.style.opacity = '1';
                    };
                    
                    img.src = src;
                    img.classList.add('loaded');
                    
                    imageObserver.unobserve(img);
                }
            });
        }, observerOptions);
        
        images.forEach(img => imageObserver.observe(img));
    }

    // =========================================================================
    // INITIALIZATION
    // =========================================================================

    function init() {
        addStickyStyles();
        
        initMenuToggle();
        initScrollReveal();
        initParallax();
        initTabs();
        initAddToCartButtons();
        updateCartCount();
        initBudgetCalculator();
        initGeneratePlanButton();
        initModalTriggers();
        initFormValidation();
        initSmoothScroll();
        initLazyLoad();
        initStickyHeader();
        initPriceSlider();
        initFilterReset();
        initBookingForms();
        initSearch();
        initDatePicker();
        initGallery();
        initRating();
        initWishlist();
        initLoadMore();
        initLocationSelector();
        initNewsletter();
        initCookieConsent();
        initAccessibility();
        initPerformance();
        
        initEnhancedScrollReveal();
        initCounterAnimation();
        initHeroAnimations();
        initButtonAnimations();
        initCardAnimations();
        initEnhancedParallax();
        initTypewriter();
        initSkeletonLoading();
        initProgressBars();
        initStaggeredAnimations();
        initEnhancedBackToTop();
        initRippleEffect();
        initImageFadeIn();
        
        console.log('Moroccan Travel Agency - JavaScript initialized');
        
        document.dispatchEvent(new CustomEvent('appInitialized'));
    }

    // Start the application
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // =========================================================================
    // GLOBAL EXPORTS (for external access)
    // =========================================================================

    window.MoroccanTravel = {
        showToast,
        toggleMenu,
        addToCart,
        addToCartAsync,
        removeFromCart,
        updateCart,
        updateCartQuantity,
        clearCart,
        getCartTotal,
        generatePlan,
        showModal,
        closeModal,
        editItem,
        validateForm,
        validateField,
        resetFilters,
        filterByPrice,
        filterByLocation,
        performSearch,
        openLightbox,
        closeLightbox,
        toggleWishlist,
        formatCurrency,
        formatDate,
        getQueryParams,
        setQueryParams,
        debounce,
        throttle
    };

})();