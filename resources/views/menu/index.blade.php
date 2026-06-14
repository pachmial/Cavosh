@extends('layouts.app')
@section('title', 'Menu')

@section('content')
<div class="app-container">
    <!-- Sidebar / Header -->
    <div class="top-bar">
        <div class="top-bar-left">
            <a href="{{ route('login') }}" class="back-btn">
                <i class="fa-solid fa-chevron-left"></i>
            </a>
        </div>
        <div class="top-bar-center">
            <div class="brand-logo-sm"><i class="fa-solid fa-mug-hot"></i></div>
            <div>
                <h2 class="brand-title-sm">Cavosh</h2>
                <p class="brand-sub">Have a Nice Day!</p>
            </div>
        </div>
<div class="top-bar-right">
    <div class="customer-info" style="position: relative;">
        <span class="customer-name" id="userBtn" onclick="toggleDropdown()" style="cursor: pointer;">
            <i class="fa-solid fa-user"></i> {{ $customerName }} <i class="fa-solid fa-chevron-down" style="font-size:11px;"></i>
        </span>
        <span class="table-badge">Meja {{ $tableNumber }}</span>

        {{-- Dropdown Logout --}}
        <div id="logoutDropdown" style="
            display: none; position: absolute; top: calc(100% + 8px); right: 0;
            background: white; border-radius: 10px; min-width: 160px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15); z-index: 999;
        ">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" style="
                    width: 100%; padding: 12px 16px; background: none; border: none;
                    color: #e53935; font-size: 14px; cursor: pointer; text-align: left;
                    display: flex; align-items: center; gap: 8px;
                ">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </div>
</div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Menu Panel -->
        <div class="menu-panel">
            <!-- Category Tabs -->
            <div class="category-tabs">
                <button class="tab-btn active" data-category="food">
                    <i class="fa-solid fa-utensils"></i> Food
                </button>
                <button class="tab-btn" data-category="drink">
                    <i class="fa-solid fa-coffee"></i> Drink
                </button>
            </div>

            <!-- Menu Grid -->
            <div class="menu-grid" id="menuGrid">
                <div class="loading-state">
                    <i class="fa-solid fa-spinner fa-spin"></i> Memuat menu...
                </div>
            </div>
        </div>

        <!-- Cart Panel -->
        <div class="cart-panel">
            <div class="cart-header">
                <h3><i class="fa-solid fa-basket-shopping"></i> Pesanan Saya</h3>
                <span class="cart-count" id="cartCount">0 item</span>
            </div>

            <div class="cart-items" id="cartItems">
                <div class="cart-empty">
                    <i class="fa-solid fa-mug-hot"></i>
                    <p>Belum ada pesanan</p>
                </div>
            </div>

            <div class="cart-footer">
                <div class="cart-total">
                    <span>Total</span>
                    <span id="cartTotal">Rp. 0</span>
                </div>
                <button class="btn-checkout" id="btnCheckout" disabled>
                    <i class="fa-solid fa-check-circle"></i> Konfirmasi Pembayaran
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden form for checkout -->
<form id="checkoutForm" action="{{ route('order.confirm') }}" method="GET" style="display:none">
    <input type="hidden" name="items" id="checkoutItems">
</form>



@endsection

@push('scripts')
<script src="{{ asset('js/menu.js') }}"></script>
@endpush
