@extends('layouts.app')

@section('title', 'TopUp Games - Platform Top Up Game Terpercaya')

@section('content')
<div class="container">
    <!-- Top up Section Title -->
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Top up</h2>
        </div>
    </section>

    <!-- Discover / Promotional Banners with Carousel -->
    <section class="section">
        <h2 class="section-title">Discover</h2>
        
        <!-- Desktop Carousel (Visible on Desktop) -->
        <div class="carousel-container desktop-only">
            <div class="carousel-wrapper">
                <div class="carousel-track" id="discover-carousel">
                    @php
                        $chunkedGames = $featuredGames->chunk(2);
                    @endphp
                    @foreach($chunkedGames as $gameChunk)
                    <div class="carousel-slide">
                        <div class="promo-grid-slide">
                            @foreach($gameChunk as $game)
                            <div class="promo-card" data-slug="{{ $game->slug }}" onclick="handleDesktopClick(this)">
                                <img src="{{ asset($game->image_url) }}" alt="{{ $game->name }}" class="bg-img">
                                <div class="promo-overlay-icon">
                                    <img src="{{ asset('images/icons/controller_3d.png') }}" onerror="this.src='https://cdn-icons-png.flaticon.com/512/3408/3408506.png'" alt="Pop">
                                </div>
                                <div class="promo-content">
                                    <span class="promo-badge">{{ $game->category->name }}</span>
                                    <h3>Top up<br>{{ $game->name }}</h3>
                                    <p>{{ Str::limit($game->description, 60) }}</p>
                                    <button class="promo-btn">Top up sekarang</button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Carousel Controls -->
            <button class="carousel-control carousel-prev" id="carousel-prev" aria-label="Previous">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </button>
            <button class="carousel-control carousel-next" id="carousel-next" aria-label="Next">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </button>
            
            <!-- Carousel Indicators -->
            <div class="carousel-indicators" id="carousel-indicators"></div>
        </div>

        <!-- Mobile Stack Carousel (Visible on Mobile) -->
        <!-- Mobile Discover Section (Clean Horizontal Scroll) -->
        <div class="mobile-discover-container mobile-only">
            <div class="mobile-discover-scroll">
                @foreach($featuredGames->take(5) as $game)
                <div class="mobile-discover-card" onclick="window.location.href='{{ route('game.show', $game->slug) }}'">
                    <div class="mobile-discover-bg">
                        <img src="{{ asset($game->image_url) }}" alt="{{ $game->name }}">
                        <div class="mobile-discover-overlay"></div>
                    </div>
                    
                    <div class="mobile-discover-content">
                        <div class="mobile-discover-info">
                            <span class="mobile-badge">{{ $game->category->name }}</span>
                            <h3>{{ $game->name }}</h3>
                            <button class="mobile-cta-btn">Top Up</button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <style>
            /* Desktop/Mobile Visibility */
            .mobile-only { display: none !important; }
            .desktop-only { display: block !important; }

            @media (max-width: 768px) {
                .mobile-only { display: flex !important; }
                .desktop-only { display: none !important; }
            }
            
            /* --- Desktop Promo Card Styles --- */
            .promo-card {
                position: relative;
                overflow: visible !important; /* Allow pop-out */
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                cursor: pointer;
                /* Existing styles assumed present, ensuring hierarchy */
                z-index: 1;
            }
            .promo-card:hover {
                transform: translateY(-5px);
                z-index: 10; /* Bring to front */
            }
            .promo-overlay-icon {
                position: absolute;
                top: -40px;
                right: -20px;
                width: 100px;
                height: 100px;
                opacity: 0;
                transform: translateY(20px) scale(0.8);
                transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                pointer-events: none;
                z-index: 20;
            }
            .promo-overlay-icon img {
                width: 100%;
                height: 100%;
                object-fit: contain;
                filter: drop-shadow(0 5px 15px rgba(0,0,0,0.3));
            }
            /* Hover Trigger for Desktop */
            .promo-card:hover .promo-overlay-icon {
                opacity: 1;
                transform: translateY(0) scale(1);
            }

            /* --- Mobile Discover Styles (Clean Redesign) --- */
            .mobile-discover-container {
                width: 100%;
                margin-bottom: 32px;
                padding-left: 10px; /* Offset for scroll */
            }

            .mobile-discover-scroll {
                display: flex;
                gap: 16px;
                overflow-x: auto;
                padding: 10px 10px 20px 0; /* Padding for shadow */
                scrollbar-width: none; /* Hide scrollbar Firefox */
                -ms-overflow-style: none; /* Hide scrollbar IE */
                scroll-snap-type: x mandatory;
            }
            .mobile-discover-scroll::-webkit-scrollbar {
                display: none;
            }

            .mobile-discover-card {
                position: relative;
                min-width: 280px; /* Wide card */
                height: 160px;
                border-radius: 20px;
                overflow: hidden;
                flex-shrink: 0;
                scroll-snap-align: start;
                box-shadow: 0 8px 20px rgba(0,0,0,0.2);
                border: 1px solid var(--border-color);
                cursor: pointer;
                transition: transform 0.2s;
            }
            
            .mobile-discover-card:active {
                transform: scale(0.98);
            }

            .mobile-discover-bg {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
            }
            
            .mobile-discover-bg img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 10s ease; /* Subtle zoom effect */
            }

            .mobile-discover-overlay {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 100%);
            }

            .mobile-discover-content {
                position: relative;
                z-index: 2;
                height: 100%;
                display: flex;
                align-items: center;
                padding: 24px;
            }

            .mobile-discover-info {
                max-width: 70%;
            }

            .mobile-badge {
                display: inline-block;
                background: rgba(255,255,255,0.2);
                backdrop-filter: blur(4px);
                color: white;
                font-size: 10px;
                font-weight: 700;
                padding: 4px 8px;
                border-radius: 6px;
                margin-bottom: 8px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .mobile-discover-info h3 {
                font-size: 20px;
                font-weight: 800;
                color: white;
                margin-bottom: 16px;
                line-height: 1.2;
                text-shadow: 0 2px 10px rgba(0,0,0,0.5);
            }

            .mobile-cta-btn {
                background: white;
                color: black;
                border: none;
                padding: 8px 16px;
                border-radius: 8px;
                font-weight: 700;
                font-size: 12px;
                cursor: pointer;
                box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            }
                width: 100%;
                height: 100%;
                object-fit: contain;
                filter: drop-shadow(0 10px 15px rgba(0,0,0,0.5));
            }

            .stack-card.show-pop .stack-overlay-icon {
                opacity: 1;
                transform: translateY(0) scale(1);
            }

            .stack-card.active {
                opacity: 1;
                transform: translateX(0) scale(1) translateZ(0);
                z-index: 10;
                pointer-events: auto;
                box-shadow: 0 20px 50px rgba(88, 101, 242, 0.4);
                border-color: var(--accent-primary);
            }

            .stack-card.prev {
                opacity: 0.6;
                transform: translateX(-50px) scale(0.85) translateZ(-50px) rotateY(15deg);
                z-index: 5;
                filter: brightness(0.7);
                pointer-events: none;
            }

            .stack-card.next {
                opacity: 0.6;
                transform: translateX(50px) scale(0.85) translateZ(-50px) rotateY(-15deg);
                z-index: 5;
                filter: brightness(0.7);
                pointer-events: none;
            }
            
            .stack-card.hidden {
                opacity: 0;
                pointer-events: none;
            }

            .stack-card.active .stack-content > img {
                /* Zoom logic handled generally */
            }

            .stack-info {
                position: absolute;
                bottom: 0;
                left: 0;
                width: 100%;
                padding: 20px;
                background: linear-gradient(to top, rgba(0,0,0,0.95), rgba(0,0,0,0.6), transparent);
                color: white;
                transform: translateY(20px);
                transition: transform 0.5s ease;
                border-bottom-left-radius: 20px;
                border-bottom-right-radius: 20px;
            }
            
            .stack-card.active .stack-info {
                transform: translateY(0);
            }

            .stack-badge {
                background: var(--accent-primary);
                padding: 4px 8px;
                border-radius: 4px;
                font-size: 10px;
                font-weight: 700;
                text-transform: uppercase;
                box-shadow: 0 4px 12px rgba(88, 101, 242, 0.5);
            }

            .stack-info h3 {
                margin: 8px 0;
                font-size: 24px;
                font-weight: 800;
                text-shadow: 0 2px 4px rgba(0,0,0,0.5);
            }
            
            .stack-info button {
                background: white;
                color: black;
                border: none;
                padding: 8px 20px;
                border-radius: 20px;
                font-weight: 800;
                font-size: 14px;
                cursor: pointer;
                box-shadow: 0 4px 15px rgba(255,255,255,0.3);
                transition: transform 0.2s;
            }
            
            .stack-info button:active {
                transform: scale(0.95);
            }
        </style>

        <script>
            function handleDesktopClick(element) {
                const slug = element.getAttribute('data-slug');
                if(slug) window.location.href = '/game/' + slug;
            }

            document.addEventListener('DOMContentLoaded', function() {
                // Stack Carousel Logic (Mobile)
                const stackCards = document.querySelectorAll('.stack-card');
                if (stackCards.length > 0) {
                    let currentIndex = 0;
                    let interval;

                    function updateStackCards() {
                        stackCards.forEach((card, index) => {
                            card.className = 'stack-card'; // Reset
                            
                            if (index === currentIndex) {
                                card.classList.add('active');
                            } else if (index === (currentIndex - 1 + stackCards.length) % stackCards.length) {
                                 card.classList.add('prev');
                            } else if (index === (currentIndex + 1) % stackCards.length) {
                                card.classList.add('next');
                            } else {
                                card.classList.add('hidden');
                            }
                        });
                    }
                    
                    function nextStackCard() {
                        currentIndex = (currentIndex + 1) % stackCards.length;
                        // Hide all pops when sliding
                        stackCards.forEach(c => c.classList.remove('show-pop'));
                        updateStackCards();
                    }
                    
                    function prevStackCard() {
                        currentIndex = (currentIndex - 1 + stackCards.length) % stackCards.length;
                        stackCards.forEach(c => c.classList.remove('show-pop'));
                        updateStackCards();
                    }

                    updateStackCards();
                    // interval = setInterval(nextStackCard, 3500); // Disable auto-slide to prevent interrupting interaction

                    const stackContainer = document.querySelector('.stack-carousel-container');
                    let startX;
                    
                    if (stackContainer) {
                        stackContainer.addEventListener('touchstart', e => {
                            startX = e.touches[0].clientX;
                            clearInterval(interval);
                        });

                        stackContainer.addEventListener('touchend', e => {
                            const endX = e.changedTouches[0].clientX;
                            if (startX - endX > 50) nextStackCard();
                            if (endX - startX > 50) {
                                prevStackCard();
                            }
                        });
                    }
                    
                    // Click / Double Click Logic
                    stackCards.forEach((card, index) => {
                        card.addEventListener('click', (e) => {
                            if (!card.classList.contains('active')) return; 
                            
                            // It is active.
                            // Logic: 1st click = Show Pop. 2nd click = Go.
                            
                            if (card.classList.contains('show-pop')) {
                                // Already showing pop -> Navigate
                                const slug = card.getAttribute('data-slug');
                                window.location.href = '/game/' + slug;
                            } else {
                                // Not showing pop -> Show it
                                // Remove pop from others for safety
                                stackCards.forEach(c => c.classList.remove('show-pop'));
                                card.classList.add('show-pop');
                            }
                        });
                    });
                }

                // Desktop Carousel Logic
                const track = document.getElementById('discover-carousel');
                if (track) {
                    const nextBtn = document.getElementById('carousel-next');
                    const prevBtn = document.getElementById('carousel-prev');
                    
                    if (nextBtn && prevBtn) {
                        nextBtn.addEventListener('click', () => {
                            track.scrollBy({ left: 300, behavior: 'smooth' });
                        });
                        
                        prevBtn.addEventListener('click', () => {
                            track.scrollBy({ left: -300, behavior: 'smooth' });
                        });
                    }
                }
            });
        </script>
    </section>

    <!-- Promo Category Filter -->
    <section class="section">
        <h2 class="section-title">Lagi Promo</h2>
        <div class="category-filter">
            <a href="{{ route('home') }}" class="filter-btn {{ !request()->has('category') ? 'active' : '' }}">Semua Promo</a>
            @foreach($categories as $category)
            <a href="{{ route('home', ['category' => $category->slug]) }}" 
               class="filter-btn {{ request('category') === $category->slug ? 'active' : '' }}">
                {{ $category->name }}
            </a>
            @endforeach
        </div>

        <!-- Games Grid -->
        <div class="games-grid">
            @foreach($games as $game)
            <div class="game-card" onclick="window.location='{{ route('game.show', $game->slug) }}'">
                <!-- Content Wrapper for Blur Effect -->
                <div class="game-card-blur-target">
                    <div style="position: relative;">
                        <img src="{{ asset($game->image_url) }}" alt="{{ $game->name }}" class="game-card-image">
                        @if($game->discount_percentage > 0)
                        <span class="game-card-badge">DISKON!</span>
                        @endif
                    </div>
                    <div class="game-card-content">
                        <div class="game-category">
                            @if(stripos($game->category->name, '/') !== false)
                                @php $platforms = explode('/', $game->category->name); @endphp
                                @foreach($platforms as $platform)
                                    <span class="platform-tag">{{ trim($platform) }}</span>
                                @endforeach
                            @else
                                {{ $game->category->name }}
                            @endif
                        </div>
                        <h3>{{ $game->name }}</h3>
                        <p>{{ \Str::limit($game->description, 50) }}</p>
                        <div class="game-card-footer">
                            <div class="game-price">
                                @if($game->discount_percentage > 0)
                                <span class="original-price">Rp{{ number_format($game->base_price, 0, ',', '.') }}</span>
                                @endif
                                <span class="current-price">{{ $game->formatted_price }}</span>
                            </div>
                            <span class="topup-btn">Beli</span>
                        </div>
                    </div>
                </div>

                <!-- Character Pop-out Image (Outside blur target) -->
                <div class="character-pop">
                    <img src="{{ asset('images/characters/' . $game->slug . '.png') }}" 
                         alt="{{ $game->name }} character" 
                         onerror="this.style.display='none'">
                </div>
            </div>
            @endforeach
        </div>
    </section>

    @if($games->isEmpty())
    <div style="text-align: center; padding: 48px 0;">
        <h3 style="color: var(--text-secondary);">Tidak ada game yang ditemukan untuk kategori ini.</h3>
    </div>
    @endif

    <!-- Top Up Games Section -->
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Top Up Games</h2>
            <div class="category-filter">
                <button class="filter-btn active">Semua Games</button>
                <button class="filter-btn">Mobile</button>
                <button class="filter-btn">PC</button>
            </div>
        </div>
        
        <!-- Repeat games grid for "Top Up Games" section -->
        <div class="games-grid">
            @foreach($games->take(8) as $game)
            <div class="game-card" onclick="window.location='{{ route('game.show', $game->slug) }}'">
                <div style="position: relative;">
                    <img src="{{ asset($game->image_url) }}" alt="{{ $game->name }}" class="game-card-image">
                </div>
                <div class="game-card-content">
                    <div class="game-category">{{ $game->category->name }}</div>
                    <h3>{{ $game->name }}</h3>
                    <a href="{{ route('game.show', $game->slug) }}" class="topup-btn" style="width: 100%; text-align: center; margin-top: 8px;">Top Up</a>
                </div>
            </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
