<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Masuk - Keuangan Ormawa</title>

    <link rel="icon" href="{{ asset('images/logo-ikon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #7A1626; --primary-dark: #4A1118; --accent: #D4B896;
            --surface: rgba(255,255,255,.58); --border: rgba(30,27,27,.09); --field: rgba(255,255,255,.75);
            --text: #1F1B1B; --heading: #2A1A1D; --muted: #6C6566; --link: #7A1626;
            --danger: #B3141C; --success: #146C34;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif; }
        html { color-scheme: light; -webkit-font-smoothing: antialiased; background: linear-gradient(135deg, #F8F7F5, #EFEDEA 55%, #E5E2DD) fixed; }
        body { min-height: 100vh; display: grid; place-items: center; padding: 24px 16px; color: var(--text); font-size: 14px; font-weight: 600; line-height: 1.55; overflow-x: hidden; }

        /* latar: bola cahaya netral + titik halus, supaya kaca terlihat tembus */
        body::before, body::after { content: ''; position: fixed; z-index: -1; border-radius: 50%; pointer-events: none; animation: melayang 20s ease-in-out infinite alternate; }
        body::before { width: 52vmax; height: 52vmax; top: -20vmax; right: -12vmax; background: radial-gradient(circle, #D9D5CF, transparent 68%); opacity: .8; }
        body::after { width: 48vmax; height: 48vmax; bottom: -24vmax; left: -14vmax; background: radial-gradient(circle, #FFFFFF, transparent 68%); animation-delay: -10s; }
        @keyframes melayang { to { transform: translate(-6vmax, 6vmax) scale(1.12); } }
        .titik { position: fixed; inset: 0; z-index: -1; pointer-events: none; background-image: radial-gradient(rgba(30,27,27,.10) 1px, transparent 1px); background-size: 26px 26px; -webkit-mask-image: radial-gradient(ellipse at center, #000 20%, transparent 75%); mask-image: radial-gradient(ellipse at center, #000 20%, transparent 75%); }

        .bungkus { width: 100%; max-width: 430px; animation: naik .7s cubic-bezier(.2,.7,.2,1) backwards; }
        @keyframes naik { from { opacity: 0; transform: translateY(18px); } }

        .kartu { padding: 36px 34px 30px; border-radius: 28px; background: var(--surface); border: 1px solid rgba(255,255,255,.7); -webkit-backdrop-filter: blur(24px) saturate(160%); backdrop-filter: blur(24px) saturate(160%); box-shadow: inset 0 1px 0 rgba(255,255,255,.9), 0 24px 60px rgba(30,27,27,.10), 0 2px 6px rgba(30,27,27,.04); }
        .logo { display: block; width: 100%; max-width: 300px; height: auto; margin: 0 auto 26px; }
        h1 { font-size: 24px; line-height: 32px; font-weight: 800; letter-spacing: -.01em; color: var(--heading); text-align: center; }
        .deskripsi { text-align: center; color: var(--muted); margin: 4px 0 26px; }

        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 7px; font-size: 13px; font-weight: 700; color: var(--heading); }
        .kolom { position: relative; }
        .kolom > .ic { position: absolute; left: 15px; top: 50%; width: 18px; height: 18px; margin-top: -9px; color: var(--muted); pointer-events: none; transition: color .2s; }
        .kolom input { width: 100%; height: 48px; padding: 0 16px 0 44px; border: 1px solid var(--border); border-radius: 14px; background: var(--field); color: var(--text); font-size: 14px; font-weight: 600; outline: none; transition: border-color .2s, box-shadow .2s, background .2s; }
        .kolom input::placeholder { color: #A09A9B; font-weight: 500; }
        .kolom input:focus { border-color: var(--primary); background: #fff; box-shadow: 0 0 0 4px rgba(122,22,38,.10); }
        .kolom:focus-within > .ic { color: var(--primary); }
        .kolom.sandi input { padding-right: 48px; }
        .mata { position: absolute; right: 6px; top: 50%; width: 36px; height: 36px; margin-top: -18px; display: grid; place-items: center; border: 0; border-radius: 10px; background: none; color: var(--muted); cursor: pointer; transition: background .2s, color .2s; }
        .mata:hover { background: rgba(30,27,27,.06); color: var(--primary); }
        .mata .ic { width: 18px; height: 18px; }
        .mata .tutup { display: none; } .mata[aria-pressed="true"] .buka { display: none; } .mata[aria-pressed="true"] .tutup { display: block; }

        .ic { fill: none; stroke: currentColor; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
        .tombol { width: 100%; height: 50px; margin-top: 10px; display: flex; align-items: center; justify-content: center; gap: 8px; border: 0; border-radius: 14px; background: linear-gradient(145deg, #A6263A, var(--primary)); color: #fff; font-size: 15px; font-weight: 700; cursor: pointer; box-shadow: 0 10px 24px rgba(122,22,38,.28); transition: transform .2s, box-shadow .2s, filter .2s; }
        .tombol .ic { width: 18px; height: 18px; transition: transform .2s; }
        .tombol:hover { transform: translateY(-2px); filter: brightness(1.08); box-shadow: 0 14px 28px rgba(122,22,38,.34); }
        .tombol:hover .ic { transform: translateX(3px); }
        :focus-visible { outline: 2px solid var(--primary); outline-offset: 3px; }

        .pesan { padding: 12px 14px; margin-bottom: 18px; border-radius: 14px; font-size: 13px; }
        .pesan.galat { background: rgba(192,23,31,.10); color: var(--danger); }
        .pesan.ok { background: rgba(21,128,61,.12); color: var(--success); }
        .galat-kolom { color: var(--danger); font-size: 12px; margin-top: 6px; }

        .catatan { margin-top: 22px; padding-top: 18px; border-top: 1px solid var(--border); text-align: center; color: var(--muted); font-size: 12.5px; font-weight: 500; }
        .kaki { margin-top: 18px; text-align: center; color: var(--muted); font-size: 12px; font-weight: 500; }

        @media (max-width: 480px) { .kartu { padding: 28px 22px 24px; border-radius: 24px; } .logo { max-width: 250px; } }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; } }
    </style>
</head>

<body>
<div class="titik"></div>

<div class="bungkus">
    <section class="kartu">
        <img class="logo" src="{{ asset('images/logo.png') }}" alt="Keuangan Ormawa">

        <h1>Selamat datang kembali</h1>
        <p class="deskripsi">Masuk dengan akun yang dibuat oleh Admin.</p>

        @if (session('status'))
            <div class="pesan ok">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="pesan galat" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Alamat email</label>
                <div class="kolom">
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 8 8 6 8-6"/></svg>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.id" autocomplete="username" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Kata sandi</label>
                <div class="kolom sandi">
                    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                    <input id="password" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                    <button type="button" class="mata" id="togglePassword" aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <svg class="ic buka" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg class="ic tutup" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 6.1A9.8 9.8 0 0 1 12 6c6.4 0 10 6 10 6a17 17 0 0 1-3.2 3.9M6.6 7.6A16.6 16.6 0 0 0 2 12s3.6 7 10 7a9.6 9.6 0 0 0 4.3-1"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                    </button>
                </div>
                @error('password')<div class="galat-kolom">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="tombol">Masuk <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
        </form>

        <p class="catatan">Belum punya akun? Hubungi Admin organisasi.</p>
    </section>

    <p class="kaki">Sistem Informasi Pengelolaan Keuangan Organisasi Mahasiswa<br>STMIK El Rahma Yogyakarta</p>
</div>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';
        togglePassword.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        togglePassword.setAttribute('aria-pressed', String(isPassword));
    });
</script>

</body>
</html>
