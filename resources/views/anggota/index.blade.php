
@extends('layouts.keuangan')

@section('title', 'Manajemen Anggota')
@section('page-title', 'Manajemen Anggota')

@section('content')

<style>
    .anggota-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
        color: #171717;
    }

    .anggota-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .anggota-header h3 {
        margin: 0 0 6px;
        color: #171717;
        font-size: 20px;
        font-weight: 700;
    }

    .anggota-header p {
        margin: 0;
        color: #737373;
        font-size: 13px;
    }

    .btn-maroon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 39px;
        padding: 0 16px;
        border: 1px solid #7A1626;
        border-radius: 7px;
        background: #7A1626;
        color: #FFFFFF;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-maroon:hover {
        background: #4A1118;
        border-color: #4A1118;
        color: #FFFFFF;
    }

    .anggota-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
    }

    .anggota-stat-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 20px;
        border: 1px solid #E5E5E5;
        border-radius: 10px;
        background: #FFFFFF;
    }

    .stat-label {
        margin: 0 0 9px;
        color: #737373;
        font-size: 12px;
        font-weight: 500;
    }

    .stat-number {
        margin: 0;
        color: #171717;
        font-size: 27px;
        font-weight: 700;
        line-height: 1.2;
    }

    .stat-number.active {
        color: #15803D;
    }

    .stat-number.inactive {
        color: #737373;
    }

    .stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 9px;
        font-size: 19px;
        font-weight: 700;
    }

    .icon-total {
        background: #F8E8EB;
        color: #7A1626;
    }

    .icon-active {
        background: #DCFCE7;
        color: #15803D;
    }

    .icon-inactive {
        background: #F5F5F5;
        color: #737373;
    }

    .anggota-panel {
        overflow: hidden;
        border: 1px solid #E5E5E5;
        border-radius: 10px;
        background: #FFFFFF;
    }

    .anggota-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 18px 21px;
        border-bottom: 1px solid #E5E5E5;
    }

    .anggota-panel-header h5 {
        margin: 0;
        color: #171717;
        font-size: 15px;
        font-weight: 700;
    }

    .anggota-panel-body {
        padding: 20px;
    }

    .anggota-search {
        display: flex;
        gap: 9px;
        margin-bottom: 20px;
    }

    .anggota-search input {
        flex: 1;
        min-width: 0;
        height: 40px;
        padding: 0 13px;
        border: 1px solid #D4D4D4;
        border-radius: 7px;
        background: #FFFFFF;
        color: #171717;
        font-size: 13px;
        outline: none;
    }

    .anggota-search input:focus {
        border-color: #7A1626;
        box-shadow: 0 0 0 3px rgba(122, 22, 38, .08);
    }

    .anggota-search input::placeholder {
        color: #A3A3A3;
    }

    .btn-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 0 13px;
        border: 1px solid #D4D4D4;
        border-radius: 7px;
        background: #FFFFFF;
        color: #525252;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-reset:hover {
        background: #F5F5F5;
        color: #171717;
    }

    .anggota-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .table-anggota {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
        white-space: nowrap;
        font-size: 13px;
    }

    .table-anggota thead th {
        padding: 13px 14px;
        border-top: 1px solid #E5E5E5;
        border-bottom: 1px solid #E5E5E5;
        background: #FAFAFA;
        color: #525252;
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .3px;
    }

    .table-anggota tbody td {
        padding: 14px;
        border-bottom: 1px solid #EEEEEE;
        color: #525252;
        vertical-align: middle;
    }

    .table-anggota tbody tr:last-child td {
        border-bottom: none;
    }

    .table-anggota tbody tr:hover {
        background: #FAFAFA;
    }

    .anggota-name {
        color: #262626 !important;
        font-weight: 600;
    }

    .anggota-email {
        color: #737373 !important;
    }

    .badge-role,
    .badge-status {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .role-admin {
        background: #F8E8EB;
        color: #7A1626;
    }

    .role-bendahara {
        background: #FEF3C7;
        color: #92400E;
    }

    .role-anggota {
        background: #E0F2FE;
        color: #075985;
    }

    .status-active {
        background: #DCFCE7;
        color: #166534;
    }

    .status-inactive {
        background: #F5F5F5;
        color: #737373;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
    }

    .btn-edit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 30px;
        padding: 0 11px;
        border: 1px solid #D4D4D4;
        border-radius: 6px;
        background: #FFFFFF;
        color: #404040;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
    }

    .btn-edit:hover {
        border-color: #7A1626;
        color: #7A1626;
    }

    .btn-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 30px;
        padding: 0 10px;
        border: 1px solid #FECACA;
        border-radius: 6px;
        background: #FEF2F2;
        color: #B91C1C;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .btn-status:hover {
        background: #FEE2E2;
    }

    .empty-state {
        padding: 38px 15px !important;
        color: #737373 !important;
        text-align: center;
        white-space: normal;
    }

    .anggota-alert {
        padding: 12px 15px;
        border-radius: 7px;
        font-size: 13px;
    }

    @media (max-width: 768px) {
        .anggota-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .anggota-header .btn-maroon {
            width: 100%;
        }

        .anggota-stat-grid {
            grid-template-columns: 1fr;
        }

        .anggota-panel-body {
            padding: 14px;
        }

        .anggota-panel-header {
            padding: 16px;
        }
    }

    @media (max-width: 480px) {
        .anggota-search {
            flex-wrap: wrap;
        }

        .anggota-search input {
            flex-basis: 100%;
        }

        .anggota-search .btn-maroon,
        .anggota-search .btn-reset {
            flex: 1;
        }

        .stat-number {
            font-size: 24px;
        }
    }
