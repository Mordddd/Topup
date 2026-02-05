@extends('layouts.app')

@section('title', 'Pembayaran Berhasil - TopUp Games')

@section('content')
<style>
    /* Success Page Styles */
    .success-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        animation: fadeIn 0.3s ease;
    }

    .success-popup {
        background: var(--bg-card);
        border-radius: 24px;
        padding: 40px;
        text-align: center;
        max-width: 400px;
        width: 90%;
        border: 1px solid var(--border-color);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        animation: popIn 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes popIn {
        0% { transform: scale(0.5); opacity: 0; }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); opacity: 1; }
    }

    /* Animated Checkmark */
    .checkmark-circle {
        width: 120px;
        height: 120px;
        margin: 0 auto 24px;
        position: relative;
    }

    .checkmark-circle svg {
        width: 100%;
        height: 100%;
    }

    .checkmark-circle .circle {
        stroke: #22c55e;
        stroke-width: 3;
        fill: none;
        stroke-dasharray: 314;
        stroke-dashoffset: 314;
        animation: drawCircle 0.6s ease forwards;
        animation-delay: 0.2s;
    }

    .checkmark-circle .checkmark {
        stroke: #22c55e;
        stroke-width: 4;
        fill: none;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-dasharray: 50;
        stroke-dashoffset: 50;
        animation: drawCheck 0.4s ease forwards;
        animation-delay: 0.8s;
    }

    @keyframes drawCircle {
        to { stroke-dashoffset: 0; }
    }

    @keyframes drawCheck {
        to { stroke-dashoffset: 0; }
    }

    /* Pulse Effect */
    .pulse-ring {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 120px;
        height: 120px;
        border: 3px solid #22c55e;
        border-radius: 50%;
        opacity: 0;
        animation: pulse 1.5s ease-out infinite;
        animation-delay: 1.2s;
    }

    @keyframes pulse {
        0% { transform: translate(-50%, -50%) scale(1); opacity: 0.8; }
        100% { transform: translate(-50%, -50%) scale(1.5); opacity: 0; }
    }

    .success-title {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .success-subtitle {
        font-size: 16px;
        color: var(--text-secondary);
        margin-bottom: 32px;
    }

    .order-details {
        background: var(--bg-secondary);
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
        text-align: left;
    }

    .order-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid var(--border-color);
    }

    .order-row:last-child {
        border-bottom: none;
    }

    .order-label {
        color: var(--text-muted);
        font-size: 14px;
    }

    .order-value {
        color: var(--text-primary);
        font-weight: 600;
        font-size: 14px;
    }

    .success-amount {
        font-size: 32px;
        font-weight: 700;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 24px;
    }

    .success-buttons {
        display: flex;
        gap: 12px;
        flex-direction: column;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--accent-gradient-start), var(--accent-gradient-end));
        color: white;
        border: none;
        padding: 14px 28px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(88, 101, 242, 0.4);
    }

    .btn-secondary {
        background: transparent;
        color: var(--text-secondary);
        border: 2px solid var(--border-color);
        padding: 12px 28px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-secondary:hover {
        border-color: var(--accent-primary);
        color: var(--accent-primary);
    }

    /* Confetti Animation */
    .confetti {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        pointer-events: none;
        z-index: 999;
        overflow: hidden;
    }

    .confetti-piece {
        position: absolute;
        width: 12px;
        height: 12px;
        top: -20px;
        animation: confettiFall 3s ease-out forwards;
    }

    @keyframes confettiFall {
        0% { transform: translateY(0) rotate(0deg); opacity: 1; }
        100% { transform: translateY(100vh) rotate(720deg); opacity: 0; }
    }

    /* Mobile Responsive */
    @media (max-width: 480px) {
        .success-popup {
            padding: 24px 20px;
            margin: 16px;
        }

        .checkmark-circle {
            width: 80px;
            height: 80px;
            margin-bottom: 16px;
        }

        .pulse-ring {
            width: 80px;
            height: 80px;
        }

        .success-title {
            font-size: 22px;
        }

        .success-subtitle {
            font-size: 14px;
            margin-bottom: 20px;
        }

        .success-amount {
            font-size: 24px;
        }

        .order-details {
            padding: 16px;
        }

        .btn-primary, .btn-secondary {
            padding: 12px 20px;
            font-size: 14px;
        }
    }
</style>

<!-- Confetti Animation -->
<div class="confetti" id="confetti"></div>

<!-- Success Popup -->
<div class="success-overlay">
    <div class="success-popup">
        <!-- Animated Checkmark -->
        <div class="checkmark-circle">
            <div class="pulse-ring"></div>
            <svg viewBox="0 0 100 100">
                <circle class="circle" cx="50" cy="50" r="45"/>
                <polyline class="checkmark" points="25,52 42,68 75,35"/>
            </svg>
        </div>

        <h1 class="success-title">Pembayaran Berhasil!</h1>
        <p class="success-subtitle">Terima kasih atas pembelian Anda</p>

        <div class="success-amount">{{ $order->formatted_price }}</div>

        <div class="order-details">
            <div class="order-row">
                <span class="order-label">Order ID</span>
                <span class="order-value">#{{ $order->order_number }}</span>
            </div>
            <div class="order-row">
                <span class="order-label">Game</span>
                <span class="order-value">{{ $order->game->name }}</span>
            </div>
            <div class="order-row">
                <span class="order-label">Item</span>
                <span class="order-value">{{ $order->item_name }}</span>
            </div>
            <div class="order-row">
                <span class="order-label">User ID</span>
                <span class="order-value">{{ $order->user_game_id }}{{ $order->server ? ' ('.$order->server.')' : '' }}</span>
            </div>
            <div class="order-row">
                <span class="order-label">Status</span>
                <span class="order-value" style="color: #22c55e;">✓ Sukses</span>
            </div>
        </div>

        <div class="success-buttons">
            <a href="{{ route('home') }}" class="btn-primary">
                Kembali ke Beranda
            </a>
            <a href="{{ route('payment.status', $order->order_number) }}" class="btn-secondary">
                Lihat Detail Pesanan
            </a>
        </div>
    </div>
</div>

<script>
// Generate Confetti
document.addEventListener('DOMContentLoaded', function() {
    const confettiContainer = document.getElementById('confetti');
    const colors = ['#22c55e', '#f43f5e', '#3b82f6', '#eab308', '#8b5cf6', '#ec4899'];
    
    for (let i = 0; i < 50; i++) {
        const confetti = document.createElement('div');
        confetti.className = 'confetti-piece';
        confetti.style.left = Math.random() * 100 + '%';
        confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
        confetti.style.animationDelay = Math.random() * 2 + 's';
        confetti.style.animationDuration = (Math.random() * 2 + 2) + 's';
        confetti.style.borderRadius = Math.random() > 0.5 ? '50%' : '2px';
        confettiContainer.appendChild(confetti);
    }

    // Remove confetti after animation
    setTimeout(() => {
        confettiContainer.innerHTML = '';
    }, 5000);
});
</script>
@endsection
