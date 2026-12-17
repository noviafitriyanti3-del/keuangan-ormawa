
@extends('layouts.keuangan')

@section('title', 'Data Transaksi')
@section('page-title', 'Data Transaksi')

@section('content')

<style>
    .transaction-page {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .transaction-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .transaction-header h3 {
        margin: 0 0 6px;
        color: #171717;
        font-size: 19px;
        font-weight: 650;
    }

    .transaction-header p {
        color: #737373;
        font-size: 13px;
        margin: 0;
    }

    .transaction-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 16px;
        border-radius: 9px;
        background: #7A1626;
        color: white;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: background .2s;
    }

    .transaction-primary:hover {
        background: #4A1118;
        color: white;
    }

    .transaction-filter {
        background: #fafafa;
        border: 1px solid #e5e5e5;
        border-radius: 14px;
        padding: 20px;
    }

    .transaction-filter h4 {
        margin: 0 0 17px;
        color: #171717;
        font-size: 14px;
        font-weight: 650;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
    }

    .filter-field label {
        display: block;
        color: #525252;
        font-size: 12px;
        font-weight: 550;
        margin-bottom: 7px;
    }

    .filter-field input,
    .filter-field select {
        width: 100%;
        min-height: 40px;
        padding: 9px 11px;
        background: white;
        color: #171717;
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        font-size: 12px;
        outline: none;
    }

    .filter-field input:focus,
    .filter-field select:focus {
        border-color: #7A1626;
        box-shadow: 0 0 0 3px rgba(122,22,38,.08);
    }

    .filter-actions {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
        margin-top: 17px;
    }

    .filter-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 15px;
        background: white;
        border: 1px solid #e5e5e5;
        color: #525252;
        border-radius: 9px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 550;
    }

    .filter-reset:hover {
        background: #f5f5f5;
        color: #171717;
    }

    .transaction-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        color: #737373;
        font-size: 12px;
    }

    .transaction-info strong {
        color: #171717;
        font-weight: 650;
    }

    .transaction-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e5e5e5;
        border-radius: 11px;
    }

    .transaction-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
        white-space: nowrap;
    }

    .transaction-table th {
        padding: 13px 14px;
        background: #fafafa;
        color: #737373;
        font-size: 10px;
        font-weight: 650;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .45px;
        border-bottom: 1px solid #e5e5e5;
    }

    .transaction-table td {
        padding: 14px;
        color: #525252;
        font-size: 12px;
        border-bottom: 1px solid #eeeeee;
        vertical-align: middle;
    }

    .transaction-table tbody tr:last-child td {
        border-bottom: none;
    }

    .transaction-table tbody tr:hover {
        background: #fafafa;
    }

    .transaction-table .amount {
        color: #171717;
        font-weight: 650;
    }

    .transaction-table .description {
        color: #171717;
        font-weight: 550;
    }

    .transaction-badge {
        display: inline-flex;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 650;
    }

    .transaction-badge.income {
        color: #166534;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
    }

    .transaction-badge.expense {
        color: #7A1626;
        background: #fff1f2;
        border: 1px solid #fecdd3;
    }

    .transaction-proof {
        color: #7A1626;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
    }

    .transaction-proof:hover {
        text-decoration: underline;
    }

    .transaction-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .transaction-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 9px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
    }

    .action-detail {
        background: #f5f5f5;
        color: #404040;
        border-color: #e5e5e5;
    }

    .action-edit {
        background: #fffbeb;
        color: #92400e;
        border-color: #fde68a;
    }

    .action-delete {
        background: #fff1f2;
        color: #9f1239;
        border-color: #fecdd3;
    }

    .transaction-actions form {
        margin: 0;
    }

    .transaction-empty {
        text-align: center;
        padding: 35px 15px !important;
        color: #737373 !important;
    }

    .transaction-alert {
        padding: 12px 15px;
        border-radius: 9px;
        font-size: 12px;
        margin-bottom: 0;
    }

    .transaction-alert.success {
        background: #f0fdf4;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .transaction-alert.error {
        background: #fff1f2;
        color: #9f1239;
        border: 1px solid #fecdd3;
    }

    .transaction-pagination {
        margin-top: 18px;
    }

    @media (max-width: 850px) {
        .filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 520px) {
        .filter-grid {
            grid-template-columns: 1fr;
        }

        .transaction-filter {
            padding: 16px;
        }

        .transaction-header h3 {
            font-size: 17px;
        }

        .transaction-primary {
            width: 100%;
        }

        .transaction-info {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="panel transaction-page">

    {{-- HEADER --}}
    <div class="transaction-header">
        <div>
            <h3>Daftar Transaksi Keuangan</h3>
            <p>
                Catat dan pantau seluruh pemasukan serta pengeluaran organisasi.
            </p>
        </div>

        @if(auth()->user()->role === 'bendahara')
            <a href="{{ route('transaksi.create') }}" class="transaction-primary">
                <span>+</span> Tambah Transaksi
            </a>
        @endif
    </div>

    {{-- NOTIFIKASI SUKSES --}}
    @if(session('success'))
        <div class="transaction-alert success">
            {{ session('success') }}
        </div>
    @endif

    {{-- NOTIFIKASI VALIDASI --}}
    @if($errors->any())
        <div class="transaction-alert error">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin:8px 0 0 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FILTER DAN PENCARIAN --}}
    <div class="transaction-filter">

        <h4>Filter dan Pencarian Transaksi</h4>

        <form action="{{ route('transaksi.index') }}" method="GET">

            <div class="filter-grid">

                <div class="filter-field">
                    <label>Kata Kunci</label>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari keterangan atau kategori..."
                    >
                </div>

                <div class="filter-field">
                    <label>Jenis Transaksi</label>
                    <select name="jenis">
                        <option value="">Semua Jenis</option>
                        <option value="pemasukan"
                            {{ request('jenis') == 'pemasukan' ? 'selected' : '' }}>
                            Pemasukan
                        </option>
                        <option value="pengeluaran"
                            {{ request('jenis') == 'pengeluaran' ? 'selected' : '' }}>
                            Pengeluaran
                        </option>
                    </select>
                </div>

                <div class="filter-field">
                    <label>Kategori</label>
                    <select name="kategori_id">
                        <option value="">Semua Kategori</option>

                        @foreach($kategoris as $kategori)
                            <option
                                value="{{ $kategori->id }}"
                                {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}
                            >
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label>Tanggal Mulai</label>
                    <input
                        type="date"
                        name="tanggal_mulai"
                        value="{{ request('tanggal_mulai') }}"
                    >
                </div>

                <div class="filter-field">
                    <label>Tanggal Selesai</label>
                    <input
                        type="date"
                        name="tanggal_selesai"
                        value="{{ request('tanggal_selesai') }}"
                    >
                </div>

            </div>

            <div class="filter-actions">
                <button type="submit" class="transaction-primary">
                    Cari Transaksi
                </button>

                <a href="{{ route('transaksi.index') }}" class="filter-reset">
                    Reset Filter
                </a>
            </div>

        </form>
    </div>

    {{-- INFORMASI HASIL --}}
    <div class="transaction-info">
        <span>
            Menampilkan <strong>{{ $transaksis->count() }}</strong>
            transaksi pada halaman ini
        </span>

        <span>
            Total hasil pencarian:
            <strong>{{ $transaksis->total() }}</strong> transaksi
        </span>
    </div>

    {{-- TABEL TRANSAKSI --}}
    <div class="transaction-table-wrapper">

        <table class="transaction-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Sumber / Tujuan</th>
                    <th>Keterangan</th>
                    <th>Kategori</th>
                    <th>Kas</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Bukti</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($transaksis as $item)

                    <tr>
                        <td>
                            {{ $transaksis->firstItem() + $loop->index }}
                        </td>

                        <td>
                            {{ $item->tanggal->format('d-m-Y') }}
                        </td>

                        <td>
                            {{ $item->sumber_atau_tujuan ?? '-' }}
                        </td>

                        <td class="description">
                            {{ $item->keterangan ?? '-' }}
                        </td>

                        <td>
                            {{ $item->kategori->nama_kategori ?? '-' }}
                        </td>

                        <td>
                            {{ $item->kas->nama_kas ?? '-' }}
                        </td>

                        <td>
                            @if($item->jenis == 'pemasukan')
                                <span class="transaction-badge income">
                                    Pemasukan
                                </span>
                            @else
                                <span class="transaction-badge expense">
                                    Pengeluaran
                                </span>
                            @endif
                        </td>

                        <td class="amount">
                            Rp{{ number_format((float) $item->jumlah, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($item->bukti_transaksi)
                                <a
                                    href="{{ asset('storage/' . $item->bukti_transaksi) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="transaction-proof"
                                >
                                    Lihat Bukti
                                </a>
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            <div class="transaction-actions">

                                {{-- DETAIL --}}
                                <a
                                    href="{{ route('transaksi.show', $item->id) }}"
                                    class="transaction-action action-detail"
                                >
                                    Detail
                                </a>

                                {{-- EDIT DAN HAPUS BENDAHARA --}}
                                @if(auth()->user()->role === 'bendahara')

                                    <a
                                        href="{{ route('transaksi.edit', $item->id) }}"
                                        class="transaction-action action-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('transaksi.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="transaction-action action-delete"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                @endif

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="10" class="transaction-empty">
                            Tidak ada transaksi yang sesuai dengan pencarian.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="transaction-pagination">
        {{ $transaksis->withQueryString()->links() }}
    </div>

</div>

@endsection
