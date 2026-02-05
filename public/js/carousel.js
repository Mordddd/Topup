// Carousel and Search Autocomplete Functionality
(function () {
    'use strict';

    // Wait for DOM to be fully loaded
    document.addEventListener('DOMContentLoaded', function () {
        initializeCarousel();
        initializeSearchAutocomplete();
    });

    // ===== CAROUSEL FUNCTIONALITY =====
    let currentSlide = 0;
    let autoSlideInterval;
    const autoSlideDelay = 5000; // 5 seconds

    function initializeCarousel() {
        const carouselTrack = document.getElementById('discover-carousel');
        const prevBtn = document.getElementById('carousel-prev');
        const nextBtn = document.getElementById('carousel-next');
        const indicatorsContainer = document.getElementById('carousel-indicators');

        if (!carouselTrack) return;

        const slides = carouselTrack.querySelectorAll('.carousel-slide');
        const totalSlides = slides.length;

        if (totalSlides === 0) return;

        // Create indicators
        for (let i = 0; i < totalSlides; i++) {
            const indicator = document.createElement('div');
            indicator.classList.add('carousel-indicator');
            if (i === 0) indicator.classList.add('active');
            indicator.addEventListener('click', () => goToSlide(i));
            indicatorsContainer.appendChild(indicator);
        }

        const indicators = indicatorsContainer.querySelectorAll('.carousel-indicator');

        // Update slide position
        function updateSlidePosition() {
            carouselTrack.style.transform = `translateX(-${currentSlide * 100}%)`;

            // Update indicators
            indicators.forEach((indicator, index) => {
                indicator.classList.toggle('active', index === currentSlide);
            });
        }

        // Go to specific slide
        function goToSlide(index) {
            currentSlide = index;
            updateSlidePosition();
            resetAutoSlide();
        }

        // Next slide
        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateSlidePosition();
        }

        // Previous slide
        function prevSlide() {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            updateSlidePosition();
        }

        // Auto slide
        function startAutoSlide() {
            autoSlideInterval = setInterval(nextSlide, autoSlideDelay);
        }

        function stopAutoSlide() {
            clearInterval(autoSlideInterval);
        }

        function resetAutoSlide() {
            stopAutoSlide();
            startAutoSlide();
        }

        // Event listeners
        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                nextSlide();
                resetAutoSlide();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                prevSlide();
                resetAutoSlide();
            });
        }

        // Pause on hover
        carouselTrack.addEventListener('mouseenter', stopAutoSlide);
        carouselTrack.addEventListener('mouseleave', startAutoSlide);

        // Touch/swipe support
        let touchStartX = 0;
        let touchEndX = 0;

        carouselTrack.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        });

        carouselTrack.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        });

        function handleSwipe() {
            if (touchEndX < touchStartX - 50) {
                nextSlide();
                resetAutoSlide();
            }
            if (touchEndX > touchStartX + 50) {
                prevSlide();
                resetAutoSlide();
            }
        }

        // Start auto-slide
        startAutoSlide();
    }

    // ===== SEARCH AUTOCOMPLETE =====
    let autocompleteTimeout;
    const autocompleteDelay = 300; // 300ms debounce

    function initializeSearchAutocomplete() {
        const searchInput = document.getElementById('search-input');
        const autocompleteContainer = document.getElementById('search-autocomplete');

        if (!searchInput || !autocompleteContainer) return;

        // Handle input
        searchInput.addEventListener('input', function () {
            const query = this.value.trim();

            clearTimeout(autocompleteTimeout);

            if (query.length < 2) {
                hideAutocomplete();
                return;
            }

            autocompleteTimeout = setTimeout(() => {
                fetchSuggestions(query);
            }, autocompleteDelay);
        });

        // Handle focus
        searchInput.addEventListener('focus', function () {
            const query = this.value.trim();
            if (query.length >= 2) {
                fetchSuggestions(query);
            }
        });

        // Close on click outside
        document.addEventListener('click', function (e) {
            if (!searchInput.contains(e.target) && !autocompleteContainer.contains(e.target)) {
                hideAutocomplete();
            }
        });

        // Fetch suggestions from API
        function fetchSuggestions(query) {
            fetch(`/api/search/autocomplete?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    displaySuggestions(data);
                })
                .catch(error => {
                    console.error('Autocomplete error:', error);
                    hideAutocomplete();
                });
        }

        // Display suggestions
        function displaySuggestions(games) {
            autocompleteContainer.innerHTML = '';

            if (games.length === 0) {
                autocompleteContainer.innerHTML = '<div class="autocomplete-empty">Tidak ada game ditemukan</div>';
                showAutocomplete();
                return;
            }

            games.forEach(game => {
                const item = document.createElement('div');
                item.classList.add('autocomplete-item');
                item.innerHTML = `
                    <img src="${game.image}" alt="${game.name}">
                    <div class="autocomplete-item-info">
                        <div class="autocomplete-item-name">${game.name}</div>
                        <div class="autocomplete-item-category">${game.category}</div>
                    </div>
                `;

                item.addEventListener('click', () => {
                    window.location.href = game.url;
                });

                autocompleteContainer.appendChild(item);
            });

            showAutocomplete();
        }

        function showAutocomplete() {
            autocompleteContainer.style.display = 'block';
        }

        function hideAutocomplete() {
            autocompleteContainer.style.display = 'none';
        }
    }

})();
