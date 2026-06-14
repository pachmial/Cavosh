@extends('layouts.app')
@section('title', 'Semua Pesanan')

@section('content')
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <i class="fa-solid fa-mug-hot"></i>
            <span>Cavosh Admin</span>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
            <a href="{{ route('admin.orders') }}" class="active"><i class="fa-solid fa-receipt"></i> Pesanan</a>
            <a href="{{ route('admin.menu') }}"><i class="fa-solid fa-utensils"></i> Menu</a>
        </nav>
        <a href="{{ route('admin.logout') }}" class="sidebar-logout">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </aside>

    <main class="admin-main">
        <div class="admin-header">
            <h1>Semua Pesanan</h1>
        </div>

        <div class="admin-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Pelanggan</th>
                        <th>Meja</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->customer_name }}</td>
                        <td><span class="table-chip">{{ $order->table_number }}</span></td>
                        <td>{{ $order->items->count() }} item</td>
                        <td><strong>{{ $order->formatted_total }}</strong></td>
                        <td>
                            <select class="status-select" data-id="{{ $order->id }}" data-current="{{ $order->status }}">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Menunggu</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Diproses</option>
                                <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>Siap</option>
                                <option value="done" {{ $order->status == 'done' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </td>
                        <td>{{ $order->created_at->format('d/m H:i') }}</td>
                        <td>
                            <a href="{{ route('order.qr', $order->id) }}" class="btn-icon" target="_blank">
                                <i class="fa-solid fa-qrcode"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="empty-row">Belum ada pesanan</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--gray-200)">
                {{ $orders->links() }}
            </div>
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
            if (!res.ok) this.value = this.dataset.current;
            else this.dataset.current = status;
        } catch(e) { this.value = this.dataset.current; }
    });
});
</script>
@endpush
