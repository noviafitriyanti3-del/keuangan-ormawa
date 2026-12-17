<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - Keuangan Ormawa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #7A1626;
            --primary-dark: #4A1118;
            --accent: #D4B896;
            --background: #FAF7F5;
            --white: #FFFFFF;
            --text: #1F1416;
            --muted: #756568;
            --border: #E7DED6;
            --success: #15803D;
            --danger: #C0171F;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', system-ui, sans-serif;
        }

        body {
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
        }

        /* ================= SIDEBAR ================= */

        .sidebar {
            width: 255px;
            height: 100vh;
            background: var(--primary-dark);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 24px 18px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 7px;
            margin-bottom: 30px;
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            border-radius: 12px;
            background: var(--accent);
            color: var(--primary-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            font-weight: 800;
        }

        .brand-name {
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .3px;
        }

        .brand small {
            display: block;
            color: var(--accent);
            font-size: 10px;
            font-weight: 400;
            margin-top: 4px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .menu-title {
            color: var(--accent);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            margin: 22px 10px 10px;
            text-transform: uppercase;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 13px;
            color: #F8EEEE;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 5px;
            font-size: 13px;
            min-height: 44px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: var(--primary);
            color: white;
        }

        .menu-icon {
            width: 22px;
            text-align: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .notification-count {
            background: var(--danger);
            color: white;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            border-radius: 20px;
            font-size: 11px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            font-weight: 700;
        }

        .logout {
            margin-top: 20px;
            width: 100%;
            min-height: 44px;
            padding: 11px;
            border: 1px solid var(--accent);
            background: transparent;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            transition: .2s;
        }

        .logout:hover {
            background: var(--primary);
        }

        /* ================= MAIN CONTENT ================= */

        .main {
            margin-left: 255px;
            padding: 28px 32px;
            min-height: 100vh;
        }

        /* ================= TOPBAR ================= */

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            gap: 15px;
        }

        .topbar h2 {
            color: var(--primary-dark);
            font-size: 23px;
            font-weight: 700;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .notification-button {
            position: relative;
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
            color: var(--primary-dark);
            text-decoration: none;
            font-size: 20px;
        }

        .notification-button:hover {
            background: #FBF1F1;
        }

        .notification-button .notification-count {
            position: absolute;
            top: -7px;
            right: -7px;
            border: 2px solid var(--background);
        }

        .user {
            background: white;
            padding: 10px 15px;
            border: 1px solid var(--border);
            border-radius: 9px;
            font-size: 12px;
            line-height: 1.5;
        }

        .user strong {
            color: var(--primary-dark);
        }

        .user small {
            display: block;
            color: var(--muted);
            font-size: 10px;
        }

        /* ================= PANEL ================= */

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 23px;
        }

        .panel h3 {
            color: var(--primary-dark);
            margin-bottom: 20px;
        }

        /* ================= BUTTON ================= */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 44px;
            padding: 10px 16px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            transition: .2s;
        }

        .btn:hover {
            background: var(--primary-dark);
        }

        .btn-secondary {
            background: var(--muted);
        }

        .btn-danger {
            background: var(--danger);
        }

        .btn-warning {
            background: var(--accent);
            color: var(--primary-dark);
        }

        /* ================= TABLE ================= */

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 13px;
        }

        .table th,
        .table td {
            padding: 13px 10px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            font-variant-numeric: tabular-nums;
        }

        .table th {
            background: #FBF1F1;
            color: var(--primary-dark);
            font-weight: 700;
        }

        /* ================= FORM ================= */

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            min-height: 44px;
            padding: 11px 13px;
            border: 1px solid var(--border);
            border-radius: 7px;
            font-size: 13px;
            outline: none;
            background: white;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(122, 22, 38, .08);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        /* ================= ALERT ================= */

        .alert {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.6;
        }

        .success {
            background: #DCFCE7;
            color: #166534;
        }

        .error {
            background: #FEE2E2;
            color: #991B1B;
        }

        /* ================= BADGE ================= */

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 15px;
            font-size: 11px;
        }

        .badge-income {
            background: #DCFCE7;
            color: #166534;
        }

        .badge-expense {
            background: #FEE2E2;
            color: #991B1B;
        }

        /* ================= ACTIONS ================= */

        .actions {
            display: flex;
            gap: 6px;
            align-items: center;
            flex-wrap: wrap;
        }

        /* ================= MOBILE BOTTOM NAV ================= */

        .bottom-nav {
            display: none;
        }

        /* ================= ACCESSIBILITY ================= */

        :focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 3px;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                padding: 22px;
            }
        }

        @media (max-width: 639px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 18px 16px 95px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 13px;
                margin-bottom: 20px;
            }

            .topbar h2 {
                font-size: 21px;
            }

            .topbar-right {
                width: 100%;
                justify-content: space-between;
            }

            .panel {
                padding: 17px;
            }

            .table {
                min-width: 640px;
            }

            .bottom-nav {
                display: flex;
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 150;
                overflow-x: auto;
                background: white;
                border-top: 1px solid var(--border);
                padding-bottom: env(safe-area-inset-bottom);
                box-shadow: 0 -3px 12px rgba(0,0,0,.04);
            }

            .bottom-nav a,
            .bottom-nav button {
                flex: 1 0 74px;
                min-height: 58px;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 4px;
                padding: 5px 6px;
                border: 0;
                background: none;
                font-size: 10px;
                font-weight: 600;
                color: var(--muted);
                text-decoration: none;
                cursor: pointer;
            }

            .bottom-nav a.active {
                color: var(--primary);
                background: #FBF1F1;
            }

            .bottom-icon {
                font-size: 17px;
            }

            .bottom-nav button:hover {
                color: var(--primary);
            }
        }

        @media(prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
                animation: none !important;
            }
        }
    </style>
