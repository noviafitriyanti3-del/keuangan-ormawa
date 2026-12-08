
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Keuangan Ormawa</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #FAF7F5;
            color: #1F1416;
        }

        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: #4A1118;
            color: white;
            position: fixed;
            padding: 25px 18px;
        }

        .brand {
            font-size: 18px;
            font-weight: bold;
            line-height: 1.6;
            margin-bottom: 35px;
        }

        .brand small {
            display: block;
            color: #D4B896;
            font-size: 11px;
            font-weight: normal;
        }

        .menu-title {
            color: #D4B896;
            font-size: 11px;
            margin: 22px 10px 10px;
            text-transform: uppercase;
        }

        .menu a {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            color: #F8EEEE;
            text-decoration: none;
            border-radius: 7px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #7A1626;
        }

        .notification-count {
            background: #C0171F;
            color: white;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            border-radius: 20px;
            font-size: 11px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }

        .logout {
            margin-top: 30px;
            width: 100%;
            padding: 11px;
            border: 1px solid #D4B896;
            background: transparent;
            color: white;
            border-radius: 7px;
            cursor: pointer;
        }

        .logout:hover {
            background: #7A1626;
        }

        .main {
            margin-left: 240px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .topbar h2 {
            color: #4A1118;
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
            border: 1px solid #E7DED6;
            border-radius: 8px;
            color: #4A1118;
            text-decoration: none;
            font-size: 21px;
        }

        .notification-button:hover {
            background: #FBF1F1;
        }

        .notification-button .notification-count {
            position: absolute;
            top: -7px;
            right: -7px;
            border: 2px solid #FAF7F5;
        }

        .user {
            background: white;
            padding: 11px 15px;
            border: 1px solid #E7DED6;
            border-radius: 8px;
            font-size: 13px;
        }

        .panel {
            background: white;
            border: 1px solid #E7DED6;
            border-radius: 10px;
            padding: 23px;
        }

        .panel h3 {
            color: #4A1118;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #7A1626;
            color: white;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn:hover {
            background: #4A1118;
        }

        .btn-secondary {
            background: #756568;
        }

        .btn-danger {
            background: #C0171F;
        }

        .btn-warning {
            background: #D4B896;
            color: #4A1118;
        }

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
            border-bottom: 1px solid #E7DED6;
        }

        .table th {
            background: #FBF1F1;
            color: #4A1118;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        .form-control {
            width: 100%;
            padding: 11px;
            border: 1px solid #E7DED6;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .alert {
            padding: 12px 15px;
            margin-bottom: 18px;
            border-radius: 6px;
            font-size: 14px;
        }

        .success {
            background: #DCFCE7;
            color: #166534;
        }

        .error {
            background: #FEE2E2;
            color: #991B1B;
        }

        .badge {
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

        .actions {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        @media(max-width: 700px) {
            .sidebar {
                position: static;
                width: 100%;
                min-height: auto;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
            }

            .topbar-right {
                width: 100%;
                flex-wrap: wrap;
            }

            .panel {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        KEUANGAN ORMAWA
        <small>Sistem Informasi Keuangan</small>
    </div>

    <nav class="menu">

        <div class="menu-title">Menu Utama</div>

        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('kategori.index') }}"
           class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
            Kategori
        </a>

        <a href="{{ route('transaksi.index') }}"
           class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
            Transaksi
        </a>

        <a href="{{ route('kas.index') }}"
           class="{{ request()->routeIs('kas.*') ? 'active' : '' }}">
            Kas
        </a>

        <a href="{{ route('laporan.index') }}"
           class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            Laporan
        </a>

        <div class="menu-title">Manajemen</div>

        @if(Auth::user()->role === 'admin')
            <a href="{{ route('anggota.index') }}"
               class="{{ request()->routeIs('anggota.*') ? 'active' : '' }}">
                Anggota
            </a>
        @endif

        <a href="{{ route('notifikasi.index') }}"
           class="{{ request()->routeIs('notifikasi.*') ? 'active' : '' }}">

            <span>Notifikasi</span>

            @php
                $jumlahNotifikasi = Auth::user()
                    ? Auth::user()->notifikasiBelumDibaca()->count()
                    : 0;
            @endphp

            @if($jumlahNotifikasi > 0)
                <span class="notification-count">
                    {{ $jumlahNotifikasi > 99 ? '99+' : $jumlahNotifikasi }}
                </span>
            @endif

        </a>

    </nav>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout">Keluar</button>
    </form>

</aside>

<main class="main">

    <header class="topbar">

        <h2>@yield('page-title')</h2>

        <div class="topbar-right">

            @php
                $jumlahNotifikasi = Auth::user()
                    ? Auth::user()->notifikasiBelumDibaca()->count()
                    : 0;
            @endphp

            <a href="{{ route('notifikasi.index') }}"
               class="notification-button"
               title="Lihat Notifikasi">

                &#128276;

                @if($jumlahNotifikasi > 0)
                    <span class="notification-count">
                        {{ $jumlahNotifikasi > 99 ? '99+' : $jumlahNotifikasi }}
                    </span>
                @endif

            </a>

            <div class="user">
                {{ Auth::user()->name }} |
                {{ ucfirst(Auth::user()->role) }}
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

</body>
</html>
