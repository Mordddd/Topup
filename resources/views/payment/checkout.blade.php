@extends('layouts.app')

@section('title', 'Checkout - ' . $order->game->name)

@section('content')
<div class="checkout-container">
    <!-- Order Header -->
    <div class="order-header">
        <div class="order-header-content">
            <div class="order-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 11l3 3L22 4"></path>
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                </svg>
            </div>
            <div>
                <div class="order-label">Nomor Pesanan</div>
                <div class="order-number-display">
                    <span id="order-number">{{ $order->order_number }}</span>
                    <button class="copy-btn" onclick="copyOrderNumber()">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="order-status-badge {{ $order->status }}">
            {{ strtoupper($order->status) }}
        </div>
    </div>

    <div class="checkout-grid">
        <!-- Left Side - Payment Info -->
        <div class="checkout-main">
            <!-- Game Info Card -->
            <div class="game-info-card">
                <img src="{{ asset($order->game->image_url) }}" alt="{{ $order->game->name }}" class="game-thumbnail">
                <div class="game-info-text">
                    <h3>{{ $order->game->name }}</h3>
                    <span class="game-category-badge">{{ $order->game->category->name }}</span>
                </div>
            </div>

            <!-- Payment Status -->
            @if($order->status === 'pending')
            <div class="payment-status-card">
                <div class="status-icon-wrapper">
                    <div class="status-icon waiting">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                </div>
                <h2>Menunggu Pembayaran</h2>
                <div class="countdown-timer" id="countdown-timer">
                    <div class="timer-box">
                        <span class="timer-value" id="hours">0</span>
                        <span class="timer-label">Jam</span>
                    </div>
                    <div class="timer-box">
                        <span class="timer-value" id="minutes">59</span>
                        <span class="timer-label">Menit</span>
                    </div>
                    <div class="timer-box">
                        <span class="timer-value" id="seconds">50</span>
                        <span class="timer-label">Detik</span>
                    </div>
                </div>

                <!-- QR Code for QRIS -->
                @if($order->payment_category === 'qris' && $order->qr_code_url)
                <div class="qr-code-section">
                    <div class="qr-code-wrapper">
                        <img src="{{ $order->qr_code_url }}" alt="QR Code" class="qr-code-image">
                    </div>
                    <button class="btn-download-qr">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        Unduh Kode QR
                    </button>
                </div>
                @endif

                <!-- Payment Instructions -->
                <div class="payment-instructions">
                    <h4>Cara Pembayaran:</h4>
                    @if($order->payment_category === 'qris')
                    <ol>
                        <li>Buka aplikasi e-wallet Anda (GoPay, OVO, DANA, dll)</li>
                        <li>Pilih menu Scan QR atau Bayar</li>
                        <li>Scan kode QR di atas</li>
                        <li>Pastikan nominal sudah sesuai</li>
                        <li>Konfirmasi pembayaran</li>
                    </ol>
                    @elseif($order->payment_category === 'ewallet')
                    <ol>
                        <li>Buka aplikasi {{ $order->payment_method }}</li>
                        <li>Pilih menu Transfer atau Kirim</li>
                        <li>Masukkan nomor tujuan yang tertera</li>
                        <li>Masukkan nominal Rp {{ number_format($order->price, 0, ',', '.') }}</li>
                        <li>Konfirmasi pembayaran</li>
                    </ol>
                    @elseif($order->payment_category === 'bank')
                    <ol>
                        <li>Transfer ke rekening {{ strtoupper($order->payment_method) }}</li>
                        <li>Nomor rekening: 1234567890</li>
                        <li>Nominal: Rp {{ number_format($order->price, 0, ',', '.') }}</li>
                        <li>Simpan bukti transfer</li>
                    </ol>
                    @endif
                </div>
                </div>

                <!-- Demo Button -->
                <div style="margin-top: 24px; text-align: center;">
                    <a href="{{ route('payment.confirm', $order->order_number) }}" class="btn-primary" style="width: 100%; display: block; text-align: center; text-decoration: none;">
                        Konfirmasi Pembayaran (Demo)
                    </a>
                    <p style="font-size: 12px; color: var(--text-muted); margin-top: 8px;">Tombol ini hanya untuk demo</p>
                </div>
            </div>
            @elseif($order->status === 'completed')
            <div class="payment-status-card success">
                <div class="status-icon-wrapper">
                    <div class="status-icon success">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                </div>
                <h2>Pembayaran Berhasil!</h2>
                <p>Top-up Anda sedang diproses dan akan masuk dalam 1-5 menit.</p>
            </div>
            @endif

            <!-- Security Notice -->
            <div class="security-notice">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                </svg>
                <span>Transaksi Aman - Setiap pembelian pada produk pilihan anda adalah aman dan legal. Anda mendapatkan dukungan penuh dari tim Vocagame di setiap transaksi.</span>
            </div>
        </div>

        <!-- Right Side - Order Details -->
        <div class="checkout-sidebar">
            <div class="order-details-card">
                <h3>Detail Pesanan</h3>
                
                <div class="detail-row">
                    <span class="detail-label">Tanggal Pembelian</span>
                    <span class="detail-value">{{ $order->created_at->format('d F Y H:i') }}</span>
                </div>

                <div class="detail-separator"></div>

                <div class="detail-row">
                    <span class="detail-label">Item</span>
                    <span class="detail-value">{{ $order->item_name }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Harga</span>
                    <span class="detail-value price">Rp {{ number_format($order->price, 0, ',', '.') }}</span>
                </div>

                <div class="detail-separator"></div>

                <div class="detail-row">
                    <span class="detail-label">USER_ID</span>
                    <span class="detail-value">{{ $order->user_game_id }}</span>
                </div>

                @if($order->server)
                <div class="detail-row">
                    <span class="detail-label">Zone ID</span>
                    <span class="detail-value">{{ $order->server }}</span>
                </div>
                @endif

                <div class="detail-separator"></div>

                <div class="detail-row">
                    <span class="detail-label">Username</span>
                    <span class="detail-value">{{ $order->user_game_id }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Metode Pembayaran</span>
                    <span class="detail-value payment-method">
                        {{ strtoupper($order->payment_method) }}
                    </span>
                </div>

                @if($order->customer_email)
                <div class="detail-separator"></div>
                <div class="detail-row">
                    <span class="detail-label">Email</span>
                    <span class="detail-value">{{ $order->customer_email }}</span>
                </div>
                @endif

                <div class="detail-separator thick"></div>

                <div class="detail-row total">
                    <span class="detail-label">Total</span>
                    <span class="detail-value">Rp {{ number_format($order->price, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Help Chat -->
            <div class="help-chat">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
                <div>
                    <div class="help-title">Hello!</div>
                    <div class="help-subtitle">Need help? Chat with us now!</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Copy order number
function copyOrderNumber() {
    const orderNumber = document.getElementById('order-number').textContent;
    navigator.clipboard.writeText(orderNumber).then(() => {
        alert('Nomor pesanan berhasil disalin!');
    });
}

// Countdown timer
// Use server-side timestamp to avoid timezone issues
const expiresAt = {{ $order->expires_at->timestamp * 1000 }};

const countdownInterval = setInterval(() => {
    const now = new Date().getTime();
    const distance = expiresAt - now;

    if (distance < 0) {
        clearInterval(countdownInterval);
        document.getElementById('hours').textContent = '0';
        document.getElementById('minutes').textContent = '0';
        document.getElementById('seconds').textContent = '0';
        // Check status one last time then reload
        checkStatus();
        return;
    }

    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    document.getElementById('hours').textContent = hours;
    document.getElementById('minutes').textContent = minutes;
    document.getElementById('seconds').textContent = seconds;
}, 1000);

// Failure Modal
<div id="failure-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000; justify-content: center; align-items: center;">
    <div style="background: var(--bg-card); padding: 32px; border-radius: 20px; text-align: center; max-width: 320px; animation: popIn 0.3s ease;">
        <div style="font-size: 64px; margin-bottom: 16px; animation: shake 0.5s ease infinite;">:(</div>
        <h2 style="margin-bottom: 8px;">Pembayaran Gagal</h2>
        <p style="color: var(--text-secondary); margin-bottom: 24px;">Waktu pembayaran telah habis atau terjadi kesalahan.</p>
        <button onclick="location.reload()" style="background: var(--accent-primary); color: white; border: none; padding: 12px 24px; border-radius: 12px; font-weight: 700; cursor: pointer;">Coba Lagi</button>
    </div>
</div>
<style>
@keyframes popIn { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }
@keyframes shake { 0%, 100% { transform: rotate(0deg); } 25% { transform: rotate(-10deg); } 75% { transform: rotate(10deg); } }
</style>

<script>
// Check order status
function checkStatus() {
    fetch('{{ route('payment.status', $order->order_number) }}')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'completed') {
                window.location.href = '{{ route('payment.success', $order->order_number) }}';
            } else if (data.status === 'expired') {
                document.getElementById('failure-modal').style.display = 'flex';
                // Stop timer
                clearInterval(countdownInterval);
            }
        })
        .catch(error => console.error('Error checking status:', error));
}

// Poll every 5 seconds
setInterval(checkStatus, 5000);
</script>
@endsection
