@extends('layouts.app')
@section('title', 'Kelola Menu')

@section('content')
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <i class="fa-solid fa-mug-hot"></i>
            <span>Cavosh Admin</span>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
            <a href="{{ route('admin.orders') }}"><i class="fa-solid fa-receipt"></i> Pesanan</a>
            <a href="{{ route('admin.menu') }}" class="active"><i class="fa-solid fa-utensils"></i> Menu</a>
        </nav>
        <a href="{{ route('admin.logout') }}" class="sidebar-logout">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </aside>

    <main class="admin-main">
        <div class="admin-header">
            <h1>Kelola Menu</h1>
            <button class="btn-primary" onclick="openModal('addModal')">
                <i class="fa-solid fa-plus"></i> Tambah Menu
            </button>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="admin-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($menus as $menu)
                    <tr>
                        <td>
                            <div class="menu-thumb">
                                @if($menu->image)
                                    <img src="{{ asset('storage/'.$menu->image) }}" alt="{{ $menu->name }}">
                                @else
                                    <div class="thumb-placeholder">
                                        <i class="fa-solid fa-{{ $menu->category == 'drink' ? 'coffee' : 'utensils' }}"></i>
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td><strong>{{ $menu->name }}</strong></td>
                        <td>
                            <span class="cat-badge cat-{{ $menu->category }}">
                                {{ ucfirst($menu->category) }}
                            </span>
                        </td>
                        <td>{{ $menu->formatted_price }}</td>
                        <td>
                            <span class="status-pill {{ $menu->is_available ? 'available' : 'unavailable' }}">
                                {{ $menu->is_available ? 'Tersedia' : 'Tidak Tersedia' }}
                            </span>
                        </td>
                        <td class="action-cell">
                            <button class="btn-icon btn-edit"
                                onclick="editMenu({{ $menu->id }}, '{{ $menu->name }}', '{{ $menu->category }}', {{ $menu->price }}, '{{ $menu->description }}', {{ $menu->is_available ? 1 : 0 }})">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <form action="{{ route('admin.menu.delete', $menu->id) }}" method="POST" style="display:inline"
                                  onsubmit="return confirm('Hapus menu ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-icon btn-delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="empty-row">Belum ada menu</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</div>

<!-- Add Modal -->
<div class="modal-overlay" id="addModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Tambah Menu Baru</h3>
            <button class="modal-close" onclick="closeModal('addModal')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Menu</label>
                    <input type="text" name="name" placeholder="Nama menu..." required>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category" required>
                        <option value="food">Food</option>
                        <option value="drink">Drink</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="price" placeholder="25000" min="0" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" rows="2" placeholder="Deskripsi singkat..."></textarea>
                </div>
                <div class="form-group">
                    <label>Gambar</label>
                    <input type="file" name="image" accept="image/*">
                </div>
                <div class="form-group checkbox-group">
                    <label>
                        <input type="checkbox" name="is_available" checked>
                        Tersedia
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('addModal')">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal-overlay" id="editModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Edit Menu</h3>
            <button class="modal-close" onclick="closeModal('editModal')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="editForm" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Menu</label>
                    <input type="text" name="name" id="editName" required>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category" id="editCategory">
                        <option value="food">Food</option>
                        <option value="drink">Drink</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="price" id="editPrice" min="0" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" id="editDesc" rows="2"></textarea>
                </div>
                <div class="form-group">
                    <label>Gambar Baru (opsional)</label>
                    <input type="file" name="image" accept="image/*">
                </div>
                <div class="form-group checkbox-group">
                    <label>
                        <input type="checkbox" name="is_available" id="editAvailable"> Tersedia
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('editModal')">Batal</button>
                <button type="submit" class="btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }

function editMenu(id, name, category, price, desc, available) {
    document.getElementById('editForm').action = `/admin/menu/${id}`;
    document.getElementById('editName').value = name;
    document.getElementById('editCategory').value = category;
    document.getElementById('editPrice').value = price;
    document.getElementById('editDesc').value = desc;
    document.getElementById('editAvailable').checked = available == 1;
    openModal('editModal');
}
</script>
@endpush
