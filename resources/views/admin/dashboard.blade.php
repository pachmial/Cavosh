@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="admin-layout">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <i class="fa-solid fa-mug-hot"></i>
            <span>Cavosh Admin</span>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>
            <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders') ? 'active' : '' }}">
                <i class="fa-solid fa-receipt"></i> Pesanan
                @if($pendingOrders > 0)
                    <span class="nav-badge">{{ $pendingOrders }}</span>
                @endif
            </a>
            <a href="{{ route('admin.menu') }}" class="{{ request()->routeIs('admin.menu') ? 'active' : '' }}">
                <i class="fa-solid fa-utensils"></i> Menu
            </a>
        </nav>
        <a href="{{ route('admin.logout') }}" class="sidebar-logout">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </aside>

    <!-- Main -->
    <main class="admin-main">
        <div class="admin-header">
            <h1>Dashboard</h1>
            <p>{{ now()->format('l, d F Y') }}</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card teal">
                <div class="stat-icon"><i class="fa-solid fa-receipt"></i></div>
                <div class="stat-info">
                    <span class="stat-num">{{ $totalOrders }}</span>
                    <span class="stat-label">Total Pesanan</span>
                </div>
            </div>
            <div class="stat-card orange">
                <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
                <div class="stat-info">
                    <span class="stat-num">{{ $pendingOrders }}</span>
                    <span class="stat-label">Menunggu Proses</span>
                </div>
            </div>
            <div class="stat-card green">
                <div class="stat-icon"><i class="fa-solid fa-money-bill-wave"></i></div>
                <div class="stat-info">
                    <span class="stat-num">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</span>
                    <span class="stat-label">Pendapatan Hari Ini</span>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="admin-card">
            <div class="card-header">
                <h3>Pesanan Terbaru</h3>
                <a href="{{ route('admin.orders') }}" class="btn-sm">Lihat Semua</a>
            </div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Pelanggan</th>
                        <th>Meja</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->customer_name }}</td>
                        <td><span class="table-chip">{{ $order->table_number }}</span></td>
                        <td>{{ $order->formatted_total }}</td>
                        <td>
                            <select class="status-select" data-id="{{ $order->id }}" data-current="{{ $order->status }}">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Menunggu</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Diproses</option>
                                <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>Siap</option>
                                <option value="done" {{ $order->status == 'done' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </td>
                        <td>{{ $order->created_at->diffForHumans() }}</td>
                        <td>
                            <a href="{{ route('order.qr', $order->id) }}" class="btn-icon" target="_blank" title="Lihat QR">
                                <i class="fa-solid fa-qrcode"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="empty-row">Belum ada pesanan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.status-select').forEach(sel => {
    sel.addEventListener('change', async function() {
        const id = this.dataset.id;
        const status = this.value;
        try {
            const res = await fetch(`/admin/order/${id}/status`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ status })
            });
            if (res.ok) this.dataset.current = status;
            else this.value = this.dataset.current;
        } catch(e) {
            this.value = this.dataset.current;
        }
    });
});
</script>
@endpush
