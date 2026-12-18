
@extends('layouts.keuangan')

@section('title', 'Notifikasi')
@section('page-title', 'Notifikasi')

@section('content')

<style>
    .notif-wrapper {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .notif-summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .notif-card {
        background: var(--surface-2);
        padding: 20px;
        border-radius: 12px;
        border: 1px solid var(--border);
    }

    .notif-card h4 {
        margin: 0 0 8px;
        font-size: 14px;
        color: var(--muted);
    }

    .notif-card .number {
        font-size: 26px;
        font-weight: 800;
        color: var(--heading);
    }

    .notif-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .notif-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .notif-item {
        background: var(--surface-2);
        border: 1px solid var(--border);
        border-left: 5px solid var(--border);
        border-radius: 10px;
        padding: 18px;
        display: flex;
        justify-content: space-between;
        gap: 15px;
        align-items: flex-start;
    }

    .notif-item.unread {
        background: var(--surface-2);
        border-left-color: #7A1626;
    }

    .notif-content {
        flex: 1;
    }

    .notif-content h4 {
        margin: 0 0 8px;
        color: var(--heading);
        font-size: 16px;
    }

    .notif-content p {
        margin: 0 0 10px;
        color: var(--muted);
        line-height: 1.6;
    }

    .notif-date {
        font-size: 12px;
        color: var(--muted);
    }

    .notif-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .badge-unread {
        background: var(--surface-2);
        color: var(--danger);
    }

    .badge-read {
        background: var(--ok-bg);
        color: var(--success);
    }

    .badge-success {
        background: var(--ok-bg);
        color: var(--success);
    }

    .badge-warning {
        background: var(--surface-2);
        color: var(--heading);
    }

    .badge-danger {
        background: var(--bad-bg);
        color: var(--danger);
    }

    .badge-info {
        background: var(--ok-bg);
        color: var(--success);
    }

    .notif-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 125px;
    }

    .notif-btn {
        border: none;
        border-radius: 7px;
        padding: 9px 12px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        text-align: center;
        text-decoration: none;
    }

    .btn-read {
        background: #7A1626;
        color: #fff;
    }

    .btn-delete {
        background: var(--bad-bg);
        color: var(--danger);
    }

    .btn-all-read {
        background: #7A1626;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 15px;
        cursor: pointer;
        font-weight: 700;
    }

    .notif-empty {
        background: var(--surface-2);
        padding: 45px 20px;
        text-align: center;
        border: 1px solid var(--border);
        border-radius: 12px;
        color: var(--muted);
    }

    .notif-alert {
        padding: 12px 15px;
        background: var(--ok-bg);
        color: var(--muted);
        border-radius: 8px;
    }

    @media (max-width: 700px) {
        .notif-summary {
            grid-template-columns: 1fr;
        }

        .notif-item {
            flex-direction: column;
        }

        .notif-actions {
            flex-direction: row;
            width: 100%;
        }
    }
</style>

<div class="notif-wrapper">

    {{-- PESAN SUKSES --}}
    @if(session('success'))
        <div class="notif-alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- RINGKASAN NOTIFIKASI --}}
    <div class="notif-summary">

        <div class="notif-card">
            <h4>Total Notifikasi</h4>
            <div class="number">
                {{ $jumlahBelumDibaca + $jumlahSudahDibaca }}
            </div>
        </div>

        <div class="notif-card">
            <h4>Belum Dibaca</h4>
            <div class="number">
                {{ $jumlahBelumDibaca }}
            </div>
        </div>

        <div class="notif-card">
            <h4>Sudah Dibaca</h4>
            <div class="number">
                {{ $jumlahSudahDibaca }}
            </div>
        </div>

    </div>

    {{-- DAFTAR NOTIFIKASI --}}
    <div class="panel">

        <div class="notif-header">
            <div>
                <h3 style="margin:0; color:var(--heading);">
                    Daftar Notifikasi
                </h3>
                <p style="margin:5px 0 0; color:var(--muted); font-size:13px;">
                    Informasi aktivitas dan transaksi organisasi.
                </p>
            </div>

            @if($jumlahBelumDibaca > 0)
                <form action="{{ route('notifikasi.bacaSemua') }}"
                      method="POST">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn-all-read">
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>

        @if($notifikasis->count() > 0)

            <div class="notif-list">

                @foreach($notifikasis as $notifikasi)

                    <div class="notif-item {{ $notifikasi->dibaca_at === null ? 'unread' : '' }}">

                        <div class="notif-content">

                            {{-- STATUS BACA --}}
                            @if($notifikasi->dibaca_at === null)
                                <span class="notif-badge badge-unread">
                                    Belum Dibaca
                                </span>
                            @else
                                <span class="notif-badge badge-read">
                                    Sudah Dibaca
                                </span>
                            @endif

                            {{-- JENIS NOTIFIKASI --}}
                            @php
                                $tipe = $notifikasi->tipe ?? 'info';
                            @endphp

                            <div>
                                <span class="notif-badge badge-{{ $tipe }}">
                                    {{ ucfirst($tipe) }}
                                </span>
                            </div>

                            <h4>
                                {{ $notifikasi->judul }}
                            </h4>

                            <p>
                                {{ $notifikasi->pesan }}
                            </p>

                            <div class="notif-date">
                                {{ $notifikasi->created_at->format('d M Y, H:i') }}
                            </div>

                            @if($notifikasi->dibaca_at)
                                <div class="notif-date" style="margin-top:4px;">
                                    Dibaca pada:
                                    {{ $notifikasi->dibaca_at->format('d M Y, H:i') }}
                                </div>
                            @endif

                            @if($notifikasi->link)
                                <div style="margin-top:10px;">
                                    <a href="{{ url($notifikasi->link) }}"
                                       style="color:var(--heading); font-size:13px; font-weight:700;">
                                        Lihat Detail
                                    </a>
                                </div>
                            @endif

                        </div>

                        <div class="notif-actions">

                            {{-- TOMBOL TANDAI DIBACA --}}
                            @if($notifikasi->dibaca_at === null)

                                <form action="{{ route('notifikasi.dibaca', $notifikasi->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="notif-btn btn-read"
                                            style="width:100%;">
                                        Tandai Dibaca
                                    </button>
                                </form>

                            @endif

                            {{-- TOMBOL HAPUS --}}
                            <form action="{{ route('notifikasi.destroy', $notifikasi->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus notifikasi ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="notif-btn btn-delete"
                                        style="width:100%;">
                                    Hapus
                                </button>
                            </form>

                        </div>

                    </div>

                @endforeach

            </div>

            {{-- PAGINATION --}}
            <div style="margin-top:20px;">
                {{ $notifikasis->links() }}
            </div>

        @else

            <div class="notif-empty">
                <div style="font-size:40px; margin-bottom:10px;">
                    &#128276;
                </div>

                <h3 style="margin:0 0 8px; color:var(--heading);">
                    Belum Ada Notifikasi
                </h3>

                <p style="margin:0;">
                    Notifikasi aktivitas organisasi akan muncul di halaman ini.
                </p>
            </div>

        @endif

    </div>

</div>

@endsection
