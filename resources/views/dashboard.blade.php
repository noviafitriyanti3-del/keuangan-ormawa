@extends('layouts.keuangan')

@section('title', 'Dashboard')
@section('tanpa-judul', '1')

@section('content')
@php
    $rp = fn ($n) => ($n < 0 ? '-' : '') . 'Rp' . number_format(abs((float) $n), 0, ',', '.');
    $bendahara = auth()->user()->isBendahara();
@endphp

<style>
    .dash { display: grid; grid-template-columns: minmax(0,1fr) minmax(0,1.35fr) minmax(0,1.1fr); gap: 16px; }
    .saldo { grid-column: span 2; }
    .wallet { grid-column: 3; grid-row: 1 / span 2; background: linear-gradient(180deg, rgba(166,38,58,.85) 0%, rgba(122,22,38,.30) 42%, var(--surface) 78%); animation-delay: .08s; }
    .promo { animation-delay: .16s; } .bulanan { animation-delay: .24s; } .riwayat { grid-column: 1 / -1; animation-delay: .32s; }
    :root[data-theme="light"] .wallet { background: linear-gradient(180deg, rgba(122,22,38,.92) 0%, rgba(122,22,38,.75) 30%, var(--surface) 62%); }
    .wallet > .head:first-child h3, .wallet > .head:first-child .link { color: #FAF7F5; }
    .head { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 8px; }
    .head h3 { margin: 0; }
    .big { font-size: 30px; line-height: 38px; font-weight: 600; font-variant-numeric: tabular-nums; }
    .naik-turun { font-size: 12px; margin-left: 8px; }
    .tabs { display: flex; gap: 4px; padding: 3px; border-radius: 14px; background: var(--field); }
    .tabs button { border: 0; background: none; color: var(--muted); font-size: 12px; padding: 5px 10px; border-radius: 11px; cursor: pointer; transition: .2s; }
    .tabs button[aria-pressed="true"] { background: var(--surface-2); color: var(--text); box-shadow: inset 0 0 0 1px var(--border); }
    .grafik { position: relative; height: 190px; margin-top: 8px; }
    .grafik svg { width: 100%; height: 100%; overflow: visible; }
    .grafik .garis { fill: none; stroke: var(--link); stroke-width: 2; stroke-dasharray: 1; vector-effect: non-scaling-stroke; }
    .grafik.gambar svg { animation: buka 1s ease-out; }
    @keyframes buka { from { clip-path: inset(0 100% 0 0); } to { clip-path: inset(0 -2% 0 0); } }
    .titik { position: absolute; width: 10px; height: 10px; margin: -5px; border-radius: 10px; background: #fff; box-shadow: 0 0 0 2px var(--link), 0 0 0 6px rgba(212,184,150,.3); pointer-events: none; }
    .tip { box-shadow: 0 6px 18px rgba(0,0,0,.22); position: absolute; transform: translate(-50%, calc(-100% - 12px)); padding: 6px 12px; border-radius: 12px; background: #FAF7F5; color: #1F1416; font-size: 12px; white-space: nowrap; pointer-events: none; transition: left .1s, top .1s; }
    .tip b { display: block; font-size: 13px; }
    .sumbu { display: flex; justify-content: space-between; color: var(--muted); font-size: 12px; margin-top: 6px; }

    .tumpuk { position: relative; height: 210px; margin-top: 14px; }
    .atm { position: absolute; left: 0; right: 0; height: 150px; padding: 14px 16px; border: 1px solid rgba(212,184,150,.25); border-radius: 18px; background: linear-gradient(135deg, rgba(74,26,34,.92), rgba(20,7,9,.90)); -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px); box-shadow: inset 0 1px 0 rgba(255,255,255,.14), 0 8px 20px rgba(0,0,0,.25); color: #FAF7F5; text-align: left; cursor: pointer; display: flex; flex-direction: column; justify-content: space-between; transition: top .4s cubic-bezier(.2,.8,.2,1), transform .4s cubic-bezier(.2,.8,.2,1); }
    .atm .atas { display: flex; justify-content: space-between; font-size: 13px; font-weight: 600; }
    .atm .nilai { font-size: 26px; line-height: 32px; font-variant-numeric: tabular-nums; }
    .chip { width: 32px; height: 24px; border-radius: 6px; background: linear-gradient(135deg, #F0DCC0, #A98A64); align-self: flex-end; }
    .dua { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin: 6px 0 20px; }
    .dua .btn:only-child { grid-column: 1 / -1; }
    .trx { display: flex; align-items: center; gap: 12px; padding: 10px; border-radius: 16px; background: var(--surface-2); border: 1px solid var(--border); margin-top: 8px; color: var(--text); text-decoration: none; transition: transform .2s, background .2s; }
    .trx:hover { transform: translateX(4px); background: var(--field); }
    .trx-nilai { display: flex; flex-direction: column; align-items: flex-end; gap: 3px; flex: none; }
    .trx-jenis { font-style: normal; font-size: 10.5px; font-weight: 700; letter-spacing: .02em; padding: 2px 8px; border-radius: 10px; }
    .trx-jenis.masuk { color: var(--masuk); background: var(--masuk-bg); }
    .trx-jenis.keluar { color: var(--keluar); background: var(--keluar-bg); }
    .trx div { flex: 1; min-width: 0; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
    .trx small { display: block; color: var(--muted); }
    .link { color: var(--link); font-size: 13px; text-decoration: none; }

    .promo { color: #FAF7F5; position: relative; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; gap: 16px; background: linear-gradient(150deg, rgba(176,72,90,.92), rgba(122,22,38,.90) 45%, rgba(42,11,16,.88)); }
    .promo::after { content: ''; position: absolute; width: 190px; height: 190px; right: -60px; bottom: 20px; border-radius: 50%; border: 34px solid rgba(212,184,150,.35); animation: apung 6s ease-in-out infinite; pointer-events: none; }
    @keyframes apung { 50% { transform: translate(-10px,-16px); } }
    .promo > * { position: relative; z-index: 1; }
    .promo h2 { font-size: 22px; line-height: 28px; font-weight: 700; margin-bottom: 8px; }
    .orang { display: flex; margin-top: 14px; } .orang .avatar { margin-right: -8px; width: 32px; height: 32px; border: 2px solid var(--primary); }
    .promo .btn { background: #FAF7F5; color: var(--primary-dark); }

    .batang { display: grid; grid-template-columns: repeat(6, 1fr); gap: 8px; height: 190px; margin-top: 12px; }
    .kolom { display: flex; flex-direction: column; justify-content: flex-end; align-items: center; gap: 6px; font-size: 11px; color: var(--muted); min-width: 0; }
    .kolom i { width: 100%; height: 0; border-radius: 8px 8px 4px 4px; border-top: 3px solid var(--primary); background: linear-gradient(180deg, rgba(166,38,58,.55), rgba(122,22,38,.08)); transition: height .8s cubic-bezier(.2,.8,.2,1); }
    .kolom.kini i { border-color: var(--link); background: linear-gradient(180deg, rgba(212,184,150,.75), rgba(212,184,150,.08)); }

    @media (max-width: 1100px) { .dash { grid-template-columns: 1fr 1fr; } .wallet { grid-column: 1 / -1; grid-row: auto; } }
    @media (max-width: 639px) { .dash { grid-template-columns: minmax(0,1fr); } .saldo { grid-column: auto; } }
    .bantu { position: absolute; left: 0; right: 0; border-top: 1px dashed var(--border); pointer-events: none; }
    .bantu span { position: absolute; left: 0; bottom: 2px; font-size: 11px; color: var(--muted); }
    .atm.depan .atas > span:last-child { display: none; }
</style>

<div class="dash">

    <section class="panel saldo">
        <div class="head">
            <div>
                <h3>Total Saldo</h3>
                <span class="big" data-hitung="{{ (float) $totalSaldoKas }}">{{ $rp($totalSaldoKas) }}</span>
                @if($perubahan !== null)
                    @if(round($perubahan, 1) == 0)
                        <span class="naik-turun text-muted">0,0% dari bulan lalu</span>
                    @else
                        <span class="naik-turun" style="color:var({{ $perubahan > 0 ? '--success' : '--danger' }});">{{ $perubahan > 0 ? '↑' : '↓' }} {{ number_format(abs($perubahan), 1, ',', '.') }}% dari bulan lalu</span>
                    @endif
                @endif
            </div>
            <div class="tabs" role="group" aria-label="Rentang grafik">
                <button type="button" data-bulan="12" aria-pressed="false">1 tahun</button>
                <button type="button" data-bulan="6" aria-pressed="true">6 bulan</button>
                <button type="button" data-bulan="3" aria-pressed="false">3 bulan</button>
                <button type="button" data-bulan="1" aria-pressed="false">1 bulan</button>
            </div>
        </div>
        <div class="grafik" id="grafik">
            <svg id="grafikBulanan" viewBox="0 0 1000 200" preserveAspectRatio="none" role="img" aria-label="Grafik saldo harian">
                <defs><linearGradient id="isi" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#C13A50" stop-opacity=".75"/><stop offset="1" stop-color="#7A1626" stop-opacity="0"/></linearGradient></defs>
                <path class="area" fill="url(#isi)"/><path class="garis" pathLength="1"/>
            </svg>
            <span class="titik"></span><span class="tip"></span>
        </div>
        <div class="sumbu" id="sumbu"></div>
    </section>

    <section class="panel wallet">
        <div class="head">
            <h3>Kas Saya</h3>
            @if($bendahara)<a href="{{ route('kas.create') }}" class="link">+ Tambah kas</a>@endif
        </div>
        @if($daftarKas->isEmpty())
            <p class="text-muted mt-3">Belum ada kas.</p>
        @else
            <div class="tumpuk" style="height:{{ 154 + min($daftarKas->count() - 1, 2) * 44 }}px;">
                @foreach($daftarKas as $kas)
                    <button type="button" class="atm">
                        <span class="atas"><span>{{ $kas->nama_kas }}</span><span>{{ $rp($kas->saldo) }}</span></span>
                        <span class="chip"></span>
                        <span><small style="opacity:.7;">Saldo</small><br><span class="nilai">{{ $rp($kas->saldo) }}</span></span>
                    </button>
                @endforeach
            </div>
        @endif
        <div class="dua">
            @if($bendahara)
                <a href="{{ route('transaksi.create') }}" class="btn btn-secondary">↘ Catat</a>
                <a href="{{ route('laporan.index') }}" class="btn btn-warning">↗ Laporan</a>
            @else
                <a href="{{ route('laporan.index') }}" class="btn btn-warning">↗ Lihat Laporan</a>
            @endif
        </div>
        <div class="head"><h3>Transaksi Terbaru</h3><a href="{{ route('transaksi.index') }}" class="link">Lihat semua</a></div>
        @forelse($transaksiTerbaru as $item)
            <a href="{{ route('transaksi.show', $item->id) }}" class="trx">
                <div>{{ $item->keterangan ?: ($item->kategori->nama_kategori ?? '-') }}<small>{{ $item->tanggal->locale('id')->translatedFormat('d M Y') }}</small></div>
                <span class="trx-nilai">
                    <strong class="nominal {{ $item->jenis === 'pemasukan' ? 'masuk' : 'keluar' }}">{{ $item->jenis === 'pemasukan' ? '+' : '-' }}{{ $rp($item->jumlah) }}</strong>
                    <em class="trx-jenis {{ $item->jenis === 'pemasukan' ? 'masuk' : 'keluar' }}">{{ $item->jenis === 'pemasukan' ? 'Uang Masuk' : 'Uang Keluar' }}</em>
                </span>
            </a>
        @empty
            <p class="text-muted mt-3">Belum ada data transaksi.</p>
        @endforelse
    </section>

    <section class="panel promo">
        <div>
            <h2>Keuangan transparan untuk semua pengurus</h2>
            <p>{{ $anggotaAktif->count() }} pengguna aktif memantau kas yang sama.</p>
            <div class="orang">
                @foreach($anggotaAktif->take(4) as $orang)<span class="avatar" title="{{ $orang->name }}">{{ strtoupper(mb_substr($orang->name, 0, 1)) }}</span>@endforeach
            </div>
        </div>
        <a href="{{ route('laporan.riwayat') }}" class="btn">Riwayat Laporan</a>
    </section>

    <section class="panel bulanan">
        <div class="head">
            <div>
                <h3 id="judulBatang">Pengeluaran {{ $namaBulan }}</h3>
                <span class="big" id="nilaiBatang">{{ $rp($pengeluaranBulanIni) }}</span>
            </div>
            <div class="tabs" role="group" aria-label="Jenis grafik batang">
                <button type="button" data-jenis="pengeluaran" aria-pressed="true">Keluar</button>
                <button type="button" data-jenis="pemasukan" aria-pressed="false">Masuk</button>
            </div>
        </div>
        <div class="batang" id="batang">
            @foreach($perBulan as $b)
                <div class="kolom {{ $loop->last ? 'kini' : '' }}"><span></span><i></i><span>{{ $b['label'] }}</span></div>
            @endforeach
        </div>
        <p class="mt-2"><span class="text-muted">Pemasukan {{ $namaBulan }}</span> <span class="nominal masuk">{{ $rp($pemasukanBulanIni) }}</span></p>
    </section>

</div>

<script>
(() => {
    const seri = @json($seriSaldo), bulan = @json($perBulan->values()), namaBulan = @json($namaBulan);
    const diam = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const rp = n => (n < 0 ? '-' : '') + 'Rp' + Math.abs(Math.round(n)).toLocaleString('id-ID');
    const tgl = s => new Date(s + 'T00:00:00').toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });

    // Angka saldo menghitung naik
    const angka = document.querySelector('[data-hitung]');
    if (!diam) {
        const akhir = +angka.dataset.hitung, awal = performance.now();
        const langkah = t => { const p = Math.min(1, (t - awal) / 900); angka.textContent = rp(akhir * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(langkah); };
        requestAnimationFrame(langkah);
    }

    // Grafik saldo
    const kotak = document.getElementById('grafik'), titik = kotak.querySelector('.titik'), tip = kotak.querySelector('.tip');
    let data = [], xy = [];
    function tunjuk(i) {
        const [x, y] = xy[i];
        titik.style.left = x / 10 + '%'; titik.style.top = y / 2 + '%';
        tip.style.left = Math.min(88, Math.max(12, x / 10)) + '%'; tip.style.top = y / 2 + '%';
        tip.innerHTML = tgl(data[i][0]) + '<b>' + rp(data[i][1]) + '</b>';
    }
    function gambar(n) {
        const batas = new Date(); batas.setMonth(batas.getMonth() - n);
        data = seri.filter(s => new Date(s[0] + 'T00:00:00') >= batas);
        const nilai = data.map(d => d[1]), max = Math.max(...nilai), min = Math.min(0, ...nilai), lebar = (max - min) || 1;
        xy = data.map((d, i) => [i / Math.max(1, data.length - 1) * 1000, 190 - (d[1] - min) / lebar * 130]);
        kotak.querySelectorAll('.bantu').forEach(e => e.remove());
        [...new Set([min, (min + max) / 2, max])].forEach(v => kotak.insertAdjacentHTML('afterbegin', '<div class="bantu" style="top:' + (190 - (v - min) / lebar * 130) / 2 + '%"><span>' + rp(v) + '</span></div>'));
        const garis = 'M' + xy.map(p => p.join(',')).join('L');
        kotak.querySelector('.garis').setAttribute('d', garis);
        kotak.querySelector('.area').setAttribute('d', garis + 'L1000,200L0,200Z');
        document.getElementById('sumbu').innerHTML = [0, Math.floor(data.length / 2), data.length - 1].map(i => '<span>' + tgl(data[i][0]) + '</span>').join('');
        kotak.classList.remove('gambar'); void kotak.offsetWidth; if (!diam) kotak.classList.add('gambar');
        tunjuk(data.length - 1);
    }
    kotak.addEventListener('pointermove', e => {
        const r = kotak.getBoundingClientRect();
        tunjuk(Math.round(Math.min(1, Math.max(0, (e.clientX - r.left) / r.width)) * (data.length - 1)));
    });
    document.querySelectorAll('[data-bulan]').forEach(b => b.onclick = () => {
        document.querySelectorAll('[data-bulan]').forEach(x => x.setAttribute('aria-pressed', x === b));
        gambar(+b.dataset.bulan);
    });
    gambar(6);

    // Grafik batang
    const kolom = document.querySelectorAll('.kolom');
    function batang(jenis) {
        const max = Math.max(1, ...bulan.map(b => b[jenis]));
        kolom.forEach((k, i) => {
            k.querySelector('span').textContent = bulan[i][jenis] ? (bulan[i][jenis] / 1000).toLocaleString('id-ID') + 'rb' : '0';
            k.querySelector('i').style.height = bulan[i][jenis] > 0 ? Math.max(3, bulan[i][jenis] / max * 130) + 'px' : '0px';
            k.querySelector('i').style.borderTopWidth = bulan[i][jenis] > 0 ? '3px' : '1px';
        });
        document.getElementById('judulBatang').textContent = (jenis === 'pemasukan' ? 'Pemasukan ' : 'Pengeluaran ') + namaBulan;
        document.getElementById('nilaiBatang').textContent = rp(bulan[bulan.length - 1][jenis]);
    }
    document.querySelectorAll('[data-jenis]').forEach(b => b.onclick = () => {
        document.querySelectorAll('[data-jenis]').forEach(x => x.setAttribute('aria-pressed', x === b));
        batang(b.dataset.jenis);
    });
    setTimeout(() => batang('pengeluaran'), 200);

    // Tumpukan kartu kas: klik kartu untuk membawanya ke depan
    let urut = [...document.querySelectorAll('.atm')];
    const susun = () => urut.forEach((k, i) => {
        const tingkat = Math.min(i, 2), dasar = Math.min(urut.length - 1, 2) * 44;
        k.style.top = dasar - tingkat * 44 + 'px';
        k.classList.toggle('depan', i === 0);
        k.style.transform = 'scale(' + (1 - tingkat * .06) + ')';
        k.style.zIndex = urut.length - i;
        k.style.visibility = i > 2 ? 'hidden' : 'visible';
    });
    urut.forEach(k => k.onclick = () => {
        urut = k === urut[0] ? [...urut.slice(1), k] : [k, ...urut.filter(x => x !== k)];
        susun();
    });
    susun();
})();
</script>
@endsection
