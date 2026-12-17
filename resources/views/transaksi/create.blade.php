
@extends('layouts.keuangan')

@section('title', 'Tambah Transaksi')
@section('page-title', 'Tambah Transaksi')

@section('content')

<style>
    .form-page {
        max-width: 900px;
        margin: 0 auto;
    }

    .form-header {
        margin-bottom: 22px;
    }

    .form-header h3 {
        color: #171717;
        font-size: 19px;
        font-weight: 650;
        margin: 0 0 6px;
    }

    .form-header p {
        color: #737373;
        font-size: 13px;
        margin: 0;
    }

    .form-section {
        background: #fff;
        border: 1px solid #e5e5e5;
        border-radius: 15px;
        padding: 25px;
    }

    .form-section-title {
        color: #171717;
        font-size: 14px;
        font-weight: 650;
        margin: 0 0 5px;
    }

    .form-section-description {
        color: #737373;
        font-size: 12px;
        margin: 0 0 22px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 19px;
    }

    .form-field {
        min-width: 0;
    }

    .form-field.full {
        grid-column: 1 / -1;
    }

    .form-field label {
        display: block;
        color: #404040;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .form-field input,
    .form-field select,
    .form-field textarea {
        display: block;
        width: 100%;
        box-sizing: border-box;
        padding: 10px 12px;
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        background: #fff;
        color: #171717;
        font-family: inherit;
        font-size: 12px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .form-field input,
    .form-field select {
        min-height: 42px;
    }

    .form-field textarea {
        min-height: 105px;
        resize: vertical;
        line-height: 1.6;
    }

    .form-field input:focus,
    .form-field select:focus,
    .form-field textarea:focus {
        border-color: #7A1626;
        box-shadow: 0 0 0 3px rgba(122,22,38,.08);
    }

    .form-field input::placeholder,
    .form-field textarea::placeholder {
        color: #a3a3a3;
    }

    .form-help {
        display: block;
        color: #737373;
        font-size: 11px;
        line-height: 1.6;
        margin-top: 7px;
    }

    .form-error {
        display: block;
        color: #b91c1c;
        font-size: 11px;
        margin-top: 6px;
    }

    .form-alert {
        background: #fff1f2;
        border: 1px solid #fecdd3;
        color: #9f1239;
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 20px;
        font-size: 12px;
    }

    .form-alert ul {
        margin: 8px 0 0 18px;
    }

    .upload-box {
        border: 1px dashed #d4d4d4;
        border-radius: 10px;
        padding: 18px;
        background: #fafafa;
    }

    .upload-box input {
        background: transparent;
        border: none;
        padding: 5px 0;
        min-height: auto;
    }

    .upload-box input:focus {
        box-shadow: none;
    }

    .upload-icon {
        color: #7A1626;
        font-size: 22px;
        margin-bottom: 8px;
    }

    .selected-file {
        color: #7A1626;
        font-size: 11px;
        font-weight: 550;
        margin: 8px 0 0;
        overflow-wrap: anywhere;
    }

    .form-divider {
        border: none;
        border-top: 1px solid #eeeeee;
        margin: 24px 0;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        flex-wrap: wrap;
        margin-top: 25px;
    }

    .form-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 17px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: background .2s;
    }

    .form-button.primary {
        background: #7A1626;
        color: white;
        border: 1px solid #7A1626;
    }

    .form-button.primary:hover {
        background: #4A1118;
        border-color: #4A1118;
    }

    .form-button.secondary {
        background: white;
        color: #525252;
        border: 1px solid #e5e5e5;
    }

    .form-button.secondary:hover {
        background: #f5f5f5;
    }

    @media (max-width: 600px) {
        .form-section {
            padding: 18px;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .form-field.full {
            grid-column: auto;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .form-button {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<div class="form-page">

    {{-- HEADER --}}
    <div class="form-header">
        <h3>Form Tambah Transaksi</h3>
        <p>
            Masukkan informasi pemasukan atau pengeluaran keuangan organisasi.
        </p>
    </div>

    {{-- VALIDASI --}}
    @if ($errors->any())
        <div class="form-alert">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-section">

        <h4 class="form-section-title">Informasi Transaksi</h4>
        <p class="form-section-description">
            Lengkapi seluruh informasi transaksi sesuai dengan bukti yang tersedia.
        </p>

        <form action="{{ route('transaksi.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-grid">

                {{-- JENIS TRANSAKSI --}}
                <div class="form-field">
                    <label for="jenis">Jenis Transaksi *</label>

                    <select name="jenis" id="jenis" required>
                        <option value="">Pilih jenis transaksi</option>

                        <option value="pemasukan"
                            {{ old('jenis') == 'pemasukan' ? 'selected' : '' }}>
                            Pemasukan
                        </option>

                        <option value="pengeluaran"
                            {{ old('jenis') == 'pengeluaran' ? 'selected' : '' }}>
                            Pengeluaran
                        </option>
                    </select>

                    @error('jenis')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- KATEGORI --}}
                <div class="form-field">
                    <label for="kategori_id">Kategori *</label>

                    <select name="kategori_id" id="kategori_id" required>
                        <option value="">Pilih kategori</option>

                        @foreach($kategoris as $kategori)
                            <option
                                value="{{ $kategori->id }}"
                                data-jenis="{{ $kategori->jenis }}"
                                {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}
                            >
                                {{ $kategori->nama_kategori }}
                                ({{ ucfirst($kategori->jenis) }})
                            </option>
                        @endforeach
                    </select>

                    @error('kategori_id')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- KAS --}}
                <div class="form-field">
                    <label for="kas_id">Kas *</label>

                    <select name="kas_id" id="kas_id" required>
                        <option value="">Pilih kas</option>

                        @foreach($kas as $item)
                            <option
                                value="{{ $item->id }}"
                                {{ old('kas_id') == $item->id ? 'selected' : '' }}
                            >
                                {{ $item->nama_kas }}
                            </option>
                        @endforeach
                    </select>

                    @error('kas_id')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- KEGIATAN --}}
                <div class="form-field">
                    <label for="kegiatan_id">Kegiatan</label>

                    <select name="kegiatan_id" id="kegiatan_id">
                        <option value="">Tidak terkait kegiatan</option>

                        @foreach($kegiatans as $kegiatan)
                            <option
                                value="{{ $kegiatan->id }}"
                                {{ old('kegiatan_id') == $kegiatan->id ? 'selected' : '' }}
                            >
                                {{ $kegiatan->nama_kegiatan }}
                            </option>
                        @endforeach
                    </select>

                    <small class="form-help">
                        Opsional. Pilih jika transaksi berkaitan dengan kegiatan tertentu.
                    </small>

                    @error('kegiatan_id')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- TANGGAL --}}
                <div class="form-field">
                    <label for="tanggal">Tanggal Transaksi *</label>

                    <input
                        type="date"
                        name="tanggal"
                        id="tanggal"
                        value="{{ old('tanggal', date('Y-m-d')) }}"
                        required
                    >

                    @error('tanggal')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- SUMBER / TUJUAN --}}
                <div class="form-field">
                    <label for="sumber_atau_tujuan">Sumber / Tujuan Dana *</label>

                    <input
                        type="text"
                        name="sumber_atau_tujuan"
                        id="sumber_atau_tujuan"
                        maxlength="150"
                        placeholder="Contoh: Sponsor PT Maju atau Toko ATK"
                        value="{{ old('sumber_atau_tujuan') }}"
                        required
                    >

                    @error('sumber_atau_tujuan')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- JUMLAH --}}
                <div class="form-field full">
                    <label for="jumlah">Jumlah Transaksi (Rp) *</label>

                    <input
                        type="number"
                        name="jumlah"
                        id="jumlah"
                        min="1"
                        step="0.01"
                        value="{{ old('jumlah') }}"
                        placeholder="Contoh: 100000"
                        required
                    >

                    <small class="form-help">
                        Masukkan nominal transaksi dalam rupiah.
                    </small>

                    @error('jumlah')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- KETERANGAN --}}
                <div class="form-field full">
                    <label for="keterangan">Keterangan</label>

                    <textarea
                        name="keterangan"
                        id="keterangan"
                        placeholder="Masukkan keterangan atau detail transaksi..."
                    >{{ old('keterangan') }}</textarea>

                    @error('keterangan')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <hr class="form-divider">

            {{-- UPLOAD BUKTI --}}
            <h4 class="form-section-title">Bukti Transaksi</h4>
            <p class="form-section-description">
                Lampirkan dokumen pendukung transaksi jika tersedia.
            </p>

            <div class="upload-box">

                <div class="upload-icon">↑</div>

                <div class="form-field">
                    <label for="bukti_transaksi">
                        Upload Bukti Transaksi
                    </label>

                    <input
                        type="file"
                        name="bukti_transaksi"
                        id="bukti_transaksi"
                        accept=".jpg,.jpeg,.png,.pdf"
                    >

                    <small class="form-help">
                        Format yang diperbolehkan: JPG, JPEG, PNG, atau PDF.
                        Ukuran maksimal 2 MB.
                    </small>

                    <p id="nama-file" class="selected-file">
                        Belum ada file dipilih.
                    </p>

                    @error('bukti_transaksi')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            {{-- TOMBOL --}}
            <div class="form-actions">

                <a href="{{ route('transaksi.index') }}"
                   class="form-button secondary">
                    Kembali
                </a>

                <button type="submit" class="form-button primary">
                    Simpan Transaksi
                </button>

            </div>

        </form>
    </div>

</div>

{{-- JAVASCRIPT --}}
<script>
    const jenisSelect = document.getElementById('jenis');
    const kategoriSelect = document.getElementById('kategori_id');
    const fileInput = document.getElementById('bukti_transaksi');
    const namaFile = document.getElementById('nama-file');

    function filterKategori() {
        const jenis = jenisSelect.value;

        Array.from(kategoriSelect.options).forEach(option => {
            if (!option.value) {
                option.hidden = false;
                return;
            }

            option.hidden = jenis !== '' &&
                option.dataset.jenis !== jenis;

            if (option.hidden && option.selected) {
                kategoriSelect.value = '';
            }
        });
    }

    jenisSelect.addEventListener('change', filterKategori);

    fileInput.addEventListener('change', function () {
        if (this.files.length > 0) {
            namaFile.textContent = 'File dipilih: ' + this.files[0].name;
        } else {
            namaFile.textContent = 'Belum ada file dipilih.';
        }
    });

    filterKategori();
</script>

@endsection
