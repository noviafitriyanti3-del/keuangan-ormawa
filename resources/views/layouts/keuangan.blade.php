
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
            --primary-soft: #F9EFF1;
            --accent: #D4B896;

            --background: #F5F5F5;
            --surface: #FFFFFF;
            --text: #171717;
            --muted: #737373;
            --border: #E5E5E5;

            --success: #15803D;
            --success-bg: #DCFCE7;
            --danger: #C0171F;
            --danger-bg: #FEE2E2;

            --sidebar-width: 250px;
            --radius: 18px;
            --shadow: 0 2px 8px rgba(0, 0, 0, .025);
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
            font-size: 13px;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        /* ================= SIDEBAR ================= */

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--surface);
            color: var(--text);
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 17px 20px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 100;
            border-right: 1px solid var(--border);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 3px 7px;
            margin-bottom: 31px;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 13px;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            font-weight: 800;
        }

        .brand-name {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .2px;
            color: var(--primary-dark);
        }

        .brand small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            font-weight: 400;
            margin-top: 5px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .menu-title {
            color: #A3A3A3;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .9px;
            margin: 19px 11px 9px;
            text-transform: uppercase;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            color: #525252;
            text-decoration: none;
            border-radius: 9px;
            margin-bottom: 4px;
            font-size: 12px;
            font-weight: 500;
            min-height: 41px;
            transition: background .2s, color .2s;
        }

        .menu a:hover {
            background: #F5F5F5;
            color: var(--primary);
        }

        .menu a.active {
            background: var(--primary-soft);
            color: var(--primary);
            font-weight: 700;
            position: relative;
        }

        .menu a.active::before {
            content: "";
            position: absolute;
            left: 0;
            top: 10px;
            bottom: 10px;
            width: 3px;
            border-radius: 5px;
            background: var(--primary);
        }

        .menu-icon {
            width: 21px;
            text-align: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .notification-count {
            background: var(--primary);
            color: white;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            border-radius: 20px;
            font-size: 10px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            font-weight: 700;
        }

        .logout {
            margin-top: 15px;
            width: 100%;
            min-height: 40px;
            padding: 10px;
            border: 1px solid #E5C9CD;
            background: white;
            color: var(--primary);
            border-radius: 9px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .logout:hover {
            background: var(--primary-soft);
            border-color: var(--primary);
        }

        /* ================= MAIN CONTENT ================= */

        .main {
            margin-left: var(--sidebar-width);
            padding: 28px 34px;
            min-height: 100vh;
            max-width: 1800px;
        }

        /* ================= TOPBAR ================= */

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 27px;
            gap: 15px;
        }

        .topbar h2 {
            color: var(--text);
            font-size: 21px;
            font-weight: 700;
            letter-spacing: -.5px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .notification-button {
            position: relative;
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--primary);
            text-decoration: none;
            font-size: 17px;
            transition: .2s;
        }

        .notification-button:hover {
            background: var(--primary-soft);
            border-color: #E5C9CD;
        }

        .notification-button .notification-count {
            position: absolute;
            top: -6px;
            right: -6px;
            border: 2px solid var(--background);
        }

        .user {
            background: white;
            padding: 8px 13px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 11px;
            line-height: 1.5;
        }

        .user strong {
            color: var(--text);
            font-weight: 600;
        }

        .user small {
            display: block;
            color: var(--muted);
            font-size: 10px;
        }

        /* ================= PANEL ================= */

        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 22px;
            box-shadow: var(--shadow);
        }

        .panel h3 {
            color: var(--text);
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        /* ================= BUTTON ================= */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 36px;
            padding: 8px 15px;
            background: var(--primary);
            color: white;
            border: 1px solid var(--primary);
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .btn:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .btn-secondary {
            background: #F5F5F5;
            color: #404040;
            border-color: var(--border);
        }

        .btn-secondary:hover {
            background: #E5E5E5;
            color: #171717;
            border-color: #D4D4D4;
        }

        .btn-danger {
            background: var(--danger);
            border-color: var(--danger);
        }

        .btn-warning {
            background: var(--accent);
            color: var(--primary-dark);
            border-color: var(--accent);
        }

        /* ================= TABLE ================= */

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
            font-size: 12px;
            background: white;
        }

        .table th,
        .table td {
            padding: 13px 12px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            font-variant-numeric: tabular-nums;
            vertical-align: middle;
        }

        .table th {
            background: #FAFAFA;
            color: #737373;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .table tbody tr:hover {
            background: #FAFAFA;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* ================= FORM ================= */

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-size: 12px;
            font-weight: 600;
            color: #404040;
        }

        .form-control {
            width: 100%;
            min-height: 39px;
            padding: 9px 12px;
            border: 1px solid #D4D4D4;
            border-radius: 8px;
            font-size: 12px;
            color: var(--text);
            outline: none;
            background: white;
            transition: border .2s, box-shadow .2s;
        }

        .form-control::placeholder {
            color: #A3A3A3;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(122, 22, 38, .08);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        select.form-control {
            cursor: pointer;
        }

        /* ================= ALERT ================= */

        .alert {
            padding: 13px 16px;
            margin-bottom: 17px;
            border-radius: 10px;
            font-size: 12px;
            line-height: 1.6;
            border: 1px solid transparent;
        }

        .success {
            background: var(--success-bg);
            color: #166534;
            border-color: #BBF7D0;
        }

        .error {
            background: var(--danger-bg);
            color: #991B1B;
            border-color: #FECACA;
        }

        /* ================= BADGE ================= */

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .badge-income {
            background: var(--success-bg);
            color: #166534;
        }

        .badge-expense {
            background: var(--danger-bg);
            color: #991B1B;
        }

        /* ================= ACTIONS ================= */

        .actions {
            display: flex;
            gap: 6px;
            align-items: center;
            flex-wrap: wrap;
        }

        /* ================= MOBILE NAV ================= */

        .bottom-nav {
            display: none;
        }

        /* ================= ACCESSIBILITY ================= */

        :focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 3px;
        }

        /* ================= TABLET ================= */

        @media (max-width: 1000px) {
            :root {
                --sidebar-width: 220px;
            }

            .main {
                padding: 24px 22px;
            }
        }

        /* ================= MOBILE ================= */

        @media (max-width: 639px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 19px 15px 100px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 13px;
                margin-bottom: 21px;
            }

            .topbar h2 {
                font-size: 19px;
            }

            .topbar-right {
                width: 100%;
                justify-content: flex-end;
            }

            .panel {
                padding: 17px;
                border-radius: 14px;
            }

            .panel h3 {
                font-size: 15px;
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
                box-shadow: 0 -3px 12px rgba(0, 0, 0, .035);
            }

            .bottom-nav a,
            .bottom-nav button {
                flex: 1 0 70px;
                min-height: 57px;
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
                background: var(--primary-soft);
            }

            .bottom-icon {
                font-size: 17px;
            }

            .bottom-nav button:hover {
                color: var(--primary);
            }

            .bottom-nav form {
                flex: 1 0 70px;
            }

            .bottom-nav form button {
                width: 100%;
                height: 100%;
            }
        }

        @media (prefers-reduced-motion: reduce) {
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
        <div class="brand-logo">K</div>

        <div class="brand-name">
            KEUANGAN ORMAWA
            <small>Sistem Informasi Keuangan</small>
        </div>
    </div>

    <nav class="menu">

        <div class="menu-title">Menu Utama</div>

        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="menu-icon">⌂</span>
            <span>Dashboard</span>
        </a>

        @if($canManageFinance)

            <a href="{{ route('kategori.index') }}"
               class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                <span class="menu-icon">▤</span>
                <span>Kategori</span>
            </a>

            <a href="{{ route('kegiatan.index') }}"
               class="{{ request()->routeIs('kegiatan.*') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                <span>Kegiatan</span>
            </a>

        @endif

        <a href="{{ route('transaksi.index') }}"
           class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
            <span class="menu-icon">⇄</span>
            <span>Transaksi</span>
        </a>

        <a href="{{ route('kas.index') }}"
           class="{{ request()->routeIs('kas.*') ? 'active' : '' }}">
            <span class="menu-icon">▣</span>
            <span>Kas</span>
        </a>

        <a href="{{ route('laporan.index') }}"
           class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <span class="menu-icon">▧</span>
            <span>Laporan</span>
        </a>

        <div class="menu-title">Manajemen</div>

        @if($isAdmin)

            <a href="{{ route('anggota.index') }}"
               class="{{ request()->routeIs('anggota.*') ? 'active' : '' }}">
                <span class="menu-icon">♧</span>
                <span>Anggota</span>
            </a>

        @endif

        <a href="{{ route('notifikasi.index') }}"
           class="{{ request()->routeIs('notifikasi.*') ? 'active' : '' }}">

            <span class="menu-icon">♧</span>
            <span style="flex:1;">Notifikasi</span>

            @if($jumlahNotifikasi > 0)
                <span class="notification-count">
                    {{ $jumlahNotifikasi > 99 ? '99+' : $jumlahNotifikasi }}
                </span>
            @endif

        </a>

    </nav>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout">
            ↪ &nbsp; Keluar
        </button>
    </form>

</aside>


{{-- ================= MAIN CONTENT ================= --}}

<main class="main">

    <header class="topbar">

        <h2>@yield('page-title')</h2>

        <div class="topbar-right">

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

            <div class="user">
                <strong>{{ $user->name }}</strong>
                <small>{{ ucfirst($user->role) }}</small>
            </div>

        </div>

    </header>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">

            <strong>Periksa kembali data yang dimasukkan:</strong>

            <ul style="margin-left:20px; margin-top:8px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    @yield('content')

</main>


{{-- ================= MOBILE BOTTOM NAVIGATION ================= --}}

<nav class="bottom-nav" aria-label="Menu utama">

    <a href="{{ route('dashboard') }}"
       class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <span class="bottom-icon">⌂</span>
        <span>Beranda</span>
    </a>

    <a href="{{ route('transaksi.index') }}"
       class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
        <span class="bottom-icon">⇄</span>
        <span>Transaksi</span>
    </a>

    <a href="{{ route('kas.index') }}"
       class="{{ request()->routeIs('kas.*') ? 'active' : '' }}">
        <span class="bottom-icon">▣</span>
        <span>Kas</span>
    </a>

    <a href="{{ route('laporan.index') }}"
       class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
        <span class="bottom-icon">▧</span>
        <span>Laporan</span>
    </a>

    @if($canManageFinance)

        <a href="{{ route('kategori.index') }}"
           class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
            <span class="bottom-icon">▤</span>
            <span>Kategori</span>
        </a>

        <a href="{{ route('kegiatan.index') }}"
           class="{{ request()->routeIs('kegiatan.*') ? 'active' : '' }}">
            <span class="bottom-icon">▦</span>
            <span>Kegiatan</span>
        </a>

    @endif

    @if($isAdmin)

        <a href="{{ route('anggota.index') }}"
           class="{{ request()->routeIs('anggota.*') ? 'active' : '' }}">
            <span class="bottom-icon">♧</span>
            <span>Anggota</span>
        </a>

    @endif

    <a href="{{ route('notifikasi.index') }}"
       class="{{ request()->routeIs('notifikasi.*') ? 'active' : '' }}">
        <span class="bottom-icon">♧</span>
        <span>Notifikasi</span>
    </a>

    <form method="POST"
          action="{{ route('logout') }}"
          style="display:flex; flex:1 0 70px;">

        @csrf

        <button type="submit">
            <span class="bottom-icon">↪</span>
            <span>Keluar</span>
        </button>

    </form>

</nav>

@else

    @yield('content')

@endif

</body>
</html>
