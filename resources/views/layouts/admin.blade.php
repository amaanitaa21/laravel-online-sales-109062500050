<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Dashboard') · Admin Ruang Belanja</title>
    <link rel="stylesheet" href="{{ asset('css/store.css') }}">
</head>
<body>
<div class="admin-wrap">
    <aside class="admin-side">
        <a class="brand" href="{{ route('admin.dashboard') }}">ruangbelanja.</a>
        <div class="eyebrow">Ruang Pengelola</div>

        @php
            $menus = [
                ['admin.dashboard', 'Ringkasan'],
                ['admin.categories.index', 'Kategori'],
                ['admin.products.index', 'Produk'],
                ['admin.stock.index', 'Stok & Barang Masuk'],
                ['admin.shipping.index', 'Ekspedisi'],
                ['admin.orders.index', 'Transaksi'],
            ];
        @endphp

        @foreach($menus as [$route, $label])
            @if(Route::has($route))
                @php
                    $pattern = $route === 'admin.dashboard' ? $route : str_replace('.index', '.*', $route);
                @endphp
                <a href="{{ route($route) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
            @endif
        @endforeach

        <a href="{{ route('shop.index') }}">↗ Lihat Toko</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn-light">Keluar</button>
        </form>
    </aside>

    <main class="admin-main">
        <div class="admin-context">
            <span>Administrasi / @yield('title', 'Dashboard')</span>
            <span>{{ auth()->user()->name }} · Admin</span>
        </div>
        @include('layouts.flash')
        @yield('content')
    </main>
</div>
<script src="{{ asset('js/store.js') }}" defer></script>
</body>
</html>