</style>

<div class="anggota-page">

    {{-- HEADER --}}
    <div class="anggota-header">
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
        <div class="alert alert-success alert-dismissible fade show anggota-alert" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show anggota-alert" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger anggota-alert">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="anggota-stat-grid">

        <div class="anggota-stat-card">
            <div>
                <p class="stat-label">Total Pengguna</p>
                <h3 class="stat-number">{{ $anggota->count() }}</h3>
            </div>
            <div class="stat-icon icon-total">U</div>
        </div>

        <div class="anggota-stat-card">
            <div>
                <p class="stat-label">Pengguna Aktif</p>
                <h3 class="stat-number active">
                    {{ $anggota->where('status_aktif', true)->count() }}
                </h3>
            </div>
            <div class="stat-icon icon-active">✓</div>
        </div>

        <div class="anggota-stat-card">
            <div>
                <p class="stat-label">Pengguna Nonaktif</p>
                <h3 class="stat-number inactive">
                    {{ $anggota->where('status_aktif', false)->count() }}
                </h3>
            </div>
            <div class="stat-icon icon-inactive">○</div>
        </div>

    </div>

    {{-- DAFTAR PENGGUNA --}}
    <div class="anggota-panel">

        <div class="anggota-panel-header">
            <h5>Daftar Pengguna</h5>
        </div>

        <div class="anggota-panel-body">

            {{-- PENCARIAN --}}
            <form method="GET" action="{{ route('anggota.index') }}" class="anggota-search">

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama, email, atau peran..."
                >

                <button type="submit" class="btn-maroon">
                    Cari
                </button>

                @if($search !== '')
                    <a href="{{ route('anggota.index') }}" class="btn-reset">
                        Reset
                    </a>
                @endif

            </form>

            {{-- TABEL --}}
            <div class="anggota-table-wrapper">
                <table class="table-anggota">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th>Status</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($anggota as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="anggota-name">
                                    {{ $item->name }}
                                </td>

                                <td class="anggota-email">
                                    {{ $item->email }}
                                </td>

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

                                        <a
                                            href="{{ route('anggota.edit', $item->id) }}"
                                            class="btn-edit"
                                        >
                                            Edit
                                        </a>

                                        @if($item->id != auth()->id())
                                            <form
                                                action="{{ route('anggota.status', $item->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin mengubah status pengguna ini?')"
                                            >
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
