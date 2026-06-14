@extends('layouts.app')
@section('title', 'Pesanan Berhasil')

@section('content')
<div class="app-container">
    <div class="top-bar">
        <div class="top-bar-left"></div>
        <div class="top-bar-center">
            <div class="brand-logo-sm"><i class="fa-solid fa-mug-hot"></i></div>
            <div>
                <h2 class="brand-title-sm">Cavosh</h2>
                <p class="brand-sub">Have a nice day!</p>
            </div>
        </div>
        <div class="top-bar-right"></div>
    </div>

    <div class="thankyou-layout">
        <!-- Left panel -->
        <div class="thankyou-left">
            <div class="success-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <h2>Terima kasih atas pesanannya!</h2>
            <p>Pesanan Anda sedang kami proses. Silakan tunjukkan QR code ini kepada kasir.</p>

            <div class="order-summary-small">
                <div class="info-row">
                    <span>Order #</span>
                    <strong>{{ $order->order_number }}</strong>
                </div>
                <div class="info-row">
                    <span>Nama</span>
                    <strong>{{ $order->customer_name }}</strong>
                </div>
                <div class="info-row">
                    <span>Meja</span>
                    <strong>{{ $order->table_number }}</strong>
                </div>
                <div class="info-row highlight">
                    <span>Total</span>
                    <strong>{{ $order->formatted_total }}</strong>
                </div>
            </div>

            <a href="{{ route('menu') }}" class="btn-new-order">
                <i class="fa-solid fa-plus"></i> Pesan Lagi
            </a>
        </div>

        <!-- Right panel - QR -->
        <div class="thankyou-right">
            <div class="qr-card">
                <div class="qr-title">
                    <i class="fa-solid fa-qrcode"></i> QR Pembayaran
                </div>
                <!-- QR Code generated via Google Charts API -->
                <div class="qr-image">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($order->order_number . '|' . $order->customer_name . '|Rp.' . $order->total_price) }}"
                         alt="QR Code {{ $order->order_number }}">
                </div>
                <div class="qr-amount">
                    <span>Total</span>
                    <strong>{{ $order->formatted_total }}</strong>
                </div>
                <p class="qr-note">
                    <i class="fa-solid fa-clock"></i>
                    Please wait at the table
                </p>
            </div>

            <!-- Receipt Preview -->
            <div class="receipt-preview">
                <h4>Rincian Pesanan</h4>
                @foreach($order->items as $item)
                <div class="receipt-row">
                    <span>{{ $item->menu_name }} x{{ $item->qty }}</span>
                    <span>{{ $item->formatted_subtotal }}</span>
                </div>
                @endforeach
                <div class="receipt-row total">
                    <strong>Total</strong>
                    <strong>{{ $order->formatted_total }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Overlay Pembayaran Berhasil --}}
<div id="paymentSuccess" style="
    display: none;
    position: fixed; inset: 0; z-index: 9999;
    background: #2d9c8a;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: white;
    text-align: center;
    padding: 2rem;
">
    <div style="
        background: white;
        border-radius: 20px;
        padding: 2rem 2.5rem;
        max-width: 360px;
        width: 100%;
        color: #333;
        box-shadow: 0 8px 40px rgba(0,0,0,0.2);
    ">
        {{-- Ikon centang --}}
        <div style="
            width: 60px; height: 60px; border-radius: 50%;
            background: #e8f5e9; margin: 0 auto 1rem;
            display: flex; align-items: center; justify-content: center;
        ">
            <i class="fa-solid fa-check" style="color: #43a047; font-size: 28px;"></i>
        </div>

        <p style="font-size: 13px; color: #888; margin-bottom: 4px;">Pembayaran berhasil!</p>
        <h2 style="font-size: 28px; font-weight: 700; color: #2d9c8a; margin: 0 0 1.5rem;">
            {{ $order->formatted_total }}
        </h2>

        <div style="
            background: #f9f9f9; border-radius: 12px;
            padding: 1rem 1.25rem; text-align: left; margin-bottom: 1rem;
        ">
            <p style="font-size: 12px; color: #888; margin: 0 0 8px; font-weight: 600;">Detail Pembayaran</p>
            <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px;">
                <span style="color: #888;">Order #</span>
                <span style="font-weight: 600;">{{ $order->order_number }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px;">
                <span style="color: #888;">Status</span>
                <span style="color: #43a047; font-weight: 600;">
                    <i class="fa-solid fa-circle" style="font-size: 8px;"></i> Berhasil
                </span>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px;">
                <span style="color: #888;">Nama</span>
                <span style="font-weight: 600;">{{ $order->customer_name }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 13px;">
                <span style="color: #888;">Total Payment</span>
                <span style="font-weight: 600;">{{ $order->formatted_total }}</span>
            </div>
        </div>

        <a href="{{ route('menu') }}" style="
            display: block; background: #ffc107; color: #333;
            padding: 12px; border-radius: 10px; font-weight: 600;
            text-decoration: none; font-size: 14px;
        ">
            <i class="fa-solid fa-plus"></i> Pesan Lagi
        </a>
    </div>
</div>

@push('scripts')
<script>
(function() {
    const orderId = {{ $order->id }};

    // Kalau status sudah done saat halaman dibuka, langsung tampilkan
    @if($order->status === 'done')
        showSuccess();
    @endif

    // Polling setiap 3 detik
    const interval = setInterval(async () => {
        try {
            const res = await fetch(`/order/${orderId}/status`);
            const data = await res.json();
            if (data.status === 'done') {
                clearInterval(interval);
                showSuccess();
            }
        } catch(e) {}
    }, 3000);

    function showSuccess() {
        const overlay = document.getElementById('paymentSuccess');
        overlay.style.display = 'flex';
        // Animasi muncul
        overlay.style.opacity = '0';
        overlay.style.transition = 'opacity 0.5s ease';
        setTimeout(() => { overlay.style.opacity = '1'; }, 50);
    }
})();
</script>
@endpush

@endsection
