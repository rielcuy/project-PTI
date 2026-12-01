<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Toko Sepatu')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('shop.index') }}">Toko Sepatu</a>
        <div class="navbar-nav me-auto">
            <a class="nav-link {{ request()->routeIs('shop.index', 'shop.create') ? 'active' : '' }}" href="{{ route('shop.index') }}">Katalog</a>
            @auth('customer')
                <a class="nav-link {{ request()->routeIs('shop.orders') ? 'active' : '' }}" href="{{ route('shop.orders') }}">Pesanan Saya</a>
            @endauth
        </div>
        <div class="navbar-nav align-items-center">
            @auth('customer')
                <span class="navbar-text me-3">{{ auth('customer')->user()->name }}</span>
                <form action="{{ route('shop.logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-outline-light">Keluar</button>
                </form>
            @else
                <a class="nav-link {{ request()->routeIs('shop.login') ? 'active' : '' }}" href="{{ route('shop.login') }}">Masuk</a>
                <a class="btn btn-sm btn-light ms-2" href="{{ route('shop.register') }}">Daftar</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