</head>

<body>

@php
    $user = Auth::user();

    $jumlahNotifikasi = $user
        ? $user->notifikasiBelumDibaca()->count()
        : 0;

    $isAdmin = $user && $user->role === 'admin';
    $isBendahara = $user && $user->role === 'bendahara';
    $canManageFinance = $isAdmin || $isBendahara;
@endphp

@if ($user)

{{-- ================= SIDEBAR ================= --}}

<aside class="sidebar">

    <div class="brand">

        <div class="brand-logo">
            K
        </div>

        <div class="brand-name">
            KEUANGAN ORMAWA
            <small>Sistem Informasi Keuangan</small>
        </div>

    </div>

    <nav class="menu">

        <div class="menu-title">Menu Utama</div>

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

            <span class="menu-icon">🏠</span>
            <span>Dashboard</span>

        </a>

        {{-- Kategori --}}
        @if($canManageFinance)

            <a href="{{ route('kategori.index') }}"
               class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">

                <span class="menu-icon">📂</span>
                <span>Kategori</span>

            </a>

            {{-- Kegiatan --}}
            <a href="{{ route('kegiatan.index') }}"
               class="{{ request()->routeIs('kegiatan.*') ? 'active' : '' }}">

                <span class="menu-icon">📅</span>
                <span>Kegiatan</span>

            </a>

        @endif

        {{-- Transaksi --}}
        <a href="{{ route('transaksi.index') }}"
           class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">

            <span class="menu-icon">💳</span>
            <span>Transaksi</span>

        </a>

        {{-- Kas --}}
        <a href="{{ route('kas.index') }}"
           class="{{ request()->routeIs('kas.*') ? 'active' : '' }}">

            <span class="menu-icon">👛</span>
            <span>Kas</span>

        </a>

        {{-- Laporan --}}
        <a href="{{ route('laporan.index') }}"
           class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">

            <span class="menu-icon">📄</span>
            <span>Laporan</span>

        </a>

        <div class="menu-title">Manajemen</div>

        {{-- Anggota khusus Admin --}}
        @if($isAdmin)

            <a href="{{ route('anggota.index') }}"
               class="{{ request()->routeIs('anggota.*') ? 'active' : '' }}">

                <span class="menu-icon">👥</span>
                <span>Anggota</span>

            </a>

        @endif

        {{-- Notifikasi --}}
        <a href="{{ route('notifikasi.index') }}"
           class="{{ request()->routeIs('notifikasi.*') ? 'active' : '' }}">

            <span class="menu-icon">🔔</span>
            <span style="flex:1;">Notifikasi</span>

            @if($jumlahNotifikasi > 0)

                <span class="notification-count">
                    {{ $jumlahNotifikasi > 99 ? '99+' : $jumlahNotifikasi }}
                </span>

            @endif

        </a>

    </nav>

    {{-- Logout --}}
    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button type="submit" class="logout">
            ↪ Keluar
        </button>
    </form>

