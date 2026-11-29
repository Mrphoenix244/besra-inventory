<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title','Dashboard') — Besra Inventory</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand"><div class="brand-mark">BI</div><div><div class="brand-title">Besra Inventory</div><div class="brand-sub">PT Besra Utama Sinaran</div></div></div>
        <div class="nav-label">Utama</div>
        <a class="nav-item {{ request()->routeIs('dashboard')?'active':'' }}" href="{{ route('dashboard') }}"><span class="nav-icon">▦</span> Dashboard</a>
        @if(auth()->user()->hasRole('admin'))
            <a class="nav-item {{ request()->routeIs('users.*')?'active':'' }}" href="{{ route('users.index') }}"><span class="nav-icon">♟</span> Pengguna</a>
        @endif
        @if(auth()->user()->hasRole('admin','petugas'))
            <div class="nav-label">Data Master</div>
            <a class="nav-item" href="{{ route('master.index','categories') }}"><span class="nav-icon">◫</span> Kategori</a>
            <a class="nav-item" href="{{ route('master.index','units') }}"><span class="nav-icon">◩</span> Satuan</a>
            <a class="nav-item" href="{{ route('master.index','items') }}"><span class="nav-icon">▣</span> Barang</a>
            <a class="nav-item" href="{{ route('master.index','suppliers') }}"><span class="nav-icon">◈</span> Pemasok</a>
        @endif
        <div class="nav-label">Persediaan</div>
        <a class="nav-item {{ request()->is('transactions/incoming*')?'active':'' }}" href="{{ route('transactions.index','incoming') }}"><span class="nav-icon">↓</span> Barang Masuk</a>
        <a class="nav-item {{ request()->is('transactions/outgoing*')?'active':'' }}" href="{{ route('transactions.index','outgoing') }}"><span class="nav-icon">↑</span> Barang Keluar</a>
        <a class="nav-item {{ request()->routeIs('stock-opnames.*')?'active':'' }}" href="{{ route('stock-opnames.index') }}"><span class="nav-icon">◎</span> Stock Opname</a>
        <a class="nav-item {{ request()->routeIs('movements.*')?'active':'' }}" href="{{ route('movements.index') }}"><span class="nav-icon">⇄</span> Riwayat Stok</a>
        <div class="nav-label">Laporan</div>
        <a class="nav-item" href="{{ route('reports.stock') }}"><span class="nav-icon">▤</span> Laporan Stok</a>
        <a class="nav-item" href="{{ route('reports.transactions','incoming') }}"><span class="nav-icon">▤</span> Laporan Barang Masuk</a>
        <a class="nav-item" href="{{ route('reports.transactions','outgoing') }}"><span class="nav-icon">▤</span> Laporan Barang Keluar</a>
    </aside>
    <main class="main">
        <header class="topbar">
            <button type="button" class="btn btn-secondary desktop-menu" data-menu>☰</button>
            <div class="muted">{{ now()->translatedFormat('l, d F Y') }}</div>
            <div class="user-box"><div class="avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div><div><strong>{{ auth()->user()->name }}</strong><div class="role">{{ auth()->user()->role }}</div></div>
                <form method="post" action="{{ route('logout') }}" data-loading>@csrf<button class="btn btn-secondary btn-sm" type="submit">Keluar</button></form>
            </div>
        </header>
        <section class="page">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="alert alert-danger"><strong>Periksa kembali data berikut:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </section>
    </main>
</div>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
