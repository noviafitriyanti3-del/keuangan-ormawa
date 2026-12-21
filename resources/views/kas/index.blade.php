@extends('layouts.keuangan')

@section('title', 'Data Kas')
@section('page-title', 'Data Kas')

@section('content')

<div class="panel">

    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px;">
        <div>
            <h3>Daftar Kas Organisasi</h3>
            <p style="color:var(--muted); font-size:13px;">
                Kelola sumber kas dan saldo awal organisasi.
            </p>
        </div>

        @if(auth()->user()->isBendahara())
        <a href="{{ route('kas.create') }}" class="btn">
            + Tambah Kas
        </a>
        @endif
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Kas</th>
                <th>Saldo Awal</th>
                <th>Keterangan</th>
                <th>Status</th>
                @if(auth()->user()->isBendahara())
                <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse($kas as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_kas }}</td>
                    <td>
                        Rp{{ number_format((float) $item->saldo_awal, 0, ',', '.') }}
                    </td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                    <td>
                        @if($item->status_aktif)
                            <span class="badge badge-income">Aktif</span>
                        @else
                            <span class="badge badge-expense">Tidak Aktif</span>
                        @endif
                    </td>
                    @if(auth()->user()->isBendahara())
                    <td>
                        <div class="actions">
                            <a href="{{ route('kas.edit', $item->id) }}"
                               class="btn btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('kas.destroy', $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus data kas ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->isBendahara() ? 6 : 5 }}" style="text-align:center; padding:25px;">
                        Belum ada data kas. Silakan tambahkan kas baru.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

<style>@media (max-width:768px){table{display:block!important;width:100%!important;min-width:0!important;max-width:100%!important;overflow-x:auto;white-space:nowrap} a[href*=create]{white-space:nowrap;flex-shrink:0}}</style>@endsection