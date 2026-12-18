
@extends('layouts.keuangan')

@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('anggota.index') }}"
           class="text-decoration-none text-muted">
            ← Kembali ke Manajemen Anggota
        </a>

        <h3 class="fw-bold mt-3 mb-1">Edit Pengguna</h3>
        <p class="text-muted">
            Perbarui informasi dan hak akses pengguna.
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

            <form action="{{ route('anggota.update', $anggota->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Lengkap
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $anggota->name) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', $anggota->email) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Peran Pengguna
                    </label>

                    <select name="role" class="form-select" required>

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
                </div>

                <hr>

                <h6 class="fw-bold mb-3">Ubah Password</h6>

                <p class="text-muted small">
                    Kosongkan password jika tidak ingin mengubah password pengguna.
                </p>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Password Baru
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Minimal 8 karakter">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Konfirmasi Password Baru
                    </label>

                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi password baru">
                </div>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('anggota.index') }}"
                       class="btn btn-light border">
                        Batal
                    </a>

                    <button type="submit"
                            class="btn text-white"
                            style="background:#7A1626;">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>
@endsection
