
@extends('layouts.keuangan')

@section('title', 'Edit Kegiatan')
@section('page-title', 'Edit Kegiatan')

@section('content')

<style>
    .kegiatan-edit-wrapper {
        max-width: 850px;
        margin: 0 auto;
    }

    .kegiatan-edit-card {
        background: #FFFFFF;
        border: 1px solid #E5E5E5;
        border-radius: 12px;
        padding: 28px;
    }

    .kegiatan-edit-header {
        margin-bottom: 25px;
        padding-bottom: 18px;
        border-bottom: 1px solid #EEEEEE;
    }

    .kegiatan-edit-header h3 {
        margin: 0 0 7px;
        color: #171717;
        font-size: 19px;
        font-weight: 700;
    }

    .kegiatan-edit-header p {
        margin: 0;
        color: #737373;
        font-size: 13px;
        line-height: 1.6;
    }

    .kegiatan-edit-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 22px;
        padding-top: 20px;
        border-top: 1px solid #EEEEEE;
    }

    .kegiatan-btn-update,
    .kegiatan-btn-cancel {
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

    .kegiatan-btn-update {
        border: 1px solid #7A1626;
        background: #7A1626;
        color: #FFFFFF;
    }

    .kegiatan-btn-update:hover {
        background: #4A1118;
    }

    .kegiatan-btn-cancel {
        border: 1px solid #D4D4D4;
        background: #FFFFFF;
        color: #404040;
    }

    .kegiatan-btn-cancel:hover {
        background: #F5F5F5;
    }

    @media (max-width: 600px) {
        .kegiatan-edit-card {
            padding: 20px 16px;
        }

        .kegiatan-edit-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .kegiatan-btn-update,
        .kegiatan-btn-cancel {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<div class="kegiatan-edit-wrapper">

    <div class="kegiatan-edit-card">

        <div class="kegiatan-edit-header">
            <h3>Form Edit Kegiatan</h3>
            <p>
                Perbarui informasi kegiatan organisasi.
                Pastikan data yang dimasukkan sudah benar.
            </p>
        </div>

        <form action="{{ route('kegiatan.update', $kegiatan->id) }}" method="POST">
            @csrf
            @method('PUT')

            @include('kegiatan._form', ['kegiatan' => $kegiatan])

            <div class="kegiatan-edit-actions">
                <button type="submit" class="kegiatan-btn-update">
                    Simpan Perubahan
                </button>

                <a href="{{ route('kegiatan.index') }}" class="kegiatan-btn-cancel">
                    Batal
                </a>
            </div>

        </form>

    </div>

</div>

@endsection
