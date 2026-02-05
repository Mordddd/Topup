// Main Application JavaScript for Top-Up Website
(function () {
    'use strict';

    // Wait for DOM to be fully loaded
    document.addEventListener('DOMContentLoaded', function () {
        initializeSearchBar();
        initializeCategoryTabs();
        initializeTopUpOptions();
        initializePaymentOptions();
        initializeBuyButton();
        initializeFilterButtons();
    });

    // ===== SEARCH BAR FUNCTIONALITY =====
    function initializeSearchBar() {
        const searchInput = document.querySelector('.search-box input');
        const searchBtn = document.querySelector('.search-btn');

        if (searchBtn && searchInput) {
            searchBtn.addEventListener('click', function (e) {
                e.preventDefault();
                const searchQuery = searchInput.value.trim();

                if (searchQuery) {
                    // Redirect to home page with search parameter
                    window.location.href = `/?search=${encodeURIComponent(searchQuery)}`;
                } else {
                    alert('Masukkan nama game yang ingin dicari');
                }
            });

            // Allow Enter key to trigger search
            searchInput.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    searchBtn.click();
                }
            });
        }
    }

    // ===== CATEGORY SCROLL NAVIGATION =====
    function initializeCategoryTabs() {
        const categoryLinks = document.querySelectorAll('.category-link');
        const categorySections = document.querySelectorAll('.category-section');

        // Smooth scroll to section on click
        categoryLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetSection = document.getElementById(targetId);

                if (targetSection) {
                    // Scroll to section
                    targetSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });

                    // Update active state
                    updateActiveLink(this);
                }
            });
        });

        // Update active link based on scroll position
        function updateActiveLink(activeLink) {
            categoryLinks.forEach(link => {
                link.style.background = 'rgba(255,255,255,0.05)';
                link.style.color = 'var(--text-secondary)';
                link.classList.remove('active');
            });

            if (activeLink) {
                activeLink.style.background = 'var(--accent-primary)';
                activeLink.style.color = 'white';
                activeLink.classList.add('active');
            }
        }

        // Observe scroll position and highlight active link
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const id = entry.target.getAttribute('id');
                        const activeLink = document.querySelector(`.category-link[href="#${id}"]`);
                        if (activeLink) {
                            updateActiveLink(activeLink);
                        }
                    }
                });
            },
            {
                rootMargin: '-100px 0px -50% 0px',
                threshold: 0
            }
        );

        categorySections.forEach(section => {
            observer.observe(section);
        });
    }

    // ===== TOP UP NOMINAL SELECTION =====
    function initializeTopUpOptions() {
        const topupOptions = document.querySelectorAll('.topup-option');

        topupOptions.forEach(option => {
            option.addEventListener('click', function () {
                // Remove selected class from all options
                topupOptions.forEach(opt => opt.classList.remove('selected'));

                // Add selected class to clicked option
                this.classList.add('selected');

                // Store selected data from data attributes
                const amount = this.getAttribute('data-amount');
                const price = this.getAttribute('data-price');

                // Store in global variable
                window.selectedTopUp = {
                    amount: amount,
                    price: price
                };

                console.log('Selected Top Up:', window.selectedTopUp);
            });
        });
    }

    // ===== PAYMENT METHOD SELECTION WITH EXPANDABLE SUB-OPTIONS =====
    function initializePaymentOptions() {
        const paymentOptions = document.querySelectorAll('.payment-option[data-payment-type]');
        const paymentSubOptions = document.querySelectorAll('.payment-sub-option');

        // Handle main payment option click (expand/collapse)
        paymentOptions.forEach(option => {
            option.addEventListener('click', function (e) {
                e.stopPropagation();

                const wrapper = this.closest('.payment-option-wrapper');
                const subOptions = wrapper.querySelector('.payment-sub-options');
                const isExpanded = this.classList.contains('expanded');

                // Collapse all other payment options
                document.querySelectorAll('.payment-option[data-payment-type]').forEach(opt => {
                    opt.classList.remove('expanded');
                });
                document.querySelectorAll('.payment-sub-options').forEach(sub => {
                    sub.classList.remove('active');
                    sub.style.display = 'none';
                });

                // Toggle current option
                if (!isExpanded) {
                    this.classList.add('expanded');
                    subOptions.classList.add('active');
                    subOptions.style.display = 'block';
                }
            });
        });

        // Handle sub-option selection
        paymentSubOptions.forEach(subOption => {
            subOption.addEventListener('click', function (e) {
                e.stopPropagation();

                // Remove selected class from all sub-options
                paymentSubOptions.forEach(opt => opt.classList.remove('selected'));

                // Add selected class to clicked sub-option
                this.classList.add('selected');

                // Store selected payment method
                const paymentType = this.closest('.payment-option-wrapper')
                    .querySelector('.payment-option').getAttribute('data-payment-type');
                const subPayment = this.getAttribute('data-sub-payment');

                window.selectedPayment = {
                    category: paymentType,
                    method: subPayment
                };

                // Also mark the main payment option as selected
                const mainOption = this.closest('.payment-option-wrapper').querySelector('.payment-option');
                document.querySelectorAll('.payment-option[data-payment-type]').forEach(opt => {
                    opt.classList.remove('selected');
                });
                mainOption.classList.add('selected');

                console.log('Selected Payment:', window.selectedPayment);
            });
        });
    }

    // ===== BUY BUTTON FUNCTIONALITY =====
    function initializeBuyButton() {
        const buyButton = document.querySelector('button[onmouseover*="scale"]');

        if (buyButton) {
            // Remove inline event handlers and use proper event listeners
            buyButton.removeAttribute('onmouseover');
            buyButton.removeAttribute('onmouseout');

            buyButton.addEventListener('mouseenter', function () {
                this.style.transform = 'scale(1.02)';
                this.style.boxShadow = '0 8px 24px rgba(88, 101, 242, 0.5)';
            });

            buyButton.addEventListener('mouseleave', function () {
                this.style.transform = 'scale(1)';
                this.style.boxShadow = 'none';
            });

            buyButton.addEventListener('click', function (e) {
                e.preventDefault();
                handlePurchase();
            });
        }
    }

    // ===== HANDLE PURCHASE =====
    function handlePurchase() {
        // Get UID and Zone ID
        const uidInput = document.getElementById('user-uid');
        const zoneInput = document.getElementById('user-zone');

        const uid = uidInput ? uidInput.value.trim() : '';
        const zone = zoneInput ? zoneInput.value.trim() : '';

        // Validate inputs
        if (!uid) {
            alert('Mohon masukkan User ID Anda!');
            if (uidInput) uidInput.focus();
            return;
        }

        if (!zone) {
            alert('Mohon masukkan Zone ID Anda!');
            if (zoneInput) zoneInput.focus();
            return;
        }

        // Check if top up amount is selected
        if (!window.selectedTopUp) {
            alert('Mohon pilih nominal top up terlebih dahulu!');
            return;
        }

        // Check if payment method is selected
        if (!window.selectedPayment) {
            alert('Mohon pilih metode pembayaran terlebih dahulu!');
            return;
        }

        // Get game ID from page
        const gameId = document.querySelector('[data-game-id]')?.getAttribute('data-game-id');

        if (!gameId) {
            alert('Error: Game ID tidak ditemukan!');
            return;
        }

        // Parse price (remove "Rp" and dots)
        const priceText = window.selectedTopUp.price.replace('Rp', '').replace(/\./g, '').trim();
        const price = parseInt(priceText);

        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/payment/create-order';

        // Add CSRF token
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        form.appendChild(csrfInput);

        // Add form fields
        const fields = {
            'game_id': gameId,
            'user_game_id': uid,
            'user_zone': zone,
            'item_name': window.selectedTopUp.amount,
            'amount': window.selectedTopUp.amount.match(/\d+/)?.[0] || '0',
            'price': price,
            'payment_method': window.selectedPayment.method.toLowerCase().replace(/\s+/g, ''),
            'payment_category': window.selectedPayment.category.toLowerCase()
        };

        for (const [name, value] of Object.entries(fields)) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            input.value = value;
            form.appendChild(input);
        }

        document.body.appendChild(form);
        form.submit();
    }

    // ===== FILTER BUTTONS =====
    function initializeFilterButtons() {
        const filterBtns = document.querySelectorAll('.category-filter .filter-btn');

        filterBtns.forEach(btn => {
            // Make sure button elements can navigate
            if (btn.tagName === 'BUTTON' && !btn.hasAttribute('onclick')) {
                btn.style.cursor = 'pointer';
            }
        });
    }

})();
