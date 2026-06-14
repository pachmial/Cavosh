@extends('layouts.app')
@section('title', 'Konfirmasi Pesanan')

@section('content')
<div class="app-container">
    <div class="top-bar">
        <div class="top-bar-left">
            <a href="{{ route('menu') }}" class="back-btn">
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
        <div class="top-bar-right"></div>
    </div>

    <div class="confirm-layout">
        <!-- Left: Order Summary -->
        <div class="confirm-left">
            <div class="section-card">
                <h3 class="section-title">
                    <i class="fa-solid fa-receipt"></i> Detail Pesanan
                </h3>
                <div class="confirm-items">
                    @foreach($cartItems as $item)
                    <div class="confirm-item">
                        <div class="confirm-item-img">
                            <i class="fa-solid fa-{{ $item['category'] === 'drink' ? 'mug-hot' : 'utensils' }}"></i>
                        </div>
                        <div class="confirm-item-info">
                            <span class="confirm-item-name">{{ $item['name'] }}</span>
                            <span class="confirm-item-price">Rp. {{ number_format($item['price'], 0, ',', '.') }}</span>
                        </div>
                        <div class="confirm-item-qty">x{{ $item['qty'] }}</div>
                        <div class="confirm-item-subtotal">
                            Rp. {{ number_format($item['subtotal'], 0, ',', '.') }}
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="confirm-customer">
                    <div class="info-row">
                        <span><i class="fa-solid fa-user"></i> Nama</span>
                        <span>{{ $customerName }}</span>
                    </div>
                    <div class="info-row">
                        <span><i class="fa-solid fa-table-cells"></i> Meja</span>
                        <span>{{ $tableNumber }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Preferences & Payment -->
        <div class="confirm-right">
            <div class="section-card">
                <h3 class="section-title">
                    <i class="fa-solid fa-sliders"></i> Preferensi
                </h3>

                <form id="orderForm" action="{{ route('order.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="total" value="{{ $total }}">

                    @php $gelasIndex = 0; @endphp

                    @foreach($cartItems as $itemIndex => $item)
                        @for($g = 0; $g < $item['qty']; $g++)
                        @php $gelasIndex++; @endphp

                        {{-- Hidden fields untuk data item --}}
                        <input type="hidden" name="glasses[{{ $gelasIndex }}][menu_id]" value="{{ $item['id'] }}">
                        <input type="hidden" name="glasses[{{ $gelasIndex }}][name]" value="{{ $item['name'] }}">
                        <input type="hidden" name="glasses[{{ $gelasIndex }}][price]" value="{{ $item['price'] }}">
                        <input type="hidden" name="glasses[{{ $gelasIndex }}][category]" value="{{ $item['category'] }}">

                        <div class="pref-group" style="border: 1px solid #e8e8e8; border-radius: 12px; padding: 14px; margin-bottom: 12px;">
                            <div style="font-weight: 600; font-size: 14px; margin-bottom: 10px; color: #2d9c8a;">
                                <i class="fa-solid fa-{{ $item['category'] === 'drink' ? 'mug-hot' : 'utensils' }}"></i>
                                {{ $item['name'] }}
                                @if($item['qty'] > 1)
                                    <span style="color: #888; font-weight: 400;">(Gelas {{ $g + 1 }})</span>
                                @endif
                            </div>

                            @if($item['category'] === 'drink')
                                {{-- Suhu --}}
                                <label class="pref-label">Suhu</label>
                                <div class="pref-options" style="margin-bottom: 8px;">
                                    <label class="pref-chip">
                                        <input type="radio" name="glasses[{{ $gelasIndex }}][temperature]" value="Hot" checked>
                                        <span><i class="fa-solid fa-fire"></i> Hot</span>
                                    </label>
                                    <label class="pref-chip">
                                        <input type="radio" name="glasses[{{ $gelasIndex }}][temperature]" value="Cold">
                                        <span><i class="fa-solid fa-snowflake"></i> Cold</span>
                                    </label>
                                </div>

                                {{-- Ukuran --}}
                                <label class="pref-label">Ukuran</label>
                                <div class="pref-options" style="margin-bottom: 8px;">
                                    <label class="pref-chip">
                                        <input type="radio" name="glasses[{{ $gelasIndex }}][size]" value="Regular" checked>
                                        <span>Regular</span>
                                    </label>
                                    <label class="pref-chip">
                                        <input type="radio" name="glasses[{{ $gelasIndex }}][size]" value="Large">
                                        <span>Large</span>
                                    </label>
                                    <label class="pref-chip">
                                        <input type="radio" name="glasses[{{ $gelasIndex }}][size]" value="Jumbo">
                                        <span>Jumbo</span>
                                    </label>
                                </div>

                                {{-- Gula --}}
                                <label class="pref-label">Gula</label>
                                <div class="pref-options">
                                    <label class="pref-chip">
                                        <input type="radio" name="glasses[{{ $gelasIndex }}][sugar]" value="Normal" checked>
                                        <span>Normal</span>
                                    </label>
                                    <label class="pref-chip">
                                        <input type="radio" name="glasses[{{ $gelasIndex }}][sugar]" value="No Sugar">
                                        <span>No Sugar</span>
                                    </label>
                                    <label class="pref-chip">
                                        <input type="radio" name="glasses[{{ $gelasIndex }}][sugar]" value="Less Sugar">
                                        <span>Less Sugar</span>
                                    </label>
                                </div>

                            @else
                                {{-- Level Pedas --}}
                                <label class="pref-label">Level Pedas</label>
                                <div class="pref-options">
                                    @for($i = 0; $i <= 5; $i++)
                                    <label class="pref-chip">
                                        <input type="radio" name="glasses[{{ $gelasIndex }}][spicy_level]" value="{{ $i }}" {{ $i === 0 ? 'checked' : '' }}>
                                        <span>Level {{ $i }}</span>
                                    </label>
                                    @endfor
                                </div>
                            @endif
                        </div>

                        @endfor
                    @endforeach

                    <div class="total-box">
                        <span>Total Pembayaran</span>
                        <strong>Rp. {{ number_format($total, 0, ',', '.') }}</strong>
                    </div>

                    <button type="submit" class="btn-order-now">
                        <i class="fa-solid fa-paper-plane"></i> Order Here
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection