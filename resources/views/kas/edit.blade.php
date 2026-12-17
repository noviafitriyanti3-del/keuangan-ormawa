
@extends('layouts.keuangan')

@section('title', 'Edit Kas')
@section('page-title', 'Edit Kas')

@section('content')

<style>
    .kas-form-wrapper {
        max-width: 760px;
        margin: 0 auto;
    }

    .kas-form-card {
        background: #FFFFFF;
        border: 1px solid #E5E5E5;
        border-radius: 12px;
        padding: 28px;
    }

    .kas-form-header {
        margin-bottom: 26px;
        padding-bottom: 18px;
        border-bottom: 1px solid #EEEEEE;
    }

    .kas-form-header h3 {
        margin: 0 0 7px;
        color: #171717;
        font-size: 19px;
        font-weight: 700;
    }

    .kas-form-header p {
        margin: 0;
        color: #737373;
        font-size: 13px;
    }

    .kas-form-group {
        margin-bottom: 22px;
    }

    .kas-form-group label {
        display: block;
        margin-bottom: 8px;
        color: #262626;
        font-size: 13px;
        font-weight: 600;
    }

    .kas-form-group input,
    .kas-form-group textarea,
    .kas-form-group select {
        width: 100%;
        box-sizing: border-box;
        padding: 11px 13px;
        border: 1px solid #D4D4D4;
        border-radius: 7px;
        background: #FFFFFF;
        color: #171717;
        font-size: 13px;
        font-family: inherit;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .kas-form-group input,
    .kas-form-group select {
        height: 42px;
    }

    .kas-form-group textarea {
        min-height: 110px;
        resize: vertical;
    }

    .kas-form-group input:focus,
    .kas-form-group textarea:focus,
    .kas-form-group select:focus {
        border-color: #7A1626;
        box-shadow: 0 0 0 3px rgba(122, 22, 38, .08);
    }

    .kas-form-error {
        display: block;
        margin-top: 6px;
        color: #DC2626;
        font-size: 12px;
    }

    .kas-status-info {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin-top: 8px;
        padding: 11px 13px;
        border: 1px solid #E5E5E5;
        border-radius: 7px;
        background: #FAFAFA;
        color: #737373;
        font-size: 12px;
        line-height: 1.6;
    }

    .kas-form-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-top: 20px;
        border-top: 1px solid #EEEEEE;
    }

    .kas-btn-save,
    .kas-btn-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 39px;
        padding: 0 17px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .kas-btn-save {
        border: 1px solid #7A1626;
        background: #7A1626;
        color: #FFFFFF;
    }

    .kas-btn-save:hover {
        background: #4A1118;
    }

    .kas-btn-back {
        border: 1px solid #D4D4D4;
        background: #FFFFFF;
        color: #404040;
    }

    .kas-btn-back:hover {
        background: #F5F5F5;
    }

    @media (max-width: 600px) {
        .kas-form-card {
            padding: 20px 16px;
        }

        .kas-form-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .kas-btn-save,
        .kas-btn-back {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<div class="kas-form-wrapper">

    <div class="kas-form-card">

        <div class="kas-form-header">
            <h3>Form Edit Kas</h3>
            <p>Perbarui informasi dan status kas organisasi.</p>
        </div>

        <form action="{{ route('kas.update', $kas->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="kas-form-group">
                <label for="nama_kas">
                    Nama Kas <span style="color:#DC2626;">*</span>
                </label>

                <input
                    type="text"
                    id="nama_kas"
                    name="nama_kas"
                    placeholder="Masukkan nama kas"
                    value="{{ old('nama_kas', $kas->nama_kas) }}"
                    required
                >

                @error('nama_kas')
                    <span class="kas-form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="kas-form-group">
                <label for="saldo_awal">
                    Saldo Awal (Rp) <span style="color:#DC2626;">*</span>
                </label>

                <input
                    type="number"
                    id="saldo_awal"
                    name="saldo_awal"
                    min="0"
                    step="0.01"
                    value="{{ old('saldo_awal', $kas->saldo_awal) }}"
                    required
                >

                @error('saldo_awal')
                    <span class="kas-form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="kas-form-group">
                <label for="keterangan">Keterangan</label>

                <textarea
                    id="keterangan"
                    name="keterangan"
                    placeholder="Tambahkan keterangan mengenai kas..."
                >{{ old('keterangan', $kas->keterangan) }}</textarea>

                @error('keterangan')
                    <span class="kas-form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="kas-form-group">
                <label for="status_aktif">
                    Status Kas <span style="color:#DC2626;">*</span>
                </label>

                <select id="status_aktif" name="status_aktif" required>
                    <option value="1"
                        {{ old('status_aktif', (int) $kas->status_aktif) == 1 ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="0"
                        {{ old('status_aktif', (int) $kas->status_aktif) == 0 ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>

                <div class="kas-status-info">
                    <span>ℹ</span>
                    <span>
                        Kas tidak aktif sebaiknya tidak digunakan untuk transaksi baru.
                        Pastikan tidak ada transaksi yang masih memerlukan kas tersebut.
                    </span>
                </div>

                @error('status_aktif')
                    <span class="kas-form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="kas-form-actions">
                <button type="submit" class="kas-btn-save">
                    Update Kas
                </button>

                <a href="{{ route('kas.index') }}" class="kas-btn-back">
                    Kembali
                </a>
            </div>

        </form>
    </div>

</div>

@endsection
