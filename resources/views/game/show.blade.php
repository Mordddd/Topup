@extends('layouts.app')

@section('title', $game->name . ' - TopUp Games')

@section('content')
<!-- Banner Background (Mobile/Desktop) -->
<div class="game-banner-bg">
    <img src="{{ asset($game->image_url) }}" alt="Banner">
    <div class="banner-overlay"></div>
</div>

<div class="container" data-game-id="{{ $game->id }}" style="position: relative; z-index: 2;">
    <div style="max-width: 900px; margin: 0 auto;">
        <!-- Game Header (Redesigned) -->
        <div class="game-header-card mobile-redesign">
            <div class="game-header-content">
                <img src="{{ asset($game->image_url) }}" alt="{{ $game->name }}" class="game-header-image">
                
                <div class="game-header-info">
                    <h1 class="game-title">{{ $game->name }}</h1>
                    <div class="game-publisher">{{ $game->category->name }}</div>
                    
                    <div class="official-badge">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                        Official Distributor
                    </div>

                    <!-- Description Toggle (Shortened for mobile) -->
                    <p class="game-description">
                        {{ \Str::limit($game->description, 80) }}
                    </p>
                </div>
            </div>
        </div>

        <!-- User ID Input Section -->
        <div class="step-card">
            <div class="step-header">
                <div class="step-number">1</div>
                <h2 class="step-title">Masukkan User ID</h2>
            </div>
            <div class="step-content">
                <p style="color: var(--text-secondary); margin-bottom: 24px; font-size: 14px;">
                    Masukkan User ID dan Zone ID Anda untuk melanjutkan top-up
                </p>
            
            <div class="user-input-grid">
                <div>
                    <label for="user-uid" style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px;">
                        User ID <span style="color: #f43f5e;">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="user-uid" 
                        name="user_uid"
                        placeholder="Masukkan User ID Anda"
                        style="width: 100%; padding: 12px 16px; border-radius: 12px; border: 2px solid var(--border-color); background: var(--bg-secondary); color: var(--text-primary); font-size: 14px; outline: none; transition: all 0.3s ease;"
                        onfocus="this.style.borderColor='var(--accent-primary)'"
                        onblur="this.style.borderColor='var(--border-color)'"
                    >
                </div>
                
                @if($game->slug === 'mobile-legends' || $game->slug === 'genshin-impact' || $game->slug === 'honkai-star-rail')
                <div>
                    <label for="user-zone" style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px;">
                        {{ ($game->slug === 'genshin-impact' || $game->slug === 'honkai-star-rail') ? 'Server' : 'Zone ID' }} <span style="color: #f43f5e;">*</span>
                    </label>
                    @if($game->slug === 'genshin-impact' || $game->slug === 'honkai-star-rail')
                    <select 
                        id="user-zone" 
                        name="user_zone"
                        style="width: 100%; padding: 12px 16px; border-radius: 12px; border: 2px solid var(--border-color); background: var(--bg-secondary); color: var(--text-primary); font-size: 14px; outline: none; transition: all 0.3s ease;"
                        onfocus="this.style.borderColor='var(--accent-primary)'"
                        onblur="this.style.borderColor='var(--border-color)'"
                    >
                        <option value="Asia">Asia</option>
                        <option value="America">America</option>
                        <option value="Europe">Europe</option>
                        <option value="TW_HK_MO">TW, HK, MO</option>
                    </select>
                    @else
                    <input 
                        type="text" 
                        id="user-zone" 
                        name="user_zone"
                        placeholder="4 digit"
                        maxlength="5"
                        style="width: 100%; padding: 12px 16px; border-radius: 12px; border: 2px solid var(--border-color); background: var(--bg-secondary); color: var(--text-primary); font-size: 14px; outline: none; transition: all 0.3s ease;"
                        onfocus="this.style.borderColor='var(--accent-primary)'"
                        onblur="this.style.borderColor='var(--border-color)'"
                    >
                    @endif
                </div>
                @endif
            </div>
            
            <div style="margin-top: 12px; display: flex; gap: 12px; align-items: center;">
                <button type="button" onclick="checkUsername()" style="background: var(--bg-secondary); border: 1px solid var(--border-color); color: var(--text-primary); padding: 8px 16px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s; font-size: 13px;">
                    🔍 Cek Username
                </button>
                <span id="username-display" style="font-weight: 700; color: #22c55e; font-size: 14px;"></span>
            </div>
            
            <div style="margin-top: 16px;">
                <label for="user-email" style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px;">
                    Email (Untuk Bukti Pembayaran) <span style="color: #f43f5e;">*</span>
                </label>
                <input 
                    type="email" 
                    id="user-email" 
                    name="email"
                    placeholder="Masukkan alamat email aktif"
                    required
                    style="width: 100%; padding: 12px 16px; border-radius: 12px; border: 2px solid var(--border-color); background: var(--bg-secondary); color: var(--text-primary); font-size: 14px; outline: none; transition: all 0.3s ease;"
                    onfocus="this.style.borderColor='var(--accent-primary)'"
                    onblur="this.style.borderColor='var(--border-color)'"
                >
            </div>

            <div style="background: rgba(88, 101, 242, 0.1); border-left: 3px solid var(--accent-primary); padding: 12px 16px; border-radius: 8px; margin-top: 16px;">
                <p style="font-size: 13px; color: var(--text-secondary); margin: 0;">
                    💡 <strong>Tips:</strong> Pastikan User ID {{ ($game->slug === 'mobile-legends' || $game->slug === 'genshin-impact') ? 'dan Server/Zone' : '' }} yang Anda masukkan benar.
                </p>
            </div>
        </div>


            </div>
        </div>


        <!-- Step 2: Pilih Nominal -->
        <div class="step-card">
            <div class="step-header">
                <div class="step-number">2</div>
                <h2 class="step-title">Pilih Nominal</h2>
            </div>
            <div class="step-content">

            <!-- Category Navigation (Sticky Scroll) -->
        <div style="position: sticky; top: 0; z-index: 100; background: var(--bg-card); border-radius: 16px; padding: 12px 16px; margin-bottom: 16px; border: 1px solid var(--border-color); box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <div class="category-nav" style="display: flex; gap: 6px; overflow-x: auto; scrollbar-width: none; -ms-overflow-style: none;">
                <a href="#recharge-bonus" class="category-link active" style="padding: 10px 16px; border: none; background: var(--accent-primary); color: white; font-weight: 600; font-size: 13px; cursor: pointer; border-radius: 12px; white-space: nowrap; transition: all 0.3s; text-decoration: none; display: inline-block;">
                    🎁 2x Bonus
                </a>
                <a href="#diamond" class="category-link" style="padding: 10px 16px; border: none; background: rgba(255,255,255,0.05); color: var(--text-secondary); font-weight: 600; font-size: 13px; cursor: pointer; border-radius: 12px; white-space: nowrap; transition: all 0.3s; text-decoration: none; display: inline-block;">
                    💎 {{ $game->currency }}
                </a>
                @if($game->slug === 'mobile-legends')
                <a href="#twilight-pass" class="category-link" style="padding: 10px 16px; border: none; background: rgba(255,255,255,0.05); color: var(--text-secondary); font-weight: 600; font-size: 13px; cursor: pointer; border-radius: 12px; white-space: nowrap; transition: all 0.3s; text-decoration: none; display: inline-block;">
                    🌙 Twilight
                </a>
                <a href="#weekly-diamond" class="category-link" style="padding: 10px 16px; border: none; background: rgba(255,255,255,0.05); color: var(--text-secondary); font-weight: 600; font-size: 13px; cursor: pointer; border-radius: 12px; white-space: nowrap; transition: all 0.3s; text-decoration: none; display: inline-block;">
                    📅 Weekly
                </a>
                @endif
            </div>
        </div>
        <style>
            /* Game Header Styles */
            .game-header-card {
                background: var(--bg-card);
                border-radius: 20px;
                padding: 32px;
                margin-bottom: 32px;
                border: 1px solid var(--border-color);
            }
            .game-header-content {
                display: flex;
                gap: 24px;
                align-items: start;
            }
            .game-header-image {
                width: 200px;
                height: 200px;
                object-fit: cover;
                border-radius: 16px;
                box-shadow: 0 8px 24px var(--shadow);
                flex-shrink: 0;
            }
            .game-title {
                font-size: 32px;
                font-weight: 800;
                margin-bottom: 12px;
            }
            .game-price-box {
                display: flex;
                gap: 16px;
                align-items: center;
                margin-bottom: 24px;
            }
            .price-display {
                font-size: 28px;
                font-weight: 700;
                background: linear-gradient(135deg, var(--accent-gradient-start), var(--accent-gradient-end));
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }
            .discount-badge {
                background: rgba(244, 63, 94, 0.9);
                color: white;
                padding: 8px 12px;
                border-radius: 8px;
                font-weight: 600;
                font-size: 14px;
            }

            .user-input-grid {
                display: grid;
                grid-template-columns: {{ ($game->slug === 'mobile-legends' || $game->slug === 'genshin-impact') ? '1fr 1fr' : '1fr' }};
                gap: 16px;
                margin-bottom: 16px;
            }
            .category-nav::-webkit-scrollbar {
                display: none;
            }
            .category-link:hover {
                background: var(--accent-primary) !important;
                color: white !important;
                transform: translateY(-2px);
            }
            @media (max-width: 768px) {
                .game-header-card {
                    padding: 20px; /* Reduced padding on mobile */
                }
                .game-header-content {
                    flex-direction: column; /* Stack on mobile */
                    align-items: center;
                    text-align: center;
                }
                .game-header-image {
                    width: 100%;
                    max-width: 240px;
                    height: auto;
                    margin-bottom: 20px;
                }
                .game-price-box {
                    justify-content: center; /* Center prices */
                }
                
                .user-input-grid {
                    grid-template-columns: 1fr !important;
                }
                .category-nav {
                    gap: 4px;
                }
                .category-link {
                    padding: 8px 12px !important;
                    font-size: 12px !important;
                }
            }
        </style>


        <!-- All Packages Container -->
        <div style="margin-bottom: 32px;">
            
            <!-- 2x Recharge Bonus Section -->
            @if($game->slug === 'mobile-legends')
            <div class="category-section" id="recharge-bonus" style="scroll-margin-top: 100px; margin-bottom: 48px;">
                <h2 style="font-size: 18px; font-weight: 700; margin-bottom: 16px; color: var(--text-primary);">🎁 2x Recharge Bonus</h2>
                <div style="background: rgba(244, 63, 94, 0.1); border-left: 3px solid #f43f5e; padding: 12px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: start; gap: 10px;">
                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 6px; border-radius: 6px; flex-shrink: 0;">
                        <img src="{{ asset('images/currency/diamond.png') }}" alt="Recharge" style="width: 28px; height: 28px;">
                    </div>
                    <div style="flex: 1;">
                        <h3 style="font-size: 14px; font-weight: 700; margin-bottom: 6px;">Bonus Ganda untuk Pembelian Pertama</h3>
                        <p style="font-size: 12px; color: var(--text-secondary); margin: 0; line-height: 1.5;">Top up pertama kali untuk tingkatan 50/150/250/500 Diamond dan dapatkan bonus 100%!</p>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 12px;">
                    <div class="topup-option" data-amount="100 Diamonds (50+50)" data-price="14203">
                        <div style="text-align: center;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">100 Diamonds</div>
                            <div style="color: var(--text-secondary); font-size: 13px; margin-bottom: 8px;">(50+50)<br>pengisian<br>pertama!</div>
                            <div style="background: #c41e3a; color: white; font-size: 10px; padding: 2px 8px; border-radius: 4px; display: inline-block; margin-bottom: 8px; font-weight: 600;">First Recharge</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 48px; height: 48px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 20px; font-weight: 700;">Rp. 14.203</div>
                        </div>
                    </div>
                    <div class="topup-option" data-amount="300 Diamonds (150+150)" data-price="42365">
                        <div style="text-align: center;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">300 Diamonds</div>
                            <div style="color: var(--text-secondary); font-size: 13px; margin-bottom: 8px;">(150+150)<br>pengisian<br>pertama!</div>
                            <div style="background: #c41e3a; color: white; font-size: 10px; padding: 2px 8px; border-radius: 4px; display: inline-block; margin-bottom: 8px; font-weight: 600;">First Recharge</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 48px; height: 48px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 20px; font-weight: 700;">Rp. 42.365</div>
                        </div>
                    </div>
                    <div class="topup-option" data-amount="500 Diamonds (250+250)" data-price="70632">
                        <div style="text-align: center;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">500 Diamonds</div>
                            <div style="color: var(--text-secondary); font-size: 13px; margin-bottom: 8px;">(250+250)<br>pengisian<br>pertama!</div>
                            <div style="background: #c41e3a; color: white; font-size: 10px; padding: 2px 8px; border-radius: 4px; display: inline-block; margin-bottom: 8px; font-weight: 600;">First Recharge</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 48px; height: 48px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 20px; font-weight: 700;">Rp. 70.632</div>
                        </div>
                    </div>
                    <div class="topup-option" data-amount="1000 Diamonds (500+500)" data-price="142025">
                        <div style="text-align: center;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">1000 Diamonds</div>
                            <div style="color: var(--text-secondary); font-size: 13px; margin-bottom: 8px;">(500+500)<br>pengisian<br>pertama!</div>
                            <div style="background: #c41e3a; color: white; font-size: 10px; padding: 2px 8px; border-radius: 4px; display: inline-block; margin-bottom: 8px; font-weight: 600;">First Recharge</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 48px; height: 48px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 20px; font-weight: 700;">Rp. 142.025</div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Diamond Section -->
            <div class="category-section" id="diamond" style="scroll-margin-top: 100px; margin-bottom: 48px;">
                <h2 style="font-size: 18px; font-weight: 700; margin-bottom: 16px; color: var(--text-primary);">💎 {{ $game->currency }} Packages</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px;">
                    <!-- Small packages -->
                    <div class="topup-option" data-amount="3 {{ $game->currency }}" data-price="1171">
                        <div style="text-align: center; padding: 16px;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 8px;">3 {{ $game->currency }}</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 40px; height: 40px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 18px; font-weight: 700; margin-bottom: 4px;">Rp. 1.171</div>
                            <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                                <span style="background: #22c55e; color: white; font-size: 11px; padding: 2px 6px; border-radius: 4px; font-weight: 600;">-10%</span>
                                <span style="color: var(--text-muted); font-size: 12px; text-decoration: line-through;">Rp. 1.300</span>
                            </div>
                        </div>
                    </div>
                    <div class="topup-option best-seller" data-amount="5 {{ $game->currency }}" data-price="1423" style="position: relative; border: 2px solid #667eea;">
                        <div style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%); color: white; padding: 4px 12px; border-radius: 12px; font-size: 11px; font-weight: 700; white-space: nowrap;">⭐ BEST SELLER</div>
                        <div style="text-align: center; padding: 16px;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 8px;">5 {{ $game->currency }}</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 40px; height: 40px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 18px; font-weight: 700; margin-bottom: 4px;">Rp. 1.423</div>
                            <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                                <span style="background: #22c55e; color: white; font-size: 11px; padding: 2px 6px; border-radius: 4px; font-weight: 600;">-10%</span>
                                <span style="color: var(--text-muted); font-size: 12px; text-decoration: line-through;">Rp. 1.575</span>
                            </div>
                        </div>
                    </div>
                    <div class="topup-option" data-amount="12 {{ $game->currency }} (11 + 1 Bonus)" data-price="3323">
                        <div style="text-align: center; padding: 16px;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">12 {{ $game->currency }}</div>
                            <div style="color: var(--text-secondary); font-size: 12px; margin-bottom: 8px;">(11 + 1 Bonus)</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 40px; height: 40px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 18px; font-weight: 700; margin-bottom: 4px;">Rp. 3.323</div>
                            <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                                <span style="background: #22c55e; color: white; font-size: 11px; padding: 2px 6px; border-radius: 4px; font-weight: 600;">-34%</span>
                                <span style="color: var(--text-muted); font-size: 12px; text-decoration: line-through;">Rp. 5.000</span>
                            </div>
                        </div>
                    </div>
                    <div class="topup-option" data-amount="19 {{ $game->currency }} (17 + 2 Bonus)" data-price="5223">
                        <div style="text-align: center; padding: 16px;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">19 {{ $game->currency }}</div>
                            <div style="color: var(--text-secondary); font-size: 12px; margin-bottom: 8px;">(17 + 2 Bonus)</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 40px; height: 40px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 18px; font-weight: 700; margin-bottom: 4px;">Rp. 5.223</div>
                            <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                                <span style="background: #22c55e; color: white; font-size: 11px; padding: 2px 6px; border-radius: 4px; font-weight: 600;">-10%</span>
                                <span style="color: var(--text-muted); font-size: 12px; text-decoration: line-through;">Rp. 5.775</span>
                            </div>
                        </div>
                    </div>
                    <div class="topup-option" data-amount="28 {{ $game->currency }} (25 + 3 Bonus)" data-price="7600">
                        <div style="text-align: center; padding: 16px;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">28 {{ $game->currency }}</div>
                            <div style="color: var(--text-secondary); font-size: 12px; margin-bottom: 8px;">(25 + 3 Bonus)</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 40px; height: 40px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 18px; font-weight: 700; margin-bottom: 4px;">Rp. 7.600</div>
                            <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                                <span style="background: #22c55e; color: white; font-size: 11px; padding: 2px 6px; border-radius: 4px; font-weight: 600;">-34%</span>
                                <span style="color: var(--text-muted); font-size: 12px; text-decoration: line-through;">Rp. 11.450</span>
                            </div>
                        </div>
                    </div>
                    <div class="topup-option" data-amount="44 {{ $game->currency }} (40 + 4 Bonus)" data-price="11800">
                        <div style="text-align: center; padding: 16px;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">44 {{ $game->currency }}</div>
                            <div style="color: var(--text-secondary); font-size: 12px; margin-bottom: 8px;">(40 + 4 Bonus)</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 40px; height: 40px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 18px; font-weight: 700;">Rp. 11.800</div>
                        </div>
                    </div>
                    <div class="topup-option" data-amount="59 {{ $game->currency }} (53 + 6 Bonus)" data-price="15700">
                        <div style="text-align: center; padding: 16px;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">59 {{ $game->currency }}</div>
                            <div style="color: var(--text-secondary); font-size: 12px; margin-bottom: 8px;">(53 + 6 Bonus)</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 40px; height: 40px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 18px; font-weight: 700;">Rp. 15.700</div>
                        </div>
                    </div>
                    <div class="topup-option" data-amount="85 {{ $game->currency }} (77 + 8 Bonus)" data-price="23600">
                        <div style="text-align: center; padding: 16px;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">85 {{ $game->currency }}</div>
                            <div style="color: var(--text-secondary); font-size: 12px; margin-bottom: 8px;">(77 + 8 Bonus)</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 40px; height: 40px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 18px; font-weight: 700;">Rp. 23.600</div>
                        </div>
                    </div>
                    <div class="topup-option" data-amount="170 {{ $game->currency }} (154 + 16 Bonus)" data-price="47200">
                        <div style="text-align: center; padding: 16px;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">170 {{ $game->currency }}</div>
                            <div style="color: var(--text-secondary); font-size: 12px; margin-bottom: 8px;">(154 + 16 Bonus)</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 40px; height: 40px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 18px; font-weight: 700;">Rp. 47.200</div>
                        </div>
                    </div>
                    <div class="topup-option" data-amount="240 {{ $game->currency }} (217 + 23 Bonus)" data-price="70800">
                        <div style="text-align: center; padding: 16px;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">240 {{ $game->currency }}</div>
                            <div style="color: var(--text-secondary); font-size: 12px; margin-bottom: 8px;">(217 + 23 Bonus)</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 40px; height: 40px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 18px; font-weight: 700;">Rp. 70.800</div>
                        </div>
                    </div>
                    <div class="topup-option" data-amount="296 {{ $game->currency }} (256 + 40 Bonus)" data-price="76000">
                        <div style="text-align: center; padding: 16px;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">296 {{ $game->currency }}</div>
                            <div style="color: var(--text-secondary); font-size: 12px; margin-bottom: 8px;">(256 + 40 Bonus)</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 40px; height: 40px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 18px; font-weight: 700; margin-bottom: 4px;">Rp. 76.000</div>
                            <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                                <span style="background: #22c55e; color: white; font-size: 11px; padding: 2px 6px; border-radius: 4px; font-weight: 600;">-34%</span>
                                <span style="color: var(--text-muted); font-size: 12px; text-decoration: line-through;">Rp. 114.300</span>
                            </div>
                        </div>
                    </div>
                    <div class="topup-option" data-amount="408 {{ $game->currency }} (367 + 41 Bonus)" data-price="104500">
                        <div style="text-align: center; padding: 16px;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">408 {{ $game->currency }}</div>
                            <div style="color: var(--text-secondary); font-size: 12px; margin-bottom: 8px;">(367 + 41 Bonus)</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 40px; height: 40px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 18px; font-weight: 700; margin-bottom: 4px;">Rp. 104.500</div>
                            <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                                <span style="background: #22c55e; color: white; font-size: 11px; padding: 2px 6px; border-radius: 4px; font-weight: 600;">-10%</span>
                                <span style="color: var(--text-muted); font-size: 12px; text-decoration: line-through;">Rp. 115.500</span>
                            </div>
                        </div>
                    </div>
                    <div class="topup-option" data-amount="568 {{ $game->currency }} (503 + 65 Bonus)" data-price="142500">
                        <div style="text-align: center; padding: 16px;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">568 {{ $game->currency }}</div>
                            <div style="color: var(--text-secondary); font-size: 12px; margin-bottom: 8px;">(503 + 65 Bonus)</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 40px; height: 40px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 18px; font-weight: 700; margin-bottom: 4px;">Rp. 142.500</div>
                            <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                                <span style="background: #22c55e; color: white; font-size: 11px; padding: 2px 6px; border-radius: 4px; font-weight: 600;">-10%</span>
                                <span style="color: var(--text-muted); font-size: 12px; text-decoration: line-through;">Rp. 157.500</span>
                            </div>
                        </div>
                    </div>
                    <div class="topup-option" data-amount="875 {{ $game->currency }} (774 + 101 Bonus)" data-price="218500">
                        <div style="text-align: center; padding: 16px;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">875 {{ $game->currency }}</div>
                            <div style="color: var(--text-secondary); font-size: 12px; margin-bottom: 8px;">(774 + 101 Bonus)</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 40px; height: 40px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 18px; font-weight: 700; margin-bottom: 4px;">Rp. 218.500</div>
                            <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                                <span style="background: #22c55e; color: white; font-size: 11px; padding: 2px 6px; border-radius: 4px; font-weight: 600;">-33%</span>
                                <span style="color: var(--text-muted); font-size: 12px; text-decoration: line-through;">Rp. 328.300</span>
                            </div>
                        </div>
                    </div>
                    <div class="topup-option" data-amount="2010 {{ $game->currency }} (1708 + 302 Bonus)" data-price="475000">
                        <div style="text-align: center; padding: 16px;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">2010 {{ $game->currency }}</div>
                            <div style="color: var(--text-secondary); font-size: 12px; margin-bottom: 8px;">(1708 + 302 Bonus)</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 40px; height: 40px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 18px; font-weight: 700; margin-bottom: 4px;">Rp. 475.000</div>
                            <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                                <span style="background: #22c55e; color: white; font-size: 11px; padding: 2px 6px; border-radius: 4px; font-weight: 600;">-10%</span>
                                <span style="color: var(--text-muted); font-size: 12px; text-decoration: line-through;">Rp. 525.000</span>
                            </div>
                        </div>
                    </div>
                    <div class="topup-option" data-amount="4830 {{ $game->currency }} (4003 + 827 Bonus)" data-price="1140000">
                        <div style="text-align: center; padding: 16px;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">4830 {{ $game->currency }}</div>
                            <div style="color: var(--text-secondary); font-size: 12px; margin-bottom: 8px;">(4003 + 827 Bonus)</div>
                            <div style="margin: 12px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Diamond" style="width: 40px; height: 40px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 18px; font-weight: 700; margin-bottom: 4px;">Rp. 1.140.000</div>
                            <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                                <span style="background: #22c55e; color: white; font-size: 11px; padding: 2px 6px; border-radius: 4px; font-weight: 600;">-10%</span>
                                <span style="color: var(--text-muted); font-size: 12px; text-decoration: line-through;">Rp. 1.260.000</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Twilight Pass Section -->
            @if($game->slug === 'mobile-legends')
            <div class="category-section" id="twilight-pass" style="scroll-margin-top: 100px; margin-bottom: 48px;">
                <h2 style="font-size: 18px; font-weight: 700; margin-bottom: 16px; color: var(--text-primary);">🌙 Twilight Pass</h2>
                <div style="background: rgba(139, 92, 246, 0.1); border-left: 3px solid #8b5cf6; padding: 12px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <img src="{{ asset('images/currency/diamond.png') }}" alt="Twilight" style="width: 48px; height: 48px;">
                    <div>
                        <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 4px;">Twilight Pass</h3>
                        <p style="font-size: 13px; color: var(--text-secondary); margin: 0;">Mobile Legends Twilight Pass <strong>hanya bisa dibeli sekali per-user account</strong></p>
                    </div>
                </div>
                
                <div style="max-width: 300px;">
                    <div class="topup-option" data-amount="Twilight Pass" data-price="150000">
                        <div style="text-align: center; padding: 20px;">
                            <div style="font-weight: 700; font-size: 18px; margin-bottom: 12px;">Twilight Pass</div>
                            <div style="margin: 16px 0;">
                                <img src="{{ asset('images/currency/diamond.png') }}" alt="Twilight Pass" style="width: 64px; height: 64px;">
                            </div>
                            <div style="color: var(--text-muted); font-size: 12px; margin-bottom: 4px;">Dari</div>
                            <div style="color: #f43f5e; font-size: 24px; font-weight: 700; margin-bottom: 4px;">Rp. 150.000</div>
                            <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                                <span style="background: #22c55e; color: white; font-size: 11px; padding: 2px 6px; border-radius: 4px; font-weight: 600;">-30%</span>
                                <span style="color: var(--text-muted); font-size: 12px; text-decoration: line-through;">Rp. 214.300</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            </div>

            <!-- Weekly Diamond Section -->
            @if($game->slug === 'mobile-legends')
            <div class="category-section" id="weekly-diamond" style="scroll-margin-top: 100px; margin-bottom: 48px;">
                <h2 style="font-size: 18px; font-weight: 700; margin-bottom: 16px; color: var(--text-primary);">📅 Weekly Diamond</h2>
                <div style="text-align: center; padding: 32px; color: var(--text-secondary); background: rgba(255,255,255,0.02); border-radius: 12px; border: 2px dashed var(--border-color);">
                    <p>Weekly Diamond packages coming soon...</p>
                </div>
            </div>
            @endif
        </div>
        </div>
        </div>

        <!-- Step 3: Payment Methods -->
        <div class="step-card">
            <div class="step-header">
                <div class="step-number">3</div>
                <h2 class="step-title">Pilih Pembayaran</h2>
            </div>
            <div class="step-content">
            
            
            <div style="display: grid; gap: 12px;" id="payment-methods-container">
                <!-- QRIS -->
                <div class="payment-option-wrapper">
                    <div class="payment-option" data-payment-type="qris">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div style="font-weight: 600;">📱 QRIS (Semua E-Wallet)</div>
                            <svg class="expand-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </div>
                    </div>
                    <div class="payment-sub-options" style="display: none;">
                        <div class="payment-sub-option" data-sub-payment="QRIS">
                            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 8px 16px; border-radius: 6px; font-weight: 600; font-size: 14px;">QRIS</div>
                            <span style="font-size: 12px; color: var(--text-muted);">GoPay, OVO, DANA, ShopeePay, dll</span>
                        </div>
                    </div>
                </div>

                <!-- E-Wallet -->
                <div class="payment-option-wrapper">
                    <div class="payment-option" data-payment-type="ewallet">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div style="font-weight: 600;">💳 E-Wallet</div>
                            <svg class="expand-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </div>
                    </div>
                    <div class="payment-sub-options" style="display: none;">
                        <div class="payment-sub-option" data-sub-payment="GoPay">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/86/Gopay_logo.svg/512px-Gopay_logo.svg.png" alt="GoPay" style="height: 24px; object-fit: contain;">
                            <span>GoPay</span>
                        </div>
                        <div class="payment-sub-option" data-sub-payment="OVO">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/eb/Logo_ovo_purple.svg/512px-Logo_ovo_purple.svg.png" alt="OVO" style="height: 24px; object-fit: contain;">
                            <span>OVO</span>
                        </div>
                        <div class="payment-sub-option" data-sub-payment="DANA">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/72/Logo_dana_blue.svg/512px-Logo_dana_blue.svg.png" alt="DANA" style="height: 24px; object-fit: contain;">
                            <span>DANA</span>
                        </div>
                        <div class="payment-sub-option" data-sub-payment="ShopeePay">
                            <div style="background: #ee4d2d; color: white; padding: 4px 12px; border-radius: 6px; font-weight: 600; font-size: 14px;">ShopeePay</div>
                        </div>
                    </div>
                </div>

                <!-- Bank Transfer -->
                <div class="payment-option-wrapper">
                    <div class="payment-option" data-payment-type="bank">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div style="font-weight: 600;">🏦 Transfer Bank</div>
                            <svg class="expand-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </div>
                    </div>
                    <div class="payment-sub-options" style="display: none;">
                        <div class="payment-sub-option" data-sub-payment="BCA">
                            <div style="background: #003d99; color: white; padding: 4px 16px; border-radius: 6px; font-weight: 700; font-size: 16px;">BCA</div>
                        </div>
                        <div class="payment-sub-option" data-sub-payment="Mandiri">
                            <div style="background: #003d99; color: #f9d84a; padding: 4px 12px; border-radius: 6px; font-weight: 700; font-size: 14px;">MANDIRI</div>
                        </div>
                        <div class="payment-sub-option" data-sub-payment="BNI">
                            <div style="background: #ed8b00; color: white; padding: 4px 16px; border-radius: 6px; font-weight: 700; font-size: 16px;">BNI</div>
                        </div>
                        <div class="payment-sub-option" data-sub-payment="BRI">
                            <div style="background: #004b9b; color: white; padding: 4px 16px; border-radius: 6px; font-weight: 700; font-size: 16px;">BRI</div>
                        </div>
                    </div>
                </div>

                <!-- Minimarket -->
                <div class="payment-option-wrapper">
                    <div class="payment-option" data-payment-type="minimarket">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div style="font-weight: 600;">🛒 Minimarket</div>
                            <svg class="expand-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </div>
                    </div>
                    <div class="payment-sub-options" style="display: none;">
                        <div class="payment-sub-option" data-sub-payment="Indomaret">
                            <div style="background: #ffd200; color: #003d99; padding: 4px 12px; border-radius: 6px; font-weight: 700; font-size: 14px;">INDOMARET</div>
                        </div>
                        <div class="payment-sub-option" data-sub-payment="Alfamart">
                            <div style="background: #e30613; color: white; padding: 4px 12px; border-radius: 6px; font-weight: 700; font-size: 14px;">ALFAMART</div>
                        </div>
                        <div class="payment-sub-option" data-sub-payment="Alfamidi">
                            <div style="background: #ff6b00; color: white; padding: 4px 12px; border-radius: 6px; font-weight: 700; font-size: 14px;">ALFAMIDI</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
            </div>
        </div>
        </div>

        <!-- CTA Button -->
        <button style="width: 100%; background: linear-gradient(135deg, var(--accent-gradient-start), var(--accent-gradient-end)); color: white; border: none; padding: 16px; border-radius: 12px; font-weight: 700; font-size: 16px; cursor: pointer; transition: all 0.3s ease;" 
                onmouseover="this.style.transform='scale(1.02)'; this.style.boxShadow='0 8px 24px rgba(88, 101, 242, 0.5)'" 
                onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'">
            Beli Sekarang
        </button>

        <div style="text-align: center; margin-top: 24px;">
            <a href="{{ route('home') }}" style="color: var(--accent-primary); text-decoration: none; font-weight: 600;">
                ← Kembali ke halaman utama
            </a>
        </div>
    </div>
</div>

<style>
.topup-option {
    background: var(--bg-secondary);
    padding: 16px;
    border-radius: 12px;
    border: 2px solid var(--border-color);
    cursor: pointer;
    transition: all 0.3s ease;
}

.topup-option:hover {
    border-color: var(--accent-primary);
    background: var(--bg-card-hover);
    transform: translateY(-2px);
}

.payment-option {
    background: var(--bg-secondary);
    padding: 16px;
    border-radius: 12px;
    border: 2px solid var(--border-color);
    cursor: pointer;
    transition: all 0.3s ease;
}

.payment-option:hover {
    border-color: var(--accent-primary);
    background: var(--bg-card-hover);
    transform: translateX(4px);
}
</style>
@include('game.show_script')
@endsection
