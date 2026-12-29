<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - Keuangan Ormawa</title>

    <link rel="icon" href="{{ asset('images/logo-ikon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        document.documentElement.dataset.theme = 'light';
        try { document.documentElement.dataset.side = localStorage.getItem('sidebar') || 'open'; } catch (e) {}
    </script>

    <style>
        :root {
            --primary: #7A1626; --primary-dark: #4A1118; --accent: #D4B896;
            --bg: #140709; --surface: rgba(58,22,30,.42); --surface-2: rgba(255,255,255,.07); --border: rgba(255,255,255,.13);
            --field: rgba(10,3,5,.45); --link: #D4B896; --kilau: rgba(255,255,255,.10); --bayang: rgba(0,0,0,.35); --blob-a: #A6263A; --blob-b: #D4B896; --blob-op: .38;
            --text: #FAF7F5; --heading: #FAF7F5; --muted: #B59EA2;
            --success: #5BD68A; --danger: #FF7B81; --ok-bg: rgba(91,214,138,.14); --bad-bg: rgba(255,123,129,.14);
        }
        :root[data-theme="light"] {
            --bg: #F6EFEB; --surface: rgba(255,255,255,.50); --surface-2: rgba(122,22,38,.07); --border: rgba(122,22,38,.14);
            --field: rgba(255,255,255,.65); --link: #7A1626; --kilau: rgba(255,255,255,.85); --bayang: rgba(74,17,24,.10); --blob-a: #C4566A; --blob-b: #D4B896; --blob-op: .55;
            --text: #1F1416; --heading: #4A1118; --muted: #6B585C;
            --success: #146C34; --danger: #B3141C; --ok-bg: rgba(21,128,61,.13); --bad-bg: rgba(192,23,31,.11);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif; }
        html { -webkit-font-smoothing: antialiased; text-rendering: optimizeLegibility; }
        body { font-weight: 600; font-size: 14px; line-height: 1.55; letter-spacing: 0; word-spacing: .06em; font-variant-numeric: tabular-nums; }
        h1, h2, h3, h4 { font-weight: 800; letter-spacing: -.01em; word-spacing: .08em; line-height: 1.25; }
        strong, b, th { font-weight: 800; }
        .nominal, .kartu-masuk h2, .kartu-keluar h2 { font-weight: 800; letter-spacing: -.01em; }
        ::selection { background: rgba(122,22,38,.18); color: inherit; }
        html { color-scheme: dark; background: var(--bg); }
        html[data-theme="light"] { color-scheme: light; }
        select option { background: var(--bg); color: var(--text); }
        body::before, body::after { content: ''; position: fixed; z-index: -1; width: 55vmax; height: 55vmax; border-radius: 50%; opacity: var(--blob-op); pointer-events: none; animation: melayang 18s ease-in-out infinite alternate; }
        body::before { top: -22vmax; right: -12vmax; background: radial-gradient(circle, var(--blob-a), transparent 68%); }
        body::after { bottom: -28vmax; left: -14vmax; background: radial-gradient(circle, var(--blob-b), transparent 68%); animation-delay: -9s; }
        @keyframes melayang { to { transform: translate(-7vmax, 7vmax) scale(1.15); } }
        body { transition: color .3s; color: var(--text); min-height: 100vh; font-size: 14px; line-height: 20px; }
        svg.ic { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex: none; }

        .rail { position: fixed; top: 16px; bottom: 16px; left: 16px; width: 56px; z-index: 100; display: flex; flex-direction: column; align-items: center; gap: 8px; padding: 12px 0; border-radius: 20px; background: var(--surface); border: 1px solid var(--border); }
        .brand-logo { width: 36px; height: 36px; border-radius: 12px; display: grid; place-items: center; background: var(--accent); color: var(--primary-dark); font-weight: 700; font-size: 18px; text-decoration: none; margin-bottom: 10px; }
        .menu { display: flex; flex-direction: column; gap: 8px; flex: 1; align-items: center; }
        .rail a.item, .rail button.item, .round { position: relative; width: 38px; height: 38px; border-radius: 12px; display: grid; place-items: center; color: var(--muted); background: var(--surface-2); border: 0; cursor: pointer; text-decoration: none; transition: transform .2s, background .2s, color .2s; }
        .rail a.item:hover, .rail button.item:hover, .round:hover { color: var(--text); transform: translateY(-2px); }
        .rail a.item.active { background: linear-gradient(145deg, #A6263A, var(--primary)); color: #fff; box-shadow: 0 6px 18px rgba(166,38,58,.45); }
        .rail a.item::after { content: attr(data-label); position: absolute; left: 48px; padding: 4px 10px; border-radius: 8px; background: var(--accent); color: var(--primary-dark); font-size: 12px; font-weight: 600; white-space: nowrap; opacity: 0; pointer-events: none; transform: translateX(-4px); transition: .2s; }
        .rail a.item:hover::after, .rail a.item:focus-visible::after { opacity: 1; transform: none; }

        .shell { margin-left: 88px; padding: 16px 20px 32px 16px; max-width: none; }
        .topbar { display: flex; align-items: center; gap: 10px; margin-bottom: 16px; }
        .search { display: flex; align-items: center; gap: 10px; flex: 1; max-width: 420px; height: 42px; padding: 0 6px 0 14px; border-radius: 22px; background: var(--surface); border: 1px solid var(--border); color: var(--muted); }
        .search input { flex: 1; min-width: 0; background: none; border: 0; outline: 0; color: var(--text); font-size: 14px; }
        .search kbd { padding: 4px 10px; border-radius: 16px; background: var(--surface-2); font-size: 12px; }
        .spacer { flex: 1; }
        .dot { position: absolute; top: -5px; right: -5px; min-width: 19px; height: 19px; padding: 0 5px; border-radius: 19px; background: #E5202B; color: #fff; font-size: 11px; font-weight: 700; line-height: 19px; text-align: center; box-shadow: 0 0 0 2px #fff, 0 3px 8px rgba(229,32,43,.45); animation: pulse 1.8s infinite; }
        .rail a.item { position: relative; }
        .lbl-notif { display: flex; align-items: center; flex: 1; }
        .pin { display: none; position: absolute; top: 2px; right: 4px; min-width: 18px; height: 18px; padding: 0 4px; border-radius: 18px; background: #E5202B; color: #fff; font-size: 10px; font-weight: 700; line-height: 18px; text-align: center; box-shadow: 0 0 0 2px #fff; }
        :root[data-side="mini"] .pin { display: block; }
        .avatar { width: 36px; height: 36px; border-radius: 36px; display: grid; place-items: center; background: var(--accent); color: var(--primary-dark); font-weight: 700; flex: none; }
        .who { line-height: 16px; font-size: 13px; }
        .who small { display: block; color: var(--muted); }
        .page-title { font-size: 24px; line-height: 32px; font-weight: 700; letter-spacing: -.02em; margin: 4px 0 16px; }

        .container { display: flex; flex-direction: column; gap: 16px; }
        .panel, .card, .rail, .search, .bottom-nav, .stat-card, .anggota-panel, .notif-card { -webkit-backdrop-filter: blur(20px) saturate(150%); backdrop-filter: blur(20px) saturate(150%); }
        .panel, .card, .rail { box-shadow: inset 0 1px 0 var(--kilau), 0 12px 32px var(--bayang); }
        .panel, .card { background: linear-gradient(160deg, var(--surface-2), var(--surface) 55%); border: 1px solid var(--border); border-radius: 22px; min-width: 0; animation: naik .6s cubic-bezier(.2,.7,.2,1) backwards; }
        .panel { padding: 20px; }
        .container > :nth-child(2) { animation-delay: .08s; } .container > :nth-child(3) { animation-delay: .16s; }
        .panel h3 { font-size: 17px; line-height: 24px; font-weight: 600; margin-bottom: 8px; }

        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; min-height: 38px; padding: 0 16px; border: 1px solid transparent; border-radius: 14px; background: linear-gradient(145deg, #A6263A, var(--primary)); color: #fff; font-size: 14px; font-weight: 600; text-decoration: none; cursor: pointer; transition: transform .2s, filter .2s; }
        .btn:hover { transform: translateY(-2px); filter: brightness(1.15); }
        .btn-secondary, .btn-light, .btn-outline-secondary { background: var(--surface-2); border-color: var(--border); color: var(--text); }
        .btn-danger { background: #B3202B; }
        .btn-warning { background: var(--accent); color: var(--primary-dark); }

        .table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        .table th, .table td { padding: 12px 10px; text-align: left; border-bottom: 1px solid var(--border); font-variant-numeric: tabular-nums; }
        .table th { color: var(--muted); font-size: 12px; font-weight: 600; }
        .table tbody tr { transition: background .2s; } .table tbody tr:hover { background: var(--surface-2); }
        .table .btn { min-height: 30px; padding: 0 12px; font-size: 12px; border-radius: 10px; }

        .form-group { margin-bottom: 16px; }
        .form-group label, .form-label { display: block; margin-bottom: 6px; font-weight: 600; }
        input.form-control, select.form-control, textarea.form-control, .form-select { width: 100%; min-height: 40px; padding: 8px 12px; border: 1px solid var(--border); border-radius: 12px; font-size: 14px; background: var(--field); color: var(--text); outline: none; }
        .form-control:focus, .form-select:focus, .search:focus-within { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(212,184,150,.18); }
        textarea.form-control { min-height: 100px; }
        .alert { padding: 12px 16px; border-radius: 14px; }
        .success { background: var(--ok-bg); color: var(--success); } .error { background: var(--bad-bg); color: var(--danger); }
        .badge { display: inline-block; padding: 2px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-income { background: var(--ok-bg); color: var(--success); } .badge-expense { background: var(--bad-bg); color: var(--danger); }
        .actions { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }

        .row { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; }
        .d-flex { display: flex; flex-wrap: wrap; gap: 12px; } .justify-content-between { justify-content: space-between; } .justify-content-end { justify-content: flex-end; } .align-items-center { align-items: center; }
        .gap-2 { gap: 8px; } .mb-0 { margin-bottom: 0; } .mb-1 { margin-bottom: 4px; } .mb-3 { margin-bottom: 16px; } .mb-4 { margin-bottom: 16px; } .mt-2 { margin-top: 8px; } .mt-3 { margin-top: 16px; }
        .p-4 { padding: 24px; } .text-center { text-align: center; } .text-muted { color: var(--muted); } .table-responsive { overflow-x: auto; } .btn-close { display: none; }
        .filter-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 0 16px; }

        .ic-matahari { display: block; } .ic-bulan { display: none; }
        :root[data-theme="light"] .ic-matahari { display: none; } :root[data-theme="light"] .ic-bulan { display: block; }
        .bottom-nav { display: none; }
        :focus-visible { outline: 2px solid var(--accent); outline-offset: 3px; }
        @keyframes naik { from { opacity: 0; transform: translateY(18px); } }
        @keyframes pulse { 50% { box-shadow: 0 0 0 5px rgba(212,184,150,0); } from { box-shadow: 0 0 0 0 rgba(212,184,150,.7); } }

        @media (max-width: 639px) {
            .rail, .who, .search kbd { display: none; }
            .topbar { gap: 6px; } .search { min-width: 0; } .round { width: 34px; height: 34px; flex: none; }
            .shell { margin-left: 0; padding: 12px 12px 90px; }
            .panel { padding: 16px; }
            .table { min-width: 640px; }
            .topbar .avatar { display: none; }
            .bottom-nav { display: flex; position: fixed; left: 0; right: 0; bottom: 0; z-index: 150; background: var(--surface); border-top: 1px solid var(--border); padding-bottom: env(safe-area-inset-bottom); }
            .bottom-nav a, .bottom-nav button, .bottom-nav summary { flex: 1; min-width: 0; min-height: 56px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 2px; border: 0; background: none; font-size: 11px; color: var(--muted); text-decoration: none; cursor: pointer; list-style: none; }
            .bottom-nav summary::-webkit-details-marker { display: none; }
            .bottom-nav a.active, .bottom-nav summary.active, .bottom-nav details[open] summary { color: var(--link); background: var(--surface-2); }
            .bottom-nav details { flex: 1; display: flex; }
            .lainnya-menu { position: absolute; right: 8px; bottom: calc(100% + 8px); width: 200px; max-height: 70vh; overflow-y: auto; padding: 6px; border-radius: 16px; background: var(--bg); border: 1px solid var(--border); box-shadow: 0 12px 32px var(--bayang); }
            .lainnya-menu a, .lainnya-menu button { width: 100%; min-height: 44px; flex-direction: row; justify-content: flex-start; gap: 12px; padding: 0 12px; border-radius: 10px; font-size: 14px; }
        }

        /* Animasi masuk dan keluar halaman (ringan) */
        @keyframes masuk { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        @keyframes turun { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: none; } }
        .topbar { animation: turun .45s cubic-bezier(.2,.7,.2,1) both; }
        .rail { animation: geser .5s cubic-bezier(.2,.7,.2,1) both; }
        @keyframes geser { from { opacity: 0; transform: translateX(-14px); } to { opacity: 1; transform: none; } }
        main.container > *, .dash > * { animation: masuk .55s cubic-bezier(.2,.7,.2,1) both; }
        main.container > :nth-child(2), .dash > :nth-child(2) { animation-delay: .06s; }
        main.container > :nth-child(3), .dash > :nth-child(3) { animation-delay: .12s; }
        main.container > :nth-child(4), .dash > :nth-child(4) { animation-delay: .18s; }
        main.container > :nth-child(n+5), .dash > :nth-child(n+5) { animation-delay: .24s; }
        main.container { transition: opacity .2s ease, transform .2s ease; }
        body.keluar main.container { opacity: 0; transform: translateY(-8px); }
        body.keluar .topbar { opacity: .6; transition: opacity .2s ease; }
        @media (prefers-reduced-motion: reduce) { *, *::after { transition: none !important; animation: none !important; } }
        /* ===== SIDEBAR KACA BERLABEL ===== */
        :root { --lebar: 248px; --g1: #1B0A0E; --g2: #3A0F18; --g3: #130608; }
        :root[data-theme="light"] { --g1: #F8F7F5; --g2: #EFEDEA; --g3: #E5E2DD; --bg: #F3F2F0; --surface: rgba(255,255,255,.55); --surface-2: rgba(30,27,27,.045); --border: rgba(30,27,27,.09); --field: rgba(255,255,255,.72); --bayang: rgba(30,27,27,.08); --blob-a: #D3CFC9; --blob-b: #FFFFFF; --blob-op: .7; }
        :root[data-side="mini"] { --lebar: 76px; }
        html { background: linear-gradient(135deg, var(--g1), var(--g2) 55%, var(--g3)) fixed; }
        body { background: none; }
        .rail { width: var(--lebar); align-items: stretch; padding: 14px 12px; gap: 6px; transition: width .3s cubic-bezier(.2,.8,.2,1); overflow: hidden; }
        .rail .brand { display: flex; align-items: center; gap: 12px; min-height: 48px; padding: 0 2px; margin-bottom: 8px; color: var(--heading); text-decoration: none; font-weight: 700; line-height: 16px; }
        .rail .brand img { width: 44px; height: 44px; border-radius: 12px; object-fit: cover; flex: none; background: transparent; object-fit: contain; }
        .rail .brand .lbl { font-size: 18px; font-weight: 800; letter-spacing: -.02em; line-height: 19px; background: linear-gradient(180deg, #B01535 0%, #7A0B22 100%); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; color: #9A1230; }
        .rail .brand .lbl { position: relative; padding-left: 15px; }
        .rail .brand .lbl::before { content: ''; position: absolute; left: 0; top: -3px; bottom: -3px; width: 3px; border-radius: 3px; background: linear-gradient(180deg, #B01535, #7A0B22); }
        .rail .brand small { display: block; font-weight: 800; font-size: 18px; letter-spacing: -.02em; line-height: 19px; background: linear-gradient(180deg, #B8213F 0%, #8A1229 100%); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; color: #A01A38; }
        .menu { align-items: stretch; gap: 4px; overflow-y: auto; scrollbar-width: none; }
        .rail a.item, .rail button.item { width: 100%; height: 44px; display: flex; align-items: center; justify-content: flex-start; gap: 12px; padding: 0 13px; border-radius: 14px; background: transparent; font-size: 14px; font-weight: 600; white-space: nowrap; }
        .rail a.item:hover, .rail button.item:hover { background: var(--surface-2); transform: none; }
        .rail a.item.active { background: linear-gradient(145deg, #A6263A, var(--primary)); color: #fff; }
        .rail a.item::after { display: none; }
        .lencana { margin-left: auto; min-width: 20px; padding: 0 6px; border-radius: 20px; background: #E5202B; box-shadow: 0 2px 6px rgba(229,32,43,.4); color: #fff; font-size: 11px; font-style: normal; line-height: 20px; text-align: center; }
        .kartu-user { display: flex; align-items: center; gap: 10px; padding: 8px; border-radius: 16px; background: var(--surface-2); border: 1px solid var(--border); }
        .kartu-user .lbl { display: flex; flex-direction: column; min-width: 0; line-height: 16px; font-size: 13px; }
        .kartu-user strong { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-weight: 600; }
        .kartu-user small { color: var(--muted); }
        .shell { margin-left: calc(var(--lebar) + 32px); transition: margin-left .3s cubic-bezier(.2,.8,.2,1); }
        :root[data-side="mini"] .rail .lbl { display: none; }
        :root[data-side="mini"] .rail a.item, :root[data-side="mini"] .rail button.item { justify-content: center; padding: 0; }
        :root[data-side="mini"] .rail .brand, :root[data-side="mini"] .kartu-user { justify-content: center; }
        :root[data-side="mini"] .rail a.item::after { display: block; content: attr(title); left: 56px; top: 50%; margin-top: -14px; z-index: 60; }
        :root[data-side="mini"] .rail a.item { position: relative; }
        :root[data-side="mini"] .rail a.item:hover::after { opacity: 1; transform: none; }
        :root[data-side="mini"] .rail { overflow: visible; }
        :root[data-side="mini"] .menu { overflow: visible; }
        :root[data-side="mini"] .lencana { display: none; }
        .who { display: none; }
        .panel, .card { background: linear-gradient(160deg, var(--surface-2), var(--surface) 60%); }
        @media (max-width: 1100px) { :root { --lebar: 76px; } .rail .lbl { display: none; } .rail a.item, .rail button.item { justify-content: center; padding: 0; } .rail .brand, .kartu-user { justify-content: center; } #ciutkan { display: none; } }
        @media (max-width: 639px) { #ciutkan { display: none; } .shell { margin-left: 0; } }
        @media (max-width: 639px) { .bottom-nav { background: rgba(250,249,247,.94); box-shadow: 0 -8px 24px rgba(30,27,27,.08); } .lainnya-menu { background: #FAF9F7; } }
        /* ===== PEMASUKAN HIJAU, PENGELUARAN MERAH (ubah di sini bila ingin ditukar) ===== */
        :root { --masuk: #0E7A3C; --masuk-bg: rgba(22,163,74,.13); --masuk-ring: rgba(22,163,74,.28); --keluar: #C4202B; --keluar-bg: rgba(220,38,38,.12); --keluar-ring: rgba(220,38,38,.28); }
        .nominal { display: inline-flex; align-items: center; gap: 8px; font-weight: 700; font-variant-numeric: tabular-nums; white-space: nowrap; }
        .nominal::before { content: '↗'; display: inline-grid; place-items: center; width: 22px; height: 22px; border-radius: 22px; font-size: 12px; line-height: 1; flex: none; }
        .nominal.masuk { color: var(--masuk); } .nominal.masuk::before { content: '↗'; background: var(--masuk-bg); box-shadow: 0 0 0 1px var(--masuk-ring); }
        .nominal.keluar { color: var(--keluar); } .nominal.keluar::before { content: '↘'; background: var(--keluar-bg); box-shadow: 0 0 0 1px var(--keluar-ring); }
        .nominal.besar { font-size: 26px; line-height: 34px; letter-spacing: -.02em; } .nominal.besar::before { width: 32px; height: 32px; font-size: 16px; }
        .badge-income, .badge-expense { display: inline-flex; align-items: center; gap: 6px; padding: 3px 12px 3px 8px; font-weight: 700; }
        .badge-income::before, .badge-expense::before { content: ''; width: 7px; height: 7px; border-radius: 7px; background: currentColor; box-shadow: 0 0 0 3px color-mix(in srgb, currentColor 22%, transparent); }
        .badge-income { background: linear-gradient(135deg, rgba(22,163,74,.20), rgba(22,163,74,.08)); color: var(--masuk); box-shadow: inset 0 0 0 1px var(--masuk-ring); }
        .badge-expense { background: linear-gradient(135deg, rgba(220,38,38,.18), rgba(220,38,38,.07)); color: var(--keluar); box-shadow: inset 0 0 0 1px var(--keluar-ring); }
        .kartu-masuk, .kartu-keluar { position: relative; overflow: hidden; }
        .kartu-masuk::after, .kartu-keluar::after { content: ''; position: absolute; width: 140px; height: 140px; right: -40px; top: -50px; border-radius: 50%; pointer-events: none; }
        .kartu-masuk::after { background: radial-gradient(circle, rgba(22,163,74,.28), transparent 70%); }
        .kartu-keluar::after { background: radial-gradient(circle, rgba(220,38,38,.26), transparent 70%); }
    .bottom-icon .ic { width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; display: block; margin: 0 auto; }
        @media (min-width: 640px) and (max-height: 700px) { .rail { gap: 2px; padding-block: 8px; } .menu { gap: 0; } .rail a.item, .rail button.item { height: 34px; } .rail .brand { margin-bottom: 0; } }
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

{{-- ================= RAIL IKON ================= --}}

<aside class="rail">
    <a href="{{ route('dashboard') }}" class="brand" aria-label="Keuangan Ormawa"><img src="{{ asset('images/logo-ikon.png') }}" alt=""><span class="lbl">Keuangan<small>Ormawa</small></span></a>

    <nav class="menu" aria-label="Menu utama">
        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}"
           class="item {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg><span class="lbl">Dashboard</span></a>
        {{-- Kategori --}}
        @if($canManageFinance)
            <a href="{{ route('kategori.index') }}"
               class="item {{ request()->routeIs('kategori.*') ? 'active' : '' }}" title="Kategori"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg><span class="lbl">Kategori</span></a>
            {{-- Kegiatan --}}
            <a href="{{ route('kegiatan.index') }}"
               class="item {{ request()->routeIs('kegiatan.*') ? 'active' : '' }}" title="Kegiatan"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg><span class="lbl">Kegiatan</span></a>
        @endif
        {{-- Transaksi --}}
        <a href="{{ route('transaksi.index') }}"
           class="item {{ request()->routeIs('transaksi.*') ? 'active' : '' }}" title="Transaksi"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4 3 8l4 4M3 8h14M17 12l4 4-4 4M21 16H7"/></svg><span class="lbl">Transaksi</span></a>
        {{-- Kas --}}
        <a href="{{ route('kas.index') }}"
           class="item {{ request()->routeIs('kas.*') ? 'active' : '' }}" title="Kas"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7a2 2 0 0 1 2-2h14v4"/><path d="M3 7v11a2 2 0 0 0 2 2h16V9H5a2 2 0 0 1-2-2z"/><path d="M17 14h.01"/></svg><span class="lbl">Kas</span></a>
        {{-- Laporan --}}
        <a href="{{ route('laporan.index') }}"
           class="item {{ request()->routeIs('laporan.*') ? 'active' : '' }}" title="Laporan"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg><span class="lbl">Laporan</span></a>
        {{-- Anggota khusus Admin --}}
        @if($isAdmin)
            <a href="{{ route('anggota.index') }}"
               class="item {{ request()->routeIs('anggota.*') ? 'active' : '' }}" title="Anggota"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0M16 4a4 4 0 0 1 0 8M18 15a7 7 0 0 1 4 6"/></svg><span class="lbl">Anggota</span></a>
        @endif
        {{-- Notifikasi --}}
        <a href="{{ route('notifikasi.index') }}"
           class="item {{ request()->routeIs('notifikasi.*') ? 'active' : '' }}" title="Notifikasi"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10.3 21a2 2 0 0 0 3.4 0"/></svg>@if($jumlahNotifikasi > 0)<b class="pin">{{ $jumlahNotifikasi > 99 ? '99+' : $jumlahNotifikasi }}</b>@endif<span class="lbl lbl-notif">Notifikasi @if($jumlahNotifikasi > 0)<em class="lencana">{{ $jumlahNotifikasi > 99 ? '99+' : $jumlahNotifikasi }}</em>@endif</span></a>
    </nav>

    <div class="kartu-user" title="{{ $user->name }}">
        <span class="avatar">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
        <span class="lbl"><strong>{{ $user->name }}</strong><small>{{ ucfirst($user->role) }}</small></span>
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="item" title="Keluar" aria-label="Keluar"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg><span class="lbl">Keluar</span></button>
    </form>
</aside>


<div class="shell">

    <header class="topbar">
        <button type="button" class="round" id="ciutkan" title="Ciutkan atau lebarkan menu" aria-label="Ciutkan atau lebarkan menu">
            <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h10M4 18h16"/></svg>
        </button>
        <form class="search" action="{{ route('transaksi.index') }}" method="GET" role="search">
            <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
            <input type="search" name="search" id="cari" placeholder="Cari transaksi" aria-label="Cari transaksi" value="{{ request('search') }}">
            <kbd>Ctrl K</kbd>
        </form>
        <span class="spacer"></span>
        <a href="{{ url()->current() }}" class="round" title="Muat ulang" aria-label="Muat ulang"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8M3 3v5h5"/></svg></a>
        <a href="{{ route('notifikasi.index') }}" class="round" title="Notifikasi" aria-label="Lihat notifikasi"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10.3 21a2 2 0 0 0 3.4 0"/></svg>
            @if($jumlahNotifikasi > 0)<span class="dot">{{ $jumlahNotifikasi > 99 ? '99+' : $jumlahNotifikasi }}</span>@endif
        </a>
        <span class="avatar">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
        <div class="who"><strong>{{ $user->name }}</strong><small>{{ ucfirst($user->role) }}</small></div>
    </header>

    @hasSection('tanpa-judul')
    @else
        <h1 class="page-title">@yield('page-title', View::getSection('title'))</h1>
    @endif

    <main class="container">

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
</div>

<script>
    document.addEventListener('keydown', e => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); document.getElementById('cari').focus(); }
    });
</script>
<script>
    document.getElementById('ciutkan').addEventListener('click', () => {
        const root = document.documentElement;
        root.dataset.side = root.dataset.side === 'mini' ? 'open' : 'mini';
        try { localStorage.setItem('sidebar', root.dataset.side); } catch (e) {}
    });
</script>
<script>
    // Pudar halus sebelum pindah halaman
    (function () {
        if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        document.addEventListener('click', function (e) {
            var a = e.target.closest && e.target.closest('a[href]');
            if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            if (a.target && a.target !== '_self' || a.hasAttribute('download')) return;
            var u = new URL(a.href, location.href);
            if (u.origin !== location.origin || (u.pathname === location.pathname && u.search === location.search)) return;
            e.preventDefault();
            document.body.classList.add('keluar');
            setTimeout(function () { location.href = a.href; }, 190);
        });
        window.addEventListener('pageshow', function () { document.body.classList.remove('keluar'); });
    })();
</script>



{{-- ================= MOBILE BOTTOM NAVIGATION ================= --}}

<nav class="bottom-nav" aria-label="Menu utama">
    @foreach([
        ['dashboard', 'dashboard', 'Beranda', 'm3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z'],
        ['transaksi.index', 'transaksi.*', 'Transaksi', 'M7 4 3 8l4 4M3 8h14M17 12l4 4-4 4M21 16H7'],
        ['kas.index', 'kas.*', 'Kas', 'M3 7a2 2 0 0 1 2-2h14v4M3 7v11a2 2 0 0 0 2 2h16V9H5a2 2 0 0 1-2-2zM17 14h.01'],
        ['laporan.index', 'laporan.*', 'Laporan', 'M4 20V10M10 20V4M16 20v-7M22 20H2'],
    ] as [$rute, $pola, $label, $ikon])
        <a href="{{ route($rute) }}" class="{{ request()->routeIs($pola) ? 'active' : '' }}">
            <span class="bottom-icon"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $ikon }}"/></svg></span>
            <span>{{ $label }}</span>
        </a>
    @endforeach

    <details>
        <summary class="{{ request()->routeIs('kategori.*', 'kegiatan.*', 'anggota.*', 'notifikasi.*') ? 'active' : '' }}">
            <span class="bottom-icon"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h.01M12 12h.01M19 12h.01"/></svg></span>
            <span>Lainnya</span>
        </summary>
        <div class="lainnya-menu">
            @if($canManageFinance)
                <a href="{{ route('kategori.index') }}">Kategori</a>
                <a href="{{ route('kegiatan.index') }}">Kegiatan</a>
            @endif
            @if($isAdmin)
                <a href="{{ route('anggota.index') }}">Anggota</a>
            @endif
            <a href="{{ route('notifikasi.index') }}">Notifikasi</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </div>
    </details>
</nav>

@else

    {{-- Halaman untuk pengguna yang belum login, misalnya halaman login --}}
    @yield('content')

@endif

</body>
</html>
