
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Keuangan Ormawa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #7A1626;
            --primary-dark: #4A1118;
            --accent: #D4B896;
            --background: #FAF7F5;
            --text: #1F1416;
            --muted: #756568;
            --border: #E7DED6;
            --danger: #C0171F;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            background: var(--background);
            color: var(--text);
        }

        .login-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
        }

        /* Panel kiri */
        .login-left {
            background: linear-gradient(
                135deg,
                #7C2232,
                var(--primary-dark)
            );

            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
        }

        .logo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px solid var(--accent);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 25px;
            color: white;
        }

        .login-left h1 {
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .login-left p {
            color: #F0D5D8;
            font-size: 14px;
            line-height: 1.8;
            max-width: 380px;
        }

        .left-footer {
            margin-top: 45px;
            font-size: 11px;
            color: #E8C7CB;
        }

        /* Panel kanan */
        .login-right {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
        }

        .login-form {
            width: 100%;
            max-width: 380px;
        }

        .login-form h2 {
            font-size: 27px;
            color: var(--primary);
            margin-bottom: 9px;
        }

        .login-description {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            height: 48px;
            padding: 0 14px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: white;
            font-size: 13px;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-group input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(122, 22, 38, 0.08);
        }

        .form-group input::placeholder {
            color: #A69A9B;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 65px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--primary);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .login-button {
            width: 100%;
            height: 48px;
            margin-top: 8px;
            border: none;
            border-radius: 9px;
            background: var(--primary);
            color: white;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
        }

        .login-button:hover {
            background: var(--primary-dark);
        }

        .login-button:focus-visible,
        .toggle-password:focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 3px;
        }

        /* Pesan error */
        .error-message {
            padding: 12px 14px;
            margin-bottom: 20px;
            border-radius: 9px;
            background: #FDE8E8;
            color: var(--danger);
            font-size: 12px;
            line-height: 1.6;
        }

        .field-error {
            color: var(--danger);
            font-size: 12px;
            margin-top: 6px;
        }

        .login-footer {
            margin-top: 28px;
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        /* Responsif */
        @media (max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
            }

            .login-left {
                min-height: 220px;
                padding: 30px 20px;
            }

            .logo {
                width: 65px;
                height: 65px;
                font-size: 30px;
                border-width: 3px;
                margin-bottom: 12px;
            }

            .login-left h1 {
                font-size: 23px;
            }

            .login-left p {
                font-size: 12px;
            }

            .left-footer {
                display: none;
            }

            .login-right {
                padding: 35px 22px;
            }

            .login-form {
                max-width: 420px;
            }

            .login-form h2 {
                font-size: 24px;
            }
        }

        @media (max-width: 380px) {
            .login-left {
                min-height: 190px;
            }

            .login-right {
                padding: 28px 18px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    {{-- Panel kiri --}}
    <div class="login-left">

        <div class="logo">
            K
        </div>

        <h1>Keuangan Ormawa</h1>

        <p>
            Sistem Informasi Pengelolaan Keuangan Organisasi Mahasiswa
            untuk pengelolaan keuangan yang transparan, tertib,
            dan akuntabel.
        </p>

        <div class="left-footer">
            © {{ date('Y') }} Keuangan Ormawa. All Rights Reserved.
        </div>

    </div>

    {{-- Panel kanan --}}
    <div class="login-right">

        <div class="login-form">

            <h2>Selamat Datang</h2>

            <p class="login-description">
                Masuk ke akun Anda untuk melanjutkan
                pengelolaan keuangan organisasi mahasiswa.
            </p>

            {{-- Status session --}}
            @if (session('status'))
                <div class="error-message" style="background:#DCFCE7;color:#166534;">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Pesan error --}}
            @if ($errors->any())
                <div class="error-message" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="form-group">

                    <label for="email">
                        Alamat Email *
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.id"
                        autocomplete="username"
                        required
                        autofocus
                    >

                    @error('email')
                        <div class="field-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Password --}}
                <div class="form-group">

                    <label for="password">
                        Kata Sandi *
                    </label>

                    <div class="password-wrapper">

                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                            aria-label="Tampilkan kata sandi"
                            aria-pressed="false"
                        >
                            Lihat
                        </button>

                    </div>

                    @error('password')
                        <div class="field-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Tombol login --}}
                <button type="submit" class="login-button">
                    Masuk
                </button>

            </form>

            <div class="login-footer">
                Sistem Informasi Pengelolaan Keuangan<br>
                Organisasi Mahasiswa
            </div>

        </div>

    </div>

</div>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';
        togglePassword.textContent = isPassword ? 'Sembunyikan' : 'Lihat';

        togglePassword.setAttribute(
            'aria-label',
            isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
        );

        togglePassword.setAttribute('aria-pressed', String(isPassword));
    });
</script>

</body>
</html>
