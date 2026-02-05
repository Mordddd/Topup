<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Top Up Games - Platform top up game terpercaya dengan harga terbaik">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TopUp Games - Platform Top Up Game Terpercaya')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
    
    @yield('extra-css')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h1>UI Top up <span class="highlight">games</span></h1>
            </div>
            
            <div class="nav-menu">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') && !request()->has('category') ? 'active' : '' }}">Home</a>
                <a href="{{ route('home') }}" class="nav-link">Top up</a>
                <a href="#" class="nav-link">Event</a>
                <a href="#" class="nav-link">Blog</a>
            </div>
            
            <div class="nav-actions">
                <div class="search-box-wrapper">
                    <div class="search-box">
                        <input type="text" id="search-input" placeholder="Cari nama games..." autocomplete="off">
                        <button class="search-btn">Cari</button>
                    </div>
                    <div class="search-autocomplete" id="search-autocomplete" style="display: none;"></div>
                </div>
                
                <!-- Dark/Light Mode Toggle -->
                <button id="theme-toggle" class="theme-toggle" aria-label="Toggle theme">
                    <svg class="sun-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="5"/>
                        <line x1="12" y1="1" x2="12" y2="3"/>
                        <line x1="12" y1="21" x2="12" y2="23"/>
                        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
                        <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                        <line x1="1" y1="12" x2="3" y2="12"/>
                        <line x1="21" y1="12" x2="23" y2="12"/>
                        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
                        <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
                    </svg>
                    <svg class="moon-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Top up games</h3>
                    <p>Platform top up game terpercaya dengan harga terbaik dan proses cepat.</p>
                </div>
                <div class="footer-section">
                    <h4>Event</h4>
                    <ul>
                        <li><a href="#">Aturan diskon</a></li>
                        <li><a href="#">Kupon diskon</a></li>
                        <li><a href="#">Diskon game</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Butuh bantuan?</h4>
                    <a href="#" class="btn btn-outline">Hubungi kami</a>
                </div>
                <div class="footer-section">
                    <h4>Admin Area</h4>
                    <ul style="list-style: none; padding: 0;">
                        <li><a href="{{ route('demo.payment-failed') }}" style="color: var(--accent-primary); font-weight: 600;">Demo Payment Failed</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Top-up-games. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="{{ asset('js/theme.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/carousel.js') }}"></script>
    @yield('extra-js')
</body>
</html>
