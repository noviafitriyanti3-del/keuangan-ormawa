
@extends('layouts.keuangan')

@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')

@section('content')

<style>
    .anggota-form-wrapper {
        max-width: 850px;
        margin: 0 auto;
    }

    .anggota-form-header {
        margin-bottom: 24px;
    }

    .anggota-back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #737373;
        text-decoration: none;
        font-size: 13px;
        margin-bottom: 18px;
        transition: color .2s ease;
    }

    .anggota-back-link:hover {
        color: #7A1626;
    }

    .anggota-form-header h2 {
        font-size: 23px;
        font-weight: 700;
        color: #171717;
        margin: 0 0 7px;
    }

    .anggota-form-header p {
        color: #737373;
        font-size: 13px;
        margin: 0;
    }

    .anggota-form-card {
        background: #FFFFFF;
        border: 1px solid #E5E5E5;
        border-radius: 12px;
        overflow: hidden;
    }

    .anggota-form-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #EEEEEE;
    }

    .anggota-form-card-header h4 {
        font-size: 15px;
        font-weight: 700;
        color: #171717;
        margin: 0 0 5px;
    }

    .anggota-form-card-header p {
        color: #737373;
        font-size: 12px;
        margin: 0;
    }

    .anggota-form-body {
        padding: 25px;
    }

    .anggota-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .anggota-form-group {
        margin-bottom: 20px;
    }

    .anggota-form-group.full-width {
        grid-column: 1 / -1;
    }

    .anggota-form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #404040;
        margin-bottom: 8px;
    }

    .anggota-form-group input,
    .anggota-form-group select {
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid #D4D4D4;
        border-radius: 7px;
        background: #FFFFFF;
        color: #171717;
        font-size: 13px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .anggota-form-group input:focus,
    .anggota-form-group select:focus {
        border-color: #7A1626;
        box-shadow: 0 0 0 3px rgba(122, 22, 38, .08);
    }

    .anggota-form-group input::placeholder {
        color: #A3A3A3;
    }

    .anggota-form-hint {
        display: block;
        color: #737373;
        font-size: 11px;
        margin-top: 6px;
    }

    .anggota-form-divider {
        border: 0;
        border-top: 1px solid #EEEEEE;
        margin: 8px 0 22px;
    }

    .anggota-password-heading {
        font-size: 15px;
        font-weight: 700;
        color: #171717;
        margin-bottom: 6px;
    }

    .anggota-password-description {
        color: #737373;
        font-size: 12px;
        margin-bottom: 20px;
    }

    .anggota-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 20px;
        margin-top: 5px;
        border-top: 1px solid #EEEEEE;
    }

    .anggota-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        min-height: 39px;
        padding: 9px 17px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        transition: .2s ease;
    }

    .anggota-btn-cancel {
        color: #525252;
        background: #FFFFFF;
        border-color: #D4D4D4;
    }

    .anggota-btn-cancel:hover {
        background: #F5F5F5;
        color: #171717;
    }

    .anggota-btn-submit {
        color: #FFFFFF;
        background: #7A1626;
    }

    .anggota-btn-submit:hover {
        background: #4A1118;
    }

    .anggota-form-alert {
        padding: 13px 16px;
        border: 1px solid #FECACA;
        background: #FEF2F2;
        color: #991B1B;
        border-radius: 8px;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .anggota-form-alert ul {
        padding-left: 20px;
        margin: 8px 0 0;
    }

    @media (max-width: 600px) {
        .anggota-form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .anggota-form-body {
            padding: 18px;
        }

        .anggota-form-card-header {
            padding: 17px 18px;
        }

        .anggota-form-header h2 {
            font-size: 20px;
        }

        .anggota-form-actions {
            flex-direction: column-reverse;
        }

        .anggota-btn {
            width: 100%;
        }
    }
</style>

<div class="anggota-form-wrapper">

    <div class="anggota-form-header">
        <a href="{{ route('anggota.index') }}" class="anggota-back-link">
            ← Kembali ke Manajemen Anggota
        </a>

        <h2>Edit Pengguna</h2>
        <p>Perbarui informasi dan hak akses pengguna.</p>
    </div>

    @if($errors->any())
        <div class="anggota-form-alert">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="anggota-form-card">

        <div class="anggota-form-card-header">
            <h4>Informasi Pengguna</h4>
            <p>Ubah identitas akun dan peran pengguna dalam sistem.</p>
        </div>

        <div class="anggota-form-body">

            <form action="{{ route('anggota.update', $anggota->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="anggota-form-grid">

                    <div class="anggota-form-group">
                        <label for="name">Nama Lengkap</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $anggota->name) }}"
                            placeholder="Masukkan nama lengkap"
                            required
                        >
                    </div>

                    <div class="anggota-form-group">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $anggota->email) }}"
                            placeholder="contoh@email.com"
                            required
                        >
                    </div>

                    <div class="anggota-form-group full-width">
                        <label for="role">Peran Pengguna</label>

                        <select id="role" name="role" required>

                            <option value="admin"
                                {{ old('role', $anggota->role) == 'admin' ? 'selected' : '' }}>
                                Admin/Ketua
                            </option>

                            <option value="bendahara"
                                {{ old('role', $anggota->role) == 'bendahara' ? 'selected' : '' }}>
                                Bendahara
                            </option>

                            <option value="anggota"
                                {{ old('role', $anggota->role) == 'anggota' ? 'selected' : '' }}>
                                Anggota
                            </option>

                        </select>

                        <span class="anggota-form-hint">
                            Peran menentukan hak akses pengguna di dalam sistem.
                        </span>
                    </div>

                </div>

                <hr class="anggota-form-divider">

                <h4 class="anggota-password-heading">Ubah Password</h4>

                <p class="anggota-password-description">
                    Kosongkan kedua kolom password jika tidak ingin mengubah password pengguna.
                </p>

                <div class="anggota-form-grid">

                    <div class="anggota-form-group">
                        <label for="password">Password Baru</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                        >
                    </div>

                    <div class="anggota-form-group">
                        <label for="password_confirmation">
                            Konfirmasi Password Baru
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi password baru"
                        >
                    </div>

                </div>

                <div class="anggota-form-actions">

                    <a href="{{ route('anggota.index') }}"
                       class="anggota-btn anggota-btn-cancel">
                        Batal
                    </a>

                    <button type="submit"
                            class="anggota-btn anggota-btn-submit">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
