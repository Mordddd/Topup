<script>
    let selectedPackage = null;
    let selectedPayment = null;
    let selectedSubPayment = null;

    // Package Selection
    document.querySelectorAll('.topup-option').forEach(option => {
        option.addEventListener('click', function() {
            // Remove active class from all
            document.querySelectorAll('.topup-option').forEach(opt => {
                opt.style.borderColor = 'var(--border-color)';
                opt.style.background = 'var(--bg-secondary)';
            });

            // Add active class to clicked
            this.style.borderColor = 'var(--accent-primary)';
            this.style.background = 'rgba(88, 101, 242, 0.1)';

            selectedPackage = {
                amount: this.dataset.amount,
                price: this.dataset.price
            };
        });
    });

    // Payment Selection
    document.querySelectorAll('.payment-option').forEach(option => {
        option.addEventListener('click', function() {
            // Toggle sub-options
            const wrapper = this.parentElement;
            const subOptions = wrapper.querySelector('.payment-sub-options');
            const icon = this.querySelector('.expand-icon');

            // Close others
            document.querySelectorAll('.payment-sub-options').forEach(el => {
                if (el !== subOptions) el.style.display = 'none';
            });
            document.querySelectorAll('.expand-icon').forEach(el => {
                if (el !== icon) el.style.transform = 'rotate(0deg)';
            });

            // Toggle current
            if (subOptions) {
                const isHidden = subOptions.style.display === 'none';
                subOptions.style.display = isHidden ? 'grid' : 'none';
                icon.style.transform = isHidden ? 'rotate(180deg)' : 'rotate(0deg)';
                
                // If it's a direct selection (like QRIS main button acting as selection)
                if (this.dataset.paymentType === 'qris') {
                   selectPaymentMethod(this, 'qris', 'QRIS');
                }
            } else {
                // Direct selection
                 selectPaymentMethod(this, this.dataset.paymentType);
            }
        });
    });

    document.querySelectorAll('.payment-sub-option').forEach(option => {
        option.addEventListener('click', function(e) {
            e.stopPropagation();
            const parentType = this.closest('.payment-option-wrapper').querySelector('.payment-option').dataset.paymentType;
            selectPaymentMethod(this, parentType, this.dataset.subPayment);
        });
    });

    function selectPaymentMethod(element, category, method = null) {
        // Reset styles
        document.querySelectorAll('.payment-option, .payment-sub-option').forEach(opt => {
            opt.style.borderColor = 'var(--border-color)';
        });

        // Highlight selection
        element.style.borderColor = 'var(--accent-primary)';
        
        selectedPayment = category;
        selectedSubPayment = method || category;
    }

    // Check Username
    function checkUsername() {
        const userId = document.getElementById('user-uid').value;
        const zoneId = document.getElementById('user-zone') ? document.getElementById('user-zone').value : '';
        const gameSlug = '{{ $game->slug }}';

        if (!userId) {
            alert('Mohon isi User ID terlebih dahulu');
            return;
        }

        const btn = event.target;
        const originalText = btn.innerText;
        btn.innerText = 'Memuat...';
        btn.disabled = true;

        fetch('{{ route('game.check-id') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                user_id: userId,
                zone_id: zoneId,
                game_slug: gameSlug
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById('username-display').innerText = data.username;
            } else {
                alert('User tidak ditemukan');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Gagal mengecek ID');
        })
        .finally(() => {
            btn.innerText = originalText;
            btn.disabled = false;
        });
    }

    // Buy Now
    // Attach to button
    document.querySelector('button[onmouseover]').onclick = function() {
        buyNow();
    };

    function buyNow() {
        const userId = document.getElementById('user-uid').value;
        const zoneId = document.getElementById('user-zone') ? document.getElementById('user-zone').value : '';
        const email = document.getElementById('user-email').value;

        if (!userId) {
            alert('Mohon isi User ID');
            document.getElementById('user-uid').focus();
            return;
        }

        if (!email) {
            alert('Mohon isi Email');
            document.getElementById('user-email').focus();
            return;
        }

        if (!selectedPackage) {
            alert('Mohon pilih nominal top up');
            document.getElementById('diamond').scrollIntoView({ behavior: 'smooth' });
            return;
        }

        if (!selectedPayment) {
            alert('Mohon pilih metode pembayaran');
            document.getElementById('payment-methods-container').scrollIntoView({ behavior: 'smooth' });
            return;
        }

        // Create form
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("payment.create") }}';

        const inputs = {
            _token: '{{ csrf_token() }}',
            game_id: '{{ $game->id }}',
            user_game_id: zoneId ? `${userId} (${zoneId})` : userId,
            user_zone: zoneId,
            item_name: selectedPackage.amount,
            amount: 1, 
            price: selectedPackage.price,
            payment_method: selectedSubPayment || selectedPayment,
            payment_category: selectedPayment,
            customer_email: email
        };

        for (const [key, value] of Object.entries(inputs)) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            form.appendChild(input);
        }

        document.body.appendChild(form);
        form.submit();
    }
</script>
