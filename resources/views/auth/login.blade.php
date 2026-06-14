@extends('layouts.app')
@section('title', 'Welcome')

@section('content')
<div class="login-page">
    <!-- Left Panel -->
    <div class="login-left">
        <div class="brand-circle">
            <i class="fa-solid fa-mug-hot"></i>
        </div>
        <div class="brand-text">
            <p class="welcome-text">Welcome to</p>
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

    <!-- Right Panel -->
    <div class="login-right">
        <div class="login-card">
            <div class="login-header">
                <div class="login-icon"><i class="fa-solid fa-mug-hot"></i></div>
                <h2>Selamat Datang</h2>
                <p>Masukkan nama dan nomor meja Anda</p>
            </div>

            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="login-form">
                @csrf
                <div class="form-group">
                    <label for="name">
                        <i class="fa-solid fa-user"></i> Nama Pelanggan
                    </label>
                    <input type="text" id="name" name="name" placeholder="Masukkan nama Anda..."
                           value="{{ old('name') }}" autocomplete="off" required>
                </div>
                <div class="form-group">
                    <label for="table_number">
                        <i class="fa-solid fa-table-cells"></i> Nomor Meja
                    </label>
                    <input type="number" id="table_number" name="table_number" placeholder="1"
                           value="{{ old('table_number') }}" min="1" max="50" required>
                </div>
                <button type="submit" class="btn-login">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i> Masuk
                </button>
            </form>

            <div class="admin-link">
                <a href="{{ route('admin.login') }}">
                    <i class="fa-solid fa-lock"></i> Login sebagai Admin
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
