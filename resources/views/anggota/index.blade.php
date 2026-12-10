@extends('layouts.keuangan')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Anggota</h3>
            <p class="text-muted mb-0">
                Kelola akun Admin, Bendahara, dan Anggota organisasi.
            </p>
        </div>

        <a href="{{ route('anggota.create') }}"
           class="btn text-white"
           style="background:#7A1626;">
            + Tambah Pengguna
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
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

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Pengguna</p>
                    <h3 class="fw-bold mb-0">{{ $anggota->count() }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Pengguna Aktif</p>
                    <h3 class="fw-bold text-success mb-0">
                        {{ $anggota->where('status_aktif', true)->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Pengguna Nonaktif</p>
                    <h3 class="fw-bold text-danger mb-0">
                        {{ $anggota->where('status_aktif', false)->count() }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            {{-- FORM PENCARIAN (BARU) --}}
            <form method="GET" action="{{ route('anggota.index') }}" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" value="{{ $search }}"
                           class="form-control"
                           placeholder="Cari nama, email, atau peran...">
                    <button type="submit" class="btn text-white" style="background:#7A1626;">
                        Cari
                    </button>
                    @if($search !== '')
                        <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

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
                                        <span class="badge bg-danger">
                                            Admin/Ketua
                                        </span>
                                    @elseif($item->role == 'bendahara')
                                        <span class="badge bg-warning text-dark">
                                            Bendahara
                                        </span>
                                    @else
                                        <span class="badge bg-info text-dark">
                                            Anggota
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($item->status_aktif)
                                        <span class="badge bg-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('anggota.edit', $item->id) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>

                                        @if($item->id != auth()->id())
                                            <form action="{{ route('anggota.status', $item->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin mengubah status pengguna ini?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger">
                                                    {{ $item->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    @if($search !== '')
                                        Data dengan kata kunci "<strong>{{ $search }}</strong>" tidak ditemukan.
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
