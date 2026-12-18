<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Keuangan Ormawa</title>

    <link rel="icon" href="{{ asset('images/logo-ikon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        document.documentElement.dataset.theme = 'light';
    </script>

    <style>
        :root {
            --primary: #7A1626; --primary-dark: #4A1118; --accent: #D4B896;
            --bg: #F6EFEB; --surface: rgba(255,255,255,.50); --surface-2: rgba(122,22,38,.07); --border: rgba(122,22,38,.14);
            --field: rgba(255,255,255,.7); --link: #7A1626; --kilau: rgba(255,255,255,.85); --bayang: rgba(74,17,24,.10);
            --text: #1F1416; --heading: #4A1118; --muted: #6B585C; --danger: #B3141C; --success: #146C34;
            --blob-a: #C4566A; --blob-b: #D4B896; --blob-op: .55;
        }
        :root[data-theme="dark"] {
            --bg: #140709; --surface: rgba(58,22,30,.42); --surface-2: rgba(255,255,255,.07); --border: rgba(255,255,255,.13);
            --field: rgba(10,3,5,.45); --link: #D4B896; --kilau: rgba(255,255,255,.10); --bayang: rgba(0,0,0,.35);
            --text: #FAF7F5; --heading: #FAF7F5; --muted: #B59EA2; --danger: #FF7B81; --success: #5BD68A;
            --blob-a: #A6263A; --blob-op: .38;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif; }
        html { -webkit-font-smoothing: antialiased; text-rendering: optimizeLegibility; }
        body { font-weight: 600; font-size: 14px; line-height: 1.55; letter-spacing: 0; word-spacing: .06em; font-variant-numeric: tabular-nums; }
        h1, h2, h3, h4 { font-weight: 800; letter-spacing: -.01em; word-spacing: .08em; line-height: 1.25; }
        strong, b, th { font-weight: 800; }
        .nominal, .kartu-masuk h2, .kartu-keluar h2 { font-weight: 800; letter-spacing: -.01em; }
        ::selection { background: rgba(122,22,38,.18); color: inherit; }
        html { color-scheme: light; background: linear-gradient(135deg, #FCF5F1, #F4DEDA 55%, #EBD8C2) fixed; }
        html[data-theme="dark"] { background: linear-gradient(135deg, #1B0A0E, #3A0F18 55%, #130608) fixed; }
        html[data-theme="dark"] { color-scheme: dark; }
        body { min-height: 100vh; color: var(--text); font-size: 14px; line-height: 20px; display: flex; flex-direction: column; overflow-x: hidden; }
        body::before, body::after { content: ''; position: fixed; z-index: -1; width: 55vmax; height: 55vmax; border-radius: 50%; opacity: var(--blob-op); pointer-events: none; animation: melayang 18s ease-in-out infinite alternate; }
        body::before { top: -22vmax; right: -12vmax; background: radial-gradient(circle, var(--blob-a), transparent 68%); }
        body::after { bottom: -28vmax; left: -14vmax; background: radial-gradient(circle, var(--blob-b), transparent 68%); animation-delay: -9s; }
        @keyframes melayang { to { transform: translate(-7vmax, 7vmax) scale(1.15); } }

        .kaca { -webkit-backdrop-filter: blur(20px) saturate(150%); backdrop-filter: blur(20px) saturate(150%); background: var(--surface); border: 1px solid var(--border); }
        .nav { display: flex; align-items: center; justify-content: space-between; height: 68px; padding: 0 24px; border-width: 0 0 1px; }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 600; color: var(--heading); }
        .brand-logo { width: 34px; height: 34px; border-radius: 34px; display: grid; place-items: center; background: linear-gradient(145deg, #E8D3B8, var(--accent)); color: var(--primary-dark); font-weight: 700; }
        .round { width: 36px; height: 36px; border-radius: 36px; display: grid; place-items: center; color: var(--heading); background: var(--field); border: 1px solid var(--border); cursor: pointer; transition: transform .2s; }
        .round:hover { transform: translateY(-2px); }
        .ic { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .ic-matahari { display: none; }
        [data-theme="dark"] .ic-matahari { display: block; } [data-theme="dark"] .ic-bulan { display: none; }

        main { flex: 1; width: 100%; max-width: 1040px; margin: 0 auto; padding: 32px 24px; display: grid; grid-template-columns: 1.15fr 1fr; gap: 14px; align-content: center; }
        .kartu { border-radius: 22px; box-shadow: inset 0 1px 0 var(--kilau), 0 12px 32px var(--bayang); animation: naik .6s cubic-bezier(.2,.7,.2,1) backwards; }
        @keyframes naik { from { opacity: 0; transform: translateY(18px); } }

        .kenalan { display: flex; flex-direction: column; justify-content: space-between; gap: 20px; padding: 24px; text-align: center; color: var(--heading); background: linear-gradient(180deg, rgba(255,255,255,.75), rgba(244,226,222,.7)); }
        .kenalan h1 { font-size: 30px; line-height: 36px; font-weight: 600; letter-spacing: -.02em; margin-bottom: 10px; }
        .bunga { position: relative; height: 92px; margin-top: 12px; }
        .bunga i { position: absolute; left: calc(50% - 13px); bottom: 0; width: 26px; height: 84px; border-radius: 26px; transform-origin: 50% 100%; transform: rotate(var(--r)); background: linear-gradient(180deg, #7A1626, #D4B896); opacity: .9; animation: mekar 1.1s cubic-bezier(.2,.8,.2,1) backwards; }
        @keyframes mekar { from { transform: rotate(0) scaleY(.2); opacity: 0; } }
        .brand-logo { width: 44px; height: 44px; border-radius: 12px; object-fit: contain; background: transparent; }
        .logo-besar { display: block; width: 100%; max-width: 360px; height: auto; margin: 0 auto; filter: drop-shadow(0 8px 14px rgba(122,22,38,.18)); animation: naik .9s cubic-bezier(.2,.7,.2,1) .2s backwards; }
        .fitur { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; list-style: none; }
        .fitur li { padding: 12px 8px; border-radius: 16px; color: #FAF7F5; background: linear-gradient(135deg, #8F1D30, #5A0F1C); font-size: 12px; }
        .fitur b { display: block; font-size: 18px; margin-bottom: 4px; color: var(--accent); }

        .masuk { padding: 28px; animation-delay: .1s; }
        .masuk h2 { font-size: 24px; line-height: 32px; font-weight: 600; color: var(--heading); }
        .deskripsi { color: var(--muted); margin: 4px 0 24px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 6px; }
        .form-group input { width: 100%; height: 44px; padding: 0 16px; border: 1px solid var(--border); border-radius: 30px; background: var(--field); color: var(--text); font-size: 14px; outline: none; }
        .form-group input:focus { border-color: var(--link); box-shadow: 0 0 0 3px rgba(212,184,150,.35); }
        .password-wrapper { position: relative; }
        .password-wrapper input { padding-right: 110px; }
        .toggle-password { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); border: 0; background: none; color: var(--link); font-size: 12px; font-weight: 600; padding: 6px 10px; cursor: pointer; }
        .login-button { width: 100%; height: 44px; margin-top: 8px; border: 0; border-radius: 30px; background: linear-gradient(145deg, #A6263A, var(--primary)); color: #fff; font-size: 14px; font-weight: 600; cursor: pointer; transition: transform .2s, filter .2s; }
        .login-button:hover { transform: translateY(-2px); filter: brightness(1.12); }
        :focus-visible { outline: 2px solid var(--link); outline-offset: 3px; }
        .error-message { padding: 12px 14px; margin-bottom: 18px; border-radius: 14px; background: rgba(192,23,31,.12); color: var(--danger); }
        .field-error { color: var(--danger); font-size: 12px; margin-top: 6px; }
        .catatan { margin-top: 18px; text-align: center; color: var(--muted); font-size: 12px; }

        @media (max-width: 760px) {
            .nav { height: 60px; padding: 0 16px; }
            main { grid-template-columns: minmax(0,1fr); padding: 16px 12px 32px; align-content: start; }
            .masuk { order: -1; padding: 22px; }
            .logo-besar { max-width: 260px; }
            .kenalan { background: linear-gradient(180deg, rgba(255,255,255,.8), rgba(244,226,222,.75)); }
        }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; } }
    </style>
</head>

<body>

<header class="nav kaca">
    <div class="brand"><img class="brand-logo" src="{{ asset('images/logo-ikon.png') }}" alt=""> Keuangan Ormawa</div>
</header>

<main>

    <section class="kartu kaca kenalan">
        <img class="logo-besar" src="{{ asset('images/logo.png') }}" alt="Logo Keuangan Ormawa" width="800" height="672">
        <div>
            <p>Sistem Informasi Pengelolaan Keuangan Organisasi Mahasiswa.</p>
        </div>
        <ul class="fitur">
            <li><b>⇄</b>Catat transaksi</li>
            <li><b>Σ</b>Pantau saldo kas</li>
            <li><b>↗</b>Unduh laporan PDF</li>
        </ul>
    </section>

    <section class="kartu kaca masuk">
        <h2>Selamat Datang</h2>
        <p class="deskripsi">Masuk dengan akun yang dibuat oleh Admin.</p>

        @if (session('status'))
            <div class="error-message" style="background:rgba(21,128,61,.13); color:var(--success);">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="error-message" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Alamat Email *</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.id" autocomplete="username" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi *</label>
                <div class="password-wrapper">
                    <input id="password" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                    <button type="button" class="toggle-password" id="togglePassword" aria-label="Tampilkan kata sandi" aria-pressed="false">Lihat</button>
                </div>
                @error('password')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="login-button">Masuk</button>
        </form>

        <p class="catatan">Belum punya akun? Hubungi Admin organisasi.</p>
    </section>

</main>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';
        togglePassword.textContent = isPassword ? 'Sembunyikan' : 'Lihat';
        togglePassword.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        togglePassword.setAttribute('aria-pressed', String(isPassword));
    });
</script>

</body>
</html>
