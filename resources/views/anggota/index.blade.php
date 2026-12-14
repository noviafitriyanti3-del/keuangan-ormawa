
@extends('layouts.keuangan')

@section('content')

<style>
    .anggota-page {
        color: #38272a;
    }

    .anggota-header {
        margin-bottom: 28px;
    }

    .anggota-header h3 {
        color: #40151c;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .anggota-header p {
        color: #8b777a;
        margin: 0;
    }

    .btn-maroon {
        background: #7A1626;
        color: #fff;
        border: 1px solid #7A1626;
        border-radius: 9px;
        padding: 10px 18px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
    }

    .btn-maroon:hover {
        background: #5d101d;
        color: #fff;
    }

    .stat-card {
        border: 1px solid #f0e5e6;
        border-radius: 14px;
        background: #fff;
        height: 100%;
        transition: .2s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 18px rgba(64, 21, 28, .08);
    }

    .stat-card .card-body {
        padding: 22px;
    }

    .stat-label {
        color: #8b777a;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .stat-number {
        font-size: 28px;
        font-weight: 700;
        margin: 0;
        color: #40151c;
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .icon-total {
        background: #f8e8eb;
        color: #7A1626;
    }

    .icon-active {
        background: #e5f5eb;
        color: #198754;
    }

    .icon-inactive {
        background: #f1eeee;
        color: #777;
    }

    .anggota-panel {
        background: #fff;
        border: 1px solid #f0e5e6;
        border-radius: 14px;
        overflow: hidden;
    }

    .panel-header {
        padding: 20px 22px;
        border-bottom: 1px solid #f0e5e6;
    }

    .panel-header h5 {
        color: #40151c;
        font-weight: 700;
        margin: 0;
    }

    .panel-body {
        padding: 22px;
    }

    .search-input {
        border: 1px solid #e8dadd;
        border-radius: 9px;
        padding: 11px 14px;
        box-shadow: none !important;
    }

    .search-input:focus {
        border-color: #7A1626;
    }

    .table-anggota {
        margin-bottom: 0;
        white-space: nowrap;
    }

    .table-anggota thead th {
        background: #fbf1f2;
        color: #591c27;
        font-size: 13px;
        font-weight: 700;
        padding: 15px;
        border-bottom: 1px solid #eedfe1;
    }

    .table-anggota tbody td {
        padding: 16px 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f2e9ea;
        color: #514447;
        font-size: 14px;
    }

    .table-anggota tbody tr:last-child td {
        border-bottom: none;
    }

    .table-anggota tbody tr:hover {
        background: #fdf9f9;
    }

    .badge-role,
    .badge-status {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .role-admin {
        background: #f8e3e7;
        color: #8b1e30;
    }

    .role-bendahara {
        background: #fff1d6;
        color: #946200;
    }

    .role-anggota {
        background: #e4f1fa;
        color: #17618b;
    }

    .status-active {
        background: #e3f5e9;
        color: #198754;
    }

    .status-inactive {
        background: #eeeeee;
        color: #666;
    }

    .btn-edit {
        background: #fff;
        border: 1px solid #7A1626;
        color: #7A1626;
        border-radius: 7px;
        padding: 6px 13px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-edit:hover {
        background: #7A1626;
        color: #fff;
    }

    .btn-status {
        border: 1px solid #dc3545;
        color: #dc3545;
        background: #fff;
        border-radius: 7px;
        padding: 6px 12px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-status:hover {
        background: #dc3545;
        color: #fff;
    }

    .action-buttons {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }

    .empty-state {
        padding: 35px 15px !important;
        text-align: center;
        color: #927f82 !important;
    }

    @media (max-width: 768px) {
        .anggota-header {
            align-items: flex-start !important;
            gap: 15px;
            flex-direction: column;
        }

        .anggota-header .btn-maroon {
            width: 100%;
            text-align: center;
        }

        .panel-body {
            padding: 14px;
        }

        .stat-card .card-body {
            padding: 16px;
        }
    }
</style>

<div class="container-fluid anggota-page">

    {{-- HEADER --}}
    <div class="anggota-header d-flex justify-content-between align-items-center">
        <div>
            <h3>Manajemen Anggota</h3>
            <p>Kelola akun Admin, Bendahara, dan Anggota organisasi.</p>
        </div>

        <a href="{{ route('anggota.create') }}" class="btn-maroon">
            + Tambah Pengguna
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-label">Total Pengguna</p>
                            <h3 class="stat-number">{{ $anggota->count() }}</h3>
                        </div>
                        <div class="stat-icon icon-total">👥</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-label">Pengguna Aktif</p>
                            <h3 class="stat-number text-success">
                                {{ $anggota->where('status_aktif', true)->count() }}
                            </h3>
                        </div>
                        <div class="stat-icon icon-active">✓</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-label">Pengguna Nonaktif</p>
                            <h3 class="stat-number text-secondary">
                                {{ $anggota->where('status_aktif', false)->count() }}
                            </h3>
                        </div>
                        <div class="stat-icon icon-inactive">○</div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL ANGGOTA --}}
    <div class="anggota-panel">

        <div class="panel-header">
            <h5>Daftar Pengguna</h5>
        </div>

        <div class="panel-body">

            {{-- PENCARIAN --}}
            <form method="GET" action="{{ route('anggota.index') }}" class="mb-4">
                <div class="input-group">
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        class="form-control search-input"
                        placeholder="Cari nama, email, atau peran..."
                    >

                    <button type="submit" class="btn-maroon ms-2">
                        Cari
                    </button>

                    @if($search !== '')
                        <a href="{{ route('anggota.index') }}"
                           class="btn btn-outline-secondary ms-2"
                           style="border-radius: 9px;">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            {{-- TABEL --}}
            <div class="table-responsive">
                <table class="table table-anggota align-middle">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($anggota as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    {{ $item->name }}
                                </td>

                                <td>{{ $item->email }}</td>

                                <td>
                                    @if($item->role == 'admin')
                                        <span class="badge-role role-admin">
                                            Admin/Ketua
                                        </span>
                                    @elseif($item->role == 'bendahara')
                                        <span class="badge-role role-bendahara">
                                            Bendahara
                                        </span>
                                    @else
                                        <span class="badge-role role-anggota">
                                            Anggota
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($item->status_aktif)
                                        <span class="badge-status status-active">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge-status status-inactive">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="{{ route('anggota.edit', $item->id) }}"
                                           class="btn-edit">
                                            Edit
                                        </a>

                                        @if($item->id != auth()->id())
                                            <form action="{{ route('anggota.status', $item->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin mengubah status pengguna ini?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="btn-status">
                                                    {{ $item->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="empty-state">
                                    @if($search !== '')
                                        Data dengan kata kunci
                                        "<strong>{{ $search }}</strong>"
                                        tidak ditemukan.
                                    @else
                                        Belum ada data pengguna.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection
