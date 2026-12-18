@extends('layouts.keuangan')

@section('title', 'Tambah Pengguna')
@section('page-title', 'Tambah Pengguna')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('anggota.index') }}"
           class="text-decoration-none text-muted">
            ← Kembali ke Manajemen Anggota
        </a>

        <h3 class="fw-bold mt-3 mb-1">Tambah Pengguna</h3>
        <p class="text-muted">
            Tambahkan akun pengguna baru ke dalam sistem keuangan Ormawa.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('anggota.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Lengkap
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama lengkap"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="contoh@email.com"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Peran Pengguna
                    </label>

                    <select name="role" class="form-select" required>
                        <option value="">-- Pilih Peran --</option>

                        <option value="admin"
                            {{ old('role') == 'admin' ? 'selected' : '' }}>
                            Admin/Ketua
                        </option>

                        <option value="bendahara"
                            {{ old('role') == 'bendahara' ? 'selected' : '' }}>
                            Bendahara
                        </option>

                        <option value="anggota"
                            {{ old('role') == 'anggota' ? 'selected' : '' }}>
                            Anggota
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Password
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Minimal 8 karakter"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Konfirmasi Password
                    </label>

                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi password"
                           required>
                </div>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('anggota.index') }}"
                       class="btn btn-light border">
                        Batal
                    </a>

                    <button type="submit"
                            class="btn text-white"
                            style="background:#7A1626;">
                        Simpan Pengguna
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>
@endsection
