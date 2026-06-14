<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function __construct()
    {
        if (!Session::has('is_customer') && !auth()->check()) {
            abort(redirect()->route('login'));
        }
    }

    public function confirm(Request $request)
    {
        $items = json_decode($request->get('items', '[]'), true);
        if (empty($items)) {
            return redirect()->route('menu')->with('error', 'Keranjang kosong!');
        }

        $menuIds = array_column($items, 'id');
        $menus = Menu::whereIn('id', $menuIds)->get()->keyBy('id');

        $cartItems = [];
        $total = 0;
        foreach ($items as $item) {
            if (isset($menus[$item['id']])) {
                $menu = $menus[$item['id']];
                $subtotal = $menu->price * $item['qty'];
                $total += $subtotal;
                $cartItems[] = [
                    'id'       => $menu->id,
                    'name'     => $menu->name,
                    'price'    => $menu->price,
                    'qty'      => $item['qty'],
                    'category' => $menu->category,
                    'subtotal' => $subtotal,
                    'image'    => $menu->image,
                ];
            }
        }

        $customerName = Session::get('customer_name');
        $tableNumber  = Session::get('table_number');

        return view('order.confirm', compact('cartItems', 'total', 'customerName', 'tableNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'total'   => 'required|numeric',
            'glasses' => 'required|array',
        ]);

        $glasses      = $request->glasses;
        $customerName = Session::get('customer_name');
        $tableNumber  = Session::get('table_number');

        $order = Order::create([
            'order_number'   => 'ORD-' . strtoupper(Str::random(8)),
            'customer_name'  => $customerName,
            'table_number'   => $tableNumber,
            'total_price'    => $request->total,
            'status'         => 'pending',
            'payment_status' => 'unpaid',
        ]);

        foreach ($glasses as $glass) {
            OrderItem::create([
                'order_id'    => $order->id,
                'menu_id'     => $glass['menu_id'],
                'menu_name'   => $glass['name'],
                'price'       => $glass['price'],
                'qty'         => 1,
                'subtotal'    => $glass['price'],
                'temperature' => $glass['temperature'] ?? null,
                'size'        => $glass['size'] ?? null,
                'sugar'       => $glass['sugar'] ?? null,
                'spicy_level' => $glass['spicy_level'] ?? null,
            ]);
        }

        return redirect()->route('order.qr', $order->id);
    }

    public function qrPage($id)
    {
        $order = Order::with('items')->findOrFail($id);
        return view('order.qr', compact('order'));
    }

    public function receipt($id)
    {
        $order = Order::with('items')->findOrFail($id);
        return view('order.receipt', compact('order'));
    }

    public function detail($id)
    {
        $order = Order::with('items')->findOrFail($id);
        return response()->json($order);
    }

    public function checkStatus($id)
    {
        $order = Order::findOrFail($id);
        return response()->json(['status' => $order->status]);
    }
}