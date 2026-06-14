<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // ── Customer Login ──────────────────────────────────────────
    public function showLogin()
    {
        if (Session::has('is_customer')) {
            return redirect()->route('menu');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:100',
            'table_number' => 'required|integer|min:1|max:50',
        ], [
            'name.required'         => 'Nama tidak boleh kosong.',
            'table_number.required' => 'Nomor meja tidak boleh kosong.',
            'table_number.integer'  => 'Nomor meja harus berupa angka.',
        ]);

        Session::put('customer_name', trim($request->name));
        Session::put('table_number', (int) $request->table_number);
        Session::put('is_customer', true);

        return redirect()->route('menu');
    }

    public function logout()
    {
        Session::forget(['customer_name', 'table_number', 'is_customer']);
        return redirect()->route('login');
    }

    // ── Admin Login ─────────────────────────────────────────────
    public function showAdminLogin()
    {
        if (Session::has('is_admin')) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $adminUser = env('ADMIN_USERNAME', 'admin');
        $adminPass = env('ADMIN_PASSWORD', 'cavosh2024');

        if ($request->username === $adminUser && $request->password === $adminPass) {
            Session::put('is_admin', true);
            Session::put('admin_name', 'Administrator');
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['username' => 'Username atau password salah.']);
    }

    public function adminLogout()
    {
        Session::forget(['is_admin', 'admin_name']);
        return redirect()->route('admin.login');
    }
}
