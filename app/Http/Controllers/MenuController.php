<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use Illuminate\Support\Facades\Session;

class MenuController extends Controller
{
    public function index()
    {
        $customerName = Session::get('customer_name', 'Guest');
        $tableNumber  = Session::get('table_number', 1);
        return view('menu.index', compact('customerName', 'tableNumber'));
    }

    public function getData(Request $request)
    {
        $category = $request->get('category', 'food');
        $menus = Menu::where('category', $category)
                     ->where('is_available', true)
                     ->get();
        return response()->json($menus);
    }
}
