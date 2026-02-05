@extends('layouts.app')

@section('title', 'Pembayaran Gagal - TopUp Games')

@section('content')
<div class="container" style="min-height: 60vh; display: flex; align-items: center; justify-content: center; padding: 40px 20px;">
    <div style="text-align: center; max-width: 400px; width: 100%; background: var(--bg-card); padding: 40px; border-radius: 24px; border: 1px solid var(--border-color); box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
        
        <!-- Error Icon (Animated) -->
        <div class="error-icon-wrapper" style="width: 100px; height: 100px; background: rgba(244, 63, 94, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; position: relative;">
            <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#f43f5e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="sad-face-icon">
                <circle cx="12" cy="12" r="10"></circle>
                <path d="M16 16s-1.5-2-4-2-4 2-4 2"></path>
                <line x1="9" y1="9" x2="9.01" y2="9"></line>
                <line x1="15" y1="9" x2="15.01" y2="9"></line>
            </svg>
        </div>
        
        <style>
            .sad-face-icon {
                animation: popUp 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
            }
            @keyframes popUp {
                0% { transform: scale(0.5); opacity: 0; }
                60% { transform: scale(1.1); opacity: 1; }
                100% { transform: scale(1); opacity: 1; }
            }
        </style>

        <h1 style="font-size: 24px; font-weight: 800; margin-bottom: 12px; color: var(--text-primary);">Pembayaran Gagal</h1>
        
        <p style="color: var(--text-secondary); margin-bottom: 32px; line-height: 1.6;">
            Maaf, transaksi Anda tidak dapat diproses saat ini. Silakan coba lagi atau gunakan metode pembayaran lain.
        </p>

        <!-- Order ID (Demo) -->
        <div style="background: var(--bg-secondary); padding: 12px; border-radius: 12px; margin-bottom: 24px; font-family: monospace; color: var(--text-muted); font-size: 13px;">
            Order ID: DEMO-FAILED-123
        </div>

        <div style="display: flex; flex-direction: column; gap: 12px;">
            <a href="{{ route('home') }}" style="background: var(--accent-primary); color: white; padding: 14px; border-radius: 12px; font-weight: 600; text-decoration: none; display: block; transition: all 0.3s;">
                Coba Lagi
            </a>
            
            <a href="https://wa.me/" target="_blank" style="background: transparent; border: 1px solid var(--border-color); color: var(--text-primary); padding: 14px; border-radius: 12px; font-weight: 600; text-decoration: none; display: block; transition: all 0.3s;">
                Hubungi Bantuan
            </a>
        </div>
    </div>
</div>
@endsection
