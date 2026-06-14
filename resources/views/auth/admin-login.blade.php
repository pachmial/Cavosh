@extends('layouts.app')
@section('title', 'Admin Login')

@section('content')
<div class="login-page">
    <div class="login-left">
        <div class="brand-circle">
            <i class="fa-solid fa-mug-hot"></i>
        </div>
        <div class="brand-text">
            <p class="welcome-text">Admin Panel</p>
            <h1 class="brand-name">Cavosh</h1>
        </div>
        <div class="coffee-deco">
            <div class="deco-circle c1"></div>
            <div class="deco-circle c2"></div>
            <div class="deco-circle c3"></div>
            <div class="deco-dots">
                @for($i=0;$i<12;$i++)<span class="dot"></span>@endfor
            </div>
        </div>
    </div>

    <div class="login-right">
        <div class="login-card">
            <div class="login-header">
                <div class="login-icon" style="background:#1f2937">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <h2>Login Admin</h2>
                <p>Masukkan kredensial admin Anda</p>
            </div>

            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST" class="login-form">
                @csrf
                <div class="form-group">
                    <label for="username">
                        <i class="fa-solid fa-user-shield"></i> Username
                    </label>
                    <input type="text" id="username" name="username"
                           placeholder="Masukkan username..."
                           value="{{ old('username') }}" autocomplete="off" required>
                </div>
                <div class="form-group">
                    <label for="password">
                        <i class="fa-solid fa-key"></i> Password
                    </label>
                    <input type="password" id="password" name="password"
                           placeholder="Masukkan password..." required>
                </div>
                <button type="submit" class="btn-login" style="background:#1f2937">
                    <i class="fa-solid fa-right-to-bracket"></i> Masuk sebagai Admin
                </button>
            </form>

            <div class="admin-link">
                <a href="{{ route('login') }}">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke halaman pelanggan
                </a>
            </div>

            <div style="margin-top:1rem; padding:.75rem; background:#f3f4f6; border-radius:8px; font-size:.8rem; color:#6b7280; text-align:center;">
                <strong>Default:</strong> username: <code>admin</code> | password: <code>cavosh2024</code><br>
                <small>Ubah di file <code>.env</code> → <code>ADMIN_USERNAME</code> & <code>ADMIN_PASSWORD</code></small>
            </div>
        </div>
    </div>
</div>
@endsection