</aside>


{{-- ================= MAIN CONTENT ================= --}}

<main class="main">

    {{-- Header --}}
    <header class="topbar">

        <h2>@yield('page-title')</h2>

        <div class="topbar-right">

            {{-- Notifikasi --}}
            <a href="{{ route('notifikasi.index') }}"
               class="notification-button"
               title="Lihat Notifikasi"
               aria-label="Lihat notifikasi">

                &#128276;

                @if($jumlahNotifikasi > 0)

                    <span class="notification-count">
                        {{ $jumlahNotifikasi > 99 ? '99+' : $jumlahNotifikasi }}
                    </span>

                @endif

            </a>

            {{-- Informasi pengguna --}}
            <div class="user">

                <strong>{{ $user->name }}</strong>

                <small>
                    {{ ucfirst($user->role) }}
                </small>

            </div>

        </div>

    </header>


    {{-- Pesan sukses --}}
    @if(session('success'))

        <div class="alert success">
            {{ session('success') }}
        </div>

    @endif


    {{-- Pesan error --}}
    @if(session('error'))

        <div class="alert error">
            {{ session('error') }}
        </div>

    @endif


    {{-- Validasi form --}}
    @if($errors->any())

        <div class="alert error">

            <strong>
                Periksa kembali data yang dimasukkan:
            </strong>

            <ul style="margin-left:20px; margin-top:8px;">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- Konten halaman --}}
    @yield('content')

</main>


{{-- ================= MOBILE BOTTOM NAVIGATION ================= --}}

<nav class="bottom-nav" aria-label="Menu utama">

    {{-- Dashboard --}}
    <a href="{{ route('dashboard') }}"
       class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

        <span class="bottom-icon">🏠</span>
        <span>Beranda</span>

    </a>

    {{-- Transaksi --}}
    <a href="{{ route('transaksi.index') }}"
       class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">

        <span class="bottom-icon">💳</span>
        <span>Transaksi</span>

    </a>

    {{-- Kas --}}
    <a href="{{ route('kas.index') }}"
       class="{{ request()->routeIs('kas.*') ? 'active' : '' }}">

        <span class="bottom-icon">👛</span>
        <span>Kas</span>

    </a>

    {{-- Laporan --}}
    <a href="{{ route('laporan.index') }}"
       class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">

        <span class="bottom-icon">📄</span>
        <span>Laporan</span>

    </a>

    {{-- Kategori dan kegiatan --}}
    @if($canManageFinance)

        <a href="{{ route('kategori.index') }}"
           class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">

            <span class="bottom-icon">📂</span>
            <span>Kategori</span>

        </a>

        <a href="{{ route('kegiatan.index') }}"
           class="{{ request()->routeIs('kegiatan.*') ? 'active' : '' }}">

            <span class="bottom-icon">📅</span>
            <span>Kegiatan</span>

        </a>

    @endif

    {{-- Anggota --}}
    @if($isAdmin)

        <a href="{{ route('anggota.index') }}"
           class="{{ request()->routeIs('anggota.*') ? 'active' : '' }}">

            <span class="bottom-icon">👥</span>
            <span>Anggota</span>

        </a>

    @endif

    {{-- Notifikasi --}}
    <a href="{{ route('notifikasi.index') }}"
       class="{{ request()->routeIs('notifikasi.*') ? 'active' : '' }}">

        <span class="bottom-icon">🔔</span>
        <span>Notifikasi</span>

    </a>

    {{-- Logout --}}
    <form method="POST"
          action="{{ route('logout') }}"
          style="display:flex; flex:1 0 74px;">

        @csrf

        <button type="submit">

            <span class="bottom-icon">↪</span>
            <span>Keluar</span>

        </button>

    </form>

</nav>

@else

    {{-- Halaman untuk pengguna yang belum login, misalnya halaman login --}}
    @yield('content')

@endif

</body>
</html>
