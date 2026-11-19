@extends('layouts.keuangan')

@section('title', 'Edit Kas')
@section('page-title', 'Edit Kas')

@section('content')

<div class="panel">
    <h3>Form Edit Kas</h3>

    <form action="{{ route('kas.update', $kas->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Kas</label>
            <input type="text"
                   name="nama_kas"
                   class="form-control"
                   value="{{ old('nama_kas', $kas->nama_kas) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Saldo Awal (Rp)</label>
            <input type="number"
                   name="saldo_awal"
                   class="form-control"
                   min="0"
                   step="0.01"
                   value="{{ old('saldo_awal', $kas->saldo_awal) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan"
                      class="form-control">{{ old('keterangan', $kas->keterangan) }}</textarea>
        </div>

        <div class="form-group">
            <label>Status Kas</label>

            <select name="status_aktif" class="form-control" required>
                <option value="1"
                    {{ old('status_aktif', (int) $kas->status_aktif) == 1 ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="0"
                    {{ old('status_aktif', (int) $kas->status_aktif) == 0 ? 'selected' : '' }}>
                    Tidak Aktif
                </option>
            </select>
        </div>

        <button type="submit" class="btn">
            Update Kas
        </button>

        <a href="{{ route('kas.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>

@endsection