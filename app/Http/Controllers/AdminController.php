<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalOrders   = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $todayRevenue  = Order::whereDate('created_at', today())->sum('total_price');
        $recentOrders  = Order::with('items')->latest()->take(10)->get();
        return view('admin.dashboard', compact('totalOrders', 'pendingOrders', 'todayRevenue', 'recentOrders'));
    }

    public function orders()
    {
        $orders = Order::with('items')->latest()->paginate(20);
        return view('admin.orders', compact('orders'));
    }

    public function menu()
    {
        $menus = Menu::latest()->get();
        return view('admin.menu', compact('menus'));
    }

    public function storeMenu(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'category' => 'required|in:food,drink',
            'price'    => 'required|numeric|min:0',
            'image'    => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'category', 'price', 'description']);
        $data['is_available'] = $request->has('is_available');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        Menu::create($data);
        return redirect()->route('admin.menu')->with('success', 'Menu berhasil ditambahkan!');
    }

    public function updateMenu(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);
        $data = $request->only(['name', 'category', 'price', 'description']);
        $data['is_available'] = $request->has('is_available');

        if ($request->hasFile('image')) {
            if ($menu->image) Storage::disk('public')->delete($menu->image);
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        $menu->update($data);
        return redirect()->route('admin.menu')->with('success', 'Menu berhasil diperbarui!');
    }

    public function deleteMenu($id)
    {
        $menu = Menu::findOrFail($id);
        if ($menu->image) Storage::disk('public')->delete($menu->image);
        $menu->delete();
        return redirect()->route('admin.menu')->with('success', 'Menu berhasil dihapus!');
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);
        return response()->json(['success' => true]);
    }
}
