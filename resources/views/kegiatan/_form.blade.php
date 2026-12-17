
@php
    $k = $kegiatan ?? null;

    $tanggalMulai = $k?->tanggal_mulai
        ? \Carbon\Carbon::parse($k->tanggal_mulai)->toDateString()
        : '';

    $tanggalSelesai = $k?->tanggal_selesai
        ? \Carbon\Carbon::parse($k->tanggal_selesai)->toDateString()
        : '';
@endphp

<style>
    .kegiatan-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .kegiatan-form-group {
        min-width: 0;
        margin-bottom: 20px;
    }

    .kegiatan-form-group.full-width {
        grid-column: 1 / -1;
    }

    .kegiatan-form-group label {
        display: block;
        margin-bottom: 8px;
        color: #262626;
        font-size: 13px;
        font-weight: 600;
    }

    .kegiatan-form-group input,
    .kegiatan-form-group select,
    .kegiatan-form-group textarea {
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

    .kegiatan-form-group input,
    .kegiatan-form-group select {
        height: 42px;
    }

    .kegiatan-form-group textarea {
        min-height: 105px;
        resize: vertical;
    }

    .kegiatan-form-group input:focus,
    .kegiatan-form-group select:focus,
    .kegiatan-form-group textarea:focus {
        border-color: #7A1626;
        box-shadow: 0 0 0 3px rgba(122, 22, 38, .08);
    }

    .kegiatan-form-group input::placeholder,
    .kegiatan-form-group textarea::placeholder {
        color: #A3A3A3;
    }

    .kegiatan-required {
        color: #DC2626;
    }

    .kegiatan-field-hint {
        display: block;
        margin-top: 6px;
        color: #737373;
        font-size: 11px;
    }

    .kegiatan-field-error {
        display: block;
        margin-top: 6px;
        color: #DC2626;
        font-size: 12px;
    }

    @media (max-width: 600px) {
        .kegiatan-form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .kegiatan-form-group.full-width {
            grid-column: auto;
        }
    }
</style>

<div class="kegiatan-form-grid">

    {{-- Nama Kegiatan --}}
    <div class="kegiatan-form-group full-width">
        <label for="nama_kegiatan">
            Nama Kegiatan <span class="kegiatan-required">*</span>
        </label>

        <input
            type="text"
            id="nama_kegiatan"
            name="nama_kegiatan"
            placeholder="Contoh: Seminar Nasional Informatika"
            value="{{ old('nama_kegiatan', $k->nama_kegiatan ?? '') }}"
            required
        >

        @error('nama_kegiatan')
            <span class="kegiatan-field-error">{{ $message }}</span>
        @enderror
    </div>

    {{-- Tanggal Mulai --}}
    <div class="kegiatan-form-group">
        <label for="tanggal_mulai">
            Tanggal Mulai <span class="kegiatan-required">*</span>
        </label>

        <input
            type="date"
            id="tanggal_mulai"
            name="tanggal_mulai"
            value="{{ old('tanggal_mulai', $tanggalMulai) }}"
            required
        >

        @error('tanggal_mulai')
            <span class="kegiatan-field-error">{{ $message }}</span>
        @enderror
    </div>

    {{-- Tanggal Selesai --}}
    <div class="kegiatan-form-group">
        <label for="tanggal_selesai">
            Tanggal Selesai <span class="kegiatan-required">*</span>
        </label>

        <input
            type="date"
            id="tanggal_selesai"
            name="tanggal_selesai"
            value="{{ old('tanggal_selesai', $tanggalSelesai) }}"
            required
        >

        @error('tanggal_selesai')
            <span class="kegiatan-field-error">{{ $message }}</span>
        @enderror
    </div>

    {{-- Lokasi --}}
    <div class="kegiatan-form-group">
        <label for="lokasi">Lokasi</label>

        <input
            type="text"
            id="lokasi"
            name="lokasi"
            placeholder="Masukkan lokasi kegiatan"
            value="{{ old('lokasi', $k->lokasi ?? '') }}"
        >

        @error('lokasi')
            <span class="kegiatan-field-error">{{ $message }}</span>
        @enderror
    </div>

    {{-- Anggaran --}}
    <div class="kegiatan-form-group">
        <label for="anggaran">Anggaran (Rp)</label>

        <input
            type="number"
            id="anggaran"
            name="anggaran"
            step="1"
            min="0"
            placeholder="Contoh: 5000000"
            value="{{ old('anggaran', isset($k->anggaran) ? (int) $k->anggaran : 0) }}"
        >

        <span class="kegiatan-field-hint">
            Masukkan estimasi anggaran kegiatan dalam rupiah.
        </span>

        @error('anggaran')
            <span class="kegiatan-field-error">{{ $message }}</span>
        @enderror
    </div>

    {{-- Status --}}
    <div class="kegiatan-form-group full-width">
        <label for="status">Status Kegiatan</label>

        <select id="status" name="status">
            @foreach([
                'direncanakan' => 'Direncanakan',
                'berlangsung' => 'Berlangsung',
                'selesai' => 'Selesai'
            ] as $nilai => $label)
                <option
                    value="{{ $nilai }}"
                    {{ old('status', $k->status ?? 'direncanakan') === $nilai ? 'selected' : '' }}
                >
                    {{ $label }}
                </option>
            @endforeach
        </select>

        @error('status')
            <span class="kegiatan-field-error">{{ $message }}</span>
        @enderror
    </div>

    {{-- Deskripsi --}}
    <div class="kegiatan-form-group full-width">
        <label for="deskripsi">Deskripsi</label>

        <textarea
            id="deskripsi"
            name="deskripsi"
            rows="3"
            placeholder="Jelaskan tujuan atau informasi tambahan mengenai kegiatan..."
        >{{ old('deskripsi', $k->deskripsi ?? '') }}</textarea>

        @error('deskripsi')
            <span class="kegiatan-field-error">{{ $message }}</span>
        @enderror
    </div>

</div>
