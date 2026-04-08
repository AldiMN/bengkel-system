@extends('layouts.app')

@section('title', 'Laporan Bulanan')
@section('page-title', 'Laporan Bulanan')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="bc-sep">&rsaquo;</span>
    Laporan
    <span class="bc-sep">&rsaquo;</span>
    <span class="bc-active">Laporan Bulanan</span>
@endsection

@push('styles')
<style>
/* ── Perbandingan card ──────────────────────── */
.compare-card {
    display: grid; grid-template-columns: 1fr auto 1fr;
    gap: 12px; align-items: center;
    padding: 14px; background: var(--gray-bg);
    border-radius: 8px; margin-bottom: 10px;
}
.compare-card:last-child { margin-bottom: 0; }
.compare-left, .compare-right { text-align: center; }
.compare-val { font-size: 18px; font-weight: 700; color: var(--black); }
.compare-val.red { color: var(--red); }
.compare-label { font-size: 11px; color: var(--text-muted); margin-top: 2px; }
.compare-mid { text-align: center; }
.compare-arrow {
    font-size: 20px; font-weight: 700;
    padding: 4px 8px; border-radius: 6px;
}
.arrow-up   { color: var(--success); background: #eafaf1; }
.arrow-down { color: var(--red); background: var(--red-pale); }
.arrow-flat { color: var(--text-muted); background: var(--gray-light); }
.compare-pct { font-size: 11px; margin-top: 2px; }

/* ── Rekap minggu ──────────────────────────── */
.minggu-row { display: grid; grid-template-columns: 80px 1fr 1fr 120px; gap: 10px; align-items: center; padding: 10px 0; border-bottom: .5px solid var(--border); }
.minggu-row:last-child { border-bottom: none; }
.minggu-label { font-size: 12px; font-weight: 600; color: var(--black); }
.minggu-bar-wrap { background: #f0f0f0; border-radius: 10px; height: 8px; overflow: hidden; }
.minggu-bar-fill { height: 100%; border-radius: 10px; background: var(--red); transition: width .4s; }

/* ── Top motor table ───────────────────────── */
.top-motor-row { display: flex; align-items: center; gap: 10px; padding: 9px 0; border-bottom: .5px solid var(--border); }
.top-motor-row:last-child { border-bottom: none; }
.rank-badge {
    width: 26px; height: 26px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700; flex-shrink: 0;
}
.rank-1 { background: #fef9e7; color: #e67e22; }
.rank-2 { background: var(--gray-light); color: var(--text-muted); }
.rank-3 { background: var(--red-pale); color: var(--red); }
.rank-other { background: #f5f5f5; color: #aaa; }

/* ── Summary Keuangan row ──────────────────── */
.keu-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 12px 0; border-bottom: .5px solid var(--border);
}
.keu-row:last-child { border-bottom: none; }
.keu-label { font-size: 13px; color: var(--text-muted); display: flex; align-items: center; gap: 8px; }
.keu-val { font-size: 14px; font-weight: 700; }

/* ── Print ──────────────────────────────────── */
@media print {
    .topbar, .navbar, .breadcrumb-bar, .no-print, footer { display: none !important; }
    .main-content { padding: 0 !important; }
    .card { box-shadow: none !important; page-break-inside: avoid; }
    body { background: white; }
}
</style>
@endpush

@section('content')

{{-- ══ TOOLBAR ══ --}}
<div class="card mb-16 no-print" style="padding:14px 20px;">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
        <div style="display:flex;align-items:center;gap:10px;">
            <form method="GET" action="{{ route('laporan.bulanan') }}" style="display:flex;gap:8px;align-items:center;">
                <label style="font-size:12px;font-weight:600;color:var(--text-muted);">Pilih Bulan:</label>
                <input
                    type="month"
                    name="bulan"
                    value="{{ $bulan }}"
                    max="{{ Carbon\Carbon::now()->format('Y-m') }}"
                    class="form-control"
                    style="width:180px;padding:7px 10px;"
                    onchange="this.form.submit()"
                >
            </form>
            <a href="{{ route('laporan.bulanan', ['bulan' => $awal->copy()->subMonth()->format('Y-m')]) }}"
               class="btn btn-outline btn-sm">
               <i class="fa-solid fa-chevron-left"></i> Bln Lalu
            </a>
            @if($bulan < Carbon\Carbon::now()->format('Y-m'))
            <a href="{{ route('laporan.bulanan', ['bulan' => $awal->copy()->addMonth()->format('Y-m')]) }}"
               class="btn btn-outline btn-sm">
               Bln Depan <i class="fa-solid fa-chevron-right"></i>
            </a>
            @endif
        </div>
        <div style="display:flex;gap:8px;">
            <button onclick="window.print()" class="btn btn-outline btn-sm">
                <i class="fa-solid fa-print"></i> Cetak
            </button>
            <button class="btn btn-primary btn-sm">
                <i class="fa-solid fa-file-pdf"></i> Export PDF
            </button>
        </div>
    </div>
</div>

{{-- ══ HEADER ══ --}}
<div class="card mb-16" style="border-left:4px solid var(--red);">
    <div style="display:flex;align-items:center;justify-content:space-between;">
        <div>
            <div style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);font-weight:600;margin-bottom:4px;">
                Laporan Operasional Bulanan
            </div>
            <h2 style="font-size:20px;font-weight:700;color:var(--black);">
                {{ $awal->translatedFormat('F Y') }}
            </h2>
            <div style="font-size:13px;color:var(--text-muted);margin-top:2px;">
                Periode: {{ $awal->format('d') }} – {{ $akhir->format('d F Y') }} &bull;
                Dicetak: {{ now()->translatedFormat('d F Y, H:i') }}
            </div>
        </div>
        <div style="text-align:right;">
            @if($growthBulanan > 0)
                <span style="background:#eafaf1;color:var(--success);padding:5px 14px;border-radius:10px;font-size:13px;font-weight:700;">
                    <i class="fa-solid fa-arrow-trend-up"></i> +{{ $growthBulanan }}%
                </span>
                <div style="font-size:11px;color:var(--text-muted);margin-top:4px;">vs bulan lalu</div>
            @elseif($growthBulanan < 0)
                <span style="background:var(--red-pale);color:var(--red);padding:5px 14px;border-radius:10px;font-size:13px;font-weight:700;">
                    <i class="fa-solid fa-arrow-trend-down"></i> {{ $growthBulanan }}%
                </span>
                <div style="font-size:11px;color:var(--text-muted);margin-top:4px;">vs bulan lalu</div>
            @else
                <span style="background:var(--gray-light);color:var(--text-muted);padding:5px 14px;border-radius:10px;font-size:12px;font-weight:600;">
                    = Stabil
                </span>
            @endif
        </div>
    </div>
</div>

{{-- ══ KPI BULANAN ══ --}}
<div class="kpi-grid mb-16">

    <div class="card kpi-card">
        <div class="kpi-icon red">
            <svg viewBox="0 0 24 24" fill="none" stroke="#C0392B" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
        </div>
        <div>
            <div class="kpi-label">Total Servis Bulan Ini</div>
            <div class="kpi-value">{{ $totalServisBulan }}</div>
            <div class="kpi-sub">
                @php $diffServis = $perbandingan['servis_ini'] - $perbandingan['servis_lalu']; @endphp
                @if($diffServis > 0)
                    <span class="kpi-badge up"><i class="fa-solid fa-arrow-up" style="font-size:8px;"></i> {{ $diffServis }}</span>
                @elseif($diffServis < 0)
                    <span class="kpi-badge down"><i class="fa-solid fa-arrow-down" style="font-size:8px;"></i> {{ abs($diffServis) }}</span>
                @else
                    <span class="kpi-badge flat">= sama</span>
                @endif
                vs {{ $awal->copy()->subMonth()->translatedFormat('F') }}
                ({{ $perbandingan['servis_lalu'] }})
            </div>
        </div>
    </div>

    <div class="card kpi-card">
        <div class="kpi-icon green">
            <svg viewBox="0 0 24 24" fill="none" stroke="#27ae60" stroke-width="2">
                <line x1="12" y1="1" x2="12" y2="23"/>
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
            </svg>
        </div>
        <div>
            <div class="kpi-label">Total Pendapatan</div>
            <div class="kpi-value" style="font-size:17px;">Rp {{ number_format($pendapatanBulan, 0, ',', '.') }}</div>
            <div class="kpi-sub">
                @if($growthBulanan > 0)
                    <span class="kpi-badge up"><i class="fa-solid fa-arrow-up" style="font-size:8px;"></i> {{ $growthBulanan }}%</span>
                @elseif($growthBulanan < 0)
                    <span class="kpi-badge down"><i class="fa-solid fa-arrow-down" style="font-size:8px;"></i> {{ abs($growthBulanan) }}%</span>
                @else
                    <span class="kpi-badge flat">stabil</span>
                @endif
                Rp {{ number_format($pendapatanBulanLalu, 0, ',', '.') }} bln lalu
            </div>
        </div>
    </div>

    <div class="card kpi-card">
        <div class="kpi-icon blue">
            <svg viewBox="0 0 24 24" fill="none" stroke="#2980b9" stroke-width="2">
                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
            </svg>
        </div>
        <div>
            <div class="kpi-label">Rata-rata / Hari</div>
            <div class="kpi-value" style="font-size:17px;">Rp {{ number_format($rataPerHari, 0, ',', '.') }}</div>
            <div class="kpi-sub">{{ round($totalServisBulan / max($akhir->day, 1)) }} motor/hari rata-rata</div>
        </div>
    </div>

    <div class="card kpi-card">
        <div class="kpi-icon amber">
            <svg viewBox="0 0 24 24" fill="none" stroke="#e67e22" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
        </div>
        <div>
            <div class="kpi-label">Motor Diselesaikan</div>
            <div class="kpi-value">{{ $totalSelesaiBulan }}</div>
            <div class="kpi-sub">
                {{ $totalServisBulan > 0 ? round(($totalSelesaiBulan/$totalServisBulan)*100) : 0 }}%
                tingkat penyelesaian
            </div>
        </div>
    </div>
</div>

{{-- ══ CHART HARIAN + KEUANGAN ══ --}}
<div class="grid-chart mb-16">

    {{-- GRAFIK HARIAN ──────────────────────────── --}}
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Grafik Servis Harian</div>
                <div class="card-subtitle">{{ $awal->translatedFormat('F Y') }} — motor per tanggal</div>
            </div>
            <div style="display:flex;gap:8px;">
                <button onclick="switchChart('motor')" class="btn btn-sm btn-outline" id="btn-motor" style="border-color:var(--red);color:var(--red);">Motor</button>
                <button onclick="switchChart('pendapatan')" class="btn btn-sm btn-outline" id="btn-pendapatan">Pendapatan</button>
            </div>
        </div>
        <div style="position:relative;height:160px;">
            <canvas id="chartBulanan"></canvas>
        </div>

        {{-- Rekap per minggu --}}
        @if($perMinggu->isNotEmpty())
        <div style="margin-top:16px;padding-top:14px;border-top:.5px solid var(--border);">
            <div style="font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:10px;">REKAP PER MINGGU</div>
            @php $maxMinggu = $perMinggu->max('total') ?: 1; @endphp
            @foreach($perMinggu as $mg)
            <div class="minggu-row">
                <div class="minggu-label">Minggu {{ $mg->minggu }}</div>
                <div class="minggu-bar-wrap">
                    <div class="minggu-bar-fill" style="width:{{ round(($mg->total/$maxMinggu)*100) }}%;"></div>
                </div>
                <div style="font-size:12px;color:var(--text-muted);">{{ $mg->total }} motor</div>
                <div style="font-size:12px;font-weight:700;color:var(--red);text-align:right;">
                    Rp {{ number_format($mg->pendapatan, 0, ',', '.') }}
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- RINGKASAN KEUANGAN ──────────────────────── --}}
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Rekap Keuangan</div>
                <div class="card-subtitle">{{ $awal->translatedFormat('F Y') }}</div>
            </div>
        </div>

        <div class="keu-row">
            <span class="keu-label">
                <span style="width:10px;height:10px;border-radius:2px;background:var(--success);display:inline-block;"></span>
                Pendapatan Jasa
            </span>
            <span class="keu-val" style="color:var(--success);">Rp {{ number_format($totalBiayaJasa, 0, ',', '.') }}</span>
        </div>
        <div class="keu-row">
            <span class="keu-label">
                <span style="width:10px;height:10px;border-radius:2px;background:var(--info);display:inline-block;"></span>
                Pendapatan Sparepart
            </span>
            <span class="keu-val" style="color:var(--info);">Rp {{ number_format($totalBiayaPart, 0, ',', '.') }}</span>
        </div>
        <div class="keu-row" style="background:var(--red-pale);margin:0 -6px;padding:12px 6px;border-radius:6px;">
            <span class="keu-label" style="color:var(--red);font-weight:700;">
                <i class="fa-solid fa-sack-dollar"></i> Total Pendapatan
            </span>
            <span class="keu-val" style="color:var(--red);font-size:16px;">Rp {{ number_format($pendapatanBulan, 0, ',', '.') }}</span>
        </div>

        <div style="height:12px;"></div>

        @php
            $biayaOps   = 4200000;
            $persen     = $persenKomisi;
            $komisiTotal= $kinerja->sum('komisi');
            $laba       = $pendapatanBulan - $biayaOps - $komisiTotal;
        @endphp
        <div class="keu-row">
            <span class="keu-label"><i class="fa-solid fa-minus" style="color:var(--red);width:14px;"></i> Biaya Operasional</span>
            <span class="keu-val">Rp {{ number_format($biayaOps, 0, ',', '.') }}</span>
        </div>
        <div class="keu-row">
            <span class="keu-label"><i class="fa-solid fa-minus" style="color:var(--warning);width:14px;"></i> Total Komisi Mekanik</span>
            <span class="keu-val">Rp {{ number_format($komisiTotal, 0, ',', '.') }}</span>
        </div>
        <div class="keu-row" style="border-top:2px solid var(--border);margin-top:4px;padding-top:14px;">
            <span class="keu-label" style="font-weight:700;color:var(--black);font-size:14px;">
                <i class="fa-solid fa-equals" style="width:14px;"></i> Laba Bersih
            </span>
            <span class="keu-val" style="color:{{ $laba >= 0 ? 'var(--success)' : 'var(--red)' }};font-size:16px;">
                Rp {{ number_format($laba, 0, ',', '.') }}
            </span>
        </div>

        {{-- Donut distribusi --}}
        @if($distribusiServis->isNotEmpty())
        <div style="margin-top:14px;padding-top:12px;border-top:.5px solid var(--border);display:flex;align-items:center;gap:12px;">
            <canvas id="donutBulanan" width="72" height="72" style="flex-shrink:0;"></canvas>
            <div class="donut-legend">
                @foreach($distribusiServis as $d)
                @php $jColor = ['servis_rutin'=>'#C0392B','ganti_part'=>'#2980b9','servis_besar'=>'#27ae60','tune_up'=>'#e67e22','lainnya'=>'#95a5a6']; @endphp
                <div style="font-size:11px;">
                    <span class="legend-dot" style="background:{{ $jColor[$d->jenis_servis] ?? '#ccc' }};"></span>
                    {{ ['servis_rutin'=>'Rutin','ganti_part'=>'Ganti Part','servis_besar'=>'Servis Besar','tune_up'=>'Tune Up','lainnya'=>'Lainnya'][$d->jenis_servis] ?? $d->jenis_servis }}
                    <strong>{{ $d->total }}x</strong>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

{{-- ══ PERBANDINGAN + TOP MOTOR ══ --}}
<div class="grid-2 mb-16">

    {{-- PERBANDINGAN BULAN INI VS LALU ──────────── --}}
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Perbandingan Bulan</div>
                <div class="card-subtitle">
                    {{ $awal->copy()->subMonth()->translatedFormat('F') }}
                    vs {{ $awal->translatedFormat('F Y') }}
                </div>
            </div>
        </div>

        @php
            $items = [
                ['label' => 'Total Servis', 'lalu' => $perbandingan['servis_lalu'], 'ini' => $perbandingan['servis_ini'], 'format' => 'angka'],
                ['label' => 'Diselesaikan', 'lalu' => $perbandingan['selesai_lalu'], 'ini' => $perbandingan['selesai_ini'], 'format' => 'angka'],
                ['label' => 'Pendapatan',   'lalu' => $perbandingan['pendapatan_lalu'], 'ini' => $perbandingan['pendapatan_ini'], 'format' => 'rupiah'],
            ];
        @endphp
        @foreach($items as $item)
        @php
            $diff    = $item['ini'] - $item['lalu'];
            $pct     = $item['lalu'] > 0 ? round(($diff / $item['lalu']) * 100, 1) : 0;
            $valLalu = $item['format'] === 'rupiah' ? 'Rp '.number_format($item['lalu'],0,',','.') : $item['lalu'];
            $valIni  = $item['format'] === 'rupiah' ? 'Rp '.number_format($item['ini'],0,',','.') : $item['ini'];
        @endphp
        <div class="compare-card">
            <div class="compare-left">
                <div class="compare-val">{{ $valLalu }}</div>
                <div class="compare-label">{{ $awal->copy()->subMonth()->translatedFormat('F') }}</div>
            </div>
            <div class="compare-mid">
                @if($diff > 0)
                    <div class="compare-arrow arrow-up"><i class="fa-solid fa-arrow-right"></i></div>
                    <div class="compare-pct" style="color:var(--success);">+{{ $pct }}%</div>
                @elseif($diff < 0)
                    <div class="compare-arrow arrow-down"><i class="fa-solid fa-arrow-right"></i></div>
                    <div class="compare-pct" style="color:var(--red);">{{ $pct }}%</div>
                @else
                    <div class="compare-arrow arrow-flat"><i class="fa-solid fa-equals"></i></div>
                    <div class="compare-pct" style="color:var(--text-muted);">0%</div>
                @endif
                <div style="font-size:10px;color:var(--text-muted);margin-top:2px;">{{ $item['label'] }}</div>
            </div>
            <div class="compare-right">
                <div class="compare-val {{ $diff > 0 ? 'red' : '' }}">{{ $valIni }}</div>
                <div class="compare-label">{{ $awal->translatedFormat('F') }} (Ini)</div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- TOP 5 MOTOR TERSERING ────────────────── --}}
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Top 5 Motor Tersering</div>
                <div class="card-subtitle">Jenis kendaraan paling banyak servis bulan ini</div>
            </div>
        </div>
        @forelse($topMotor as $i => $motor)
        <div class="top-motor-row">
            <div class="rank-badge rank-{{ $i < 3 ? $i+1 : 'other' }}">{{ $i+1 }}</div>
            <div style="flex:1;">
                <div style="font-size:13px;font-weight:600;color:var(--black);">{{ $motor->motor }}</div>
                <div style="font-size:11px;color:var(--text-muted);">{{ $motor->total }}x masuk servis</div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:13px;font-weight:700;color:var(--red);">{{ $motor->total }}x</div>
                @php $pctMotor = $totalServisBulan > 0 ? round(($motor->total/$totalServisBulan)*100) : 0; @endphp
                <div style="font-size:10px;color:var(--text-muted);">{{ $pctMotor }}% dari total</div>
            </div>
        </div>
        @empty
        <div style="text-align:center;padding:24px;color:var(--text-muted);">Belum ada data</div>
        @endforelse
    </div>
</div>

{{-- ══ KINERJA MEKANIK BULANAN ══ --}}
<div class="card mb-16">
    <div class="card-header">
        <div>
            <div class="card-title">Kinerja Mekanik Bulan Ini</div>
            <div class="card-subtitle">
                Komisi {{ $persenKomisi }}% dari biaya jasa &bull;
                Total komisi: Rp {{ number_format($kinerja->sum('komisi'), 0, ',', '.') }}
            </div>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Mekanik</th>
                    <th style="text-align:center;">Total Motor</th>
                    <th style="text-align:center;">Diselesaikan</th>
                    <th style="text-align:center;">Tingkat Selesai</th>
                    <th style="text-align:right;">Total Jasa</th>
                    <th style="text-align:right;">Komisi ({{ $persenKomisi }}%)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kinerja as $mek)
                @php $pctSelesai = $mek->total_motor > 0 ? round(($mek->selesai/$mek->total_motor)*100) : 0; @endphp
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div style="width:32px;height:32px;border-radius:50%;background:var(--red);color:white;font-size:12px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                {{ strtoupper(substr($mek->name, 0, 2)) }}
                            </div>
                            <span style="font-size:13px;font-weight:600;">{{ $mek->name }}</span>
                        </div>
                    </td>
                    <td style="text-align:center;font-size:14px;font-weight:700;">{{ $mek->total_motor }}</td>
                    <td style="text-align:center;">
                        <span class="badge badge-selesai">{{ $mek->selesai }}</span>
                    </td>
                    <td style="text-align:center;">
                        <div style="display:flex;align-items:center;gap:6px;justify-content:center;">
                            <div style="background:#f0f0f0;border-radius:10px;height:6px;width:80px;overflow:hidden;">
                                <div style="background:var(--success);height:100%;width:{{ $pctSelesai }}%;border-radius:10px;"></div>
                            </div>
                            <span style="font-size:12px;font-weight:600;color:var(--success);">{{ $pctSelesai }}%</span>
                        </div>
                    </td>
                    <td style="text-align:right;font-size:13px;">Rp {{ number_format($mek->total_jasa, 0, ',', '.') }}</td>
                    <td style="text-align:right;font-size:14px;font-weight:700;color:var(--success);">
                        Rp {{ number_format($mek->komisi, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:30px;color:var(--text-muted);">
                        Belum ada data mekanik bulan ini
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if($kinerja->isNotEmpty())
            <tfoot>
                <tr style="background:var(--gray-bg);">
                    <td style="font-weight:700;font-size:13px;">TOTAL</td>
                    <td style="text-align:center;font-weight:700;">{{ $kinerja->sum('total_motor') }}</td>
                    <td style="text-align:center;font-weight:700;">{{ $kinerja->sum('selesai') }}</td>
                    <td></td>
                    <td style="text-align:right;font-weight:700;">Rp {{ number_format($kinerja->sum('total_jasa'), 0, ',', '.') }}</td>
                    <td style="text-align:right;font-weight:700;color:var(--success);">
                        Rp {{ number_format($kinerja->sum('komisi'), 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ── Data dari controller ────────────────────────────────────
const chartRaw   = @json($chartHarian);
const labels     = chartRaw.map(d => d.tgl);
const dataMotor  = chartRaw.map(d => d.total);
const dataPend   = chartRaw.map(d => d.pendapatan);
const todayDay   = {{ now()->day }};
const isThisMonth= '{{ $bulan }}' === '{{ now()->format("Y-m") }}';

const bgMotor = labels.map(d =>
    isThisMonth && d === todayDay ? '#C0392B' : '#f5c6c6'
);

const ctxBln = document.getElementById('chartBulanan').getContext('2d');
let currentDataset = 'motor';

const chartBulanan = new Chart(ctxBln, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Motor',
            data: dataMotor,
            backgroundColor: bgMotor,
            borderRadius: 3,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => currentDataset === 'motor'
                        ? ` ${ctx.parsed.y} motor`
                        : ` Rp ${ctx.parsed.y.toLocaleString('id-ID')}`
                }
            }
        },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 10 }, color: '#6c757d', maxTicksLimit: 15 } },
            y: { beginAtZero: true, grid: { color: '#f0f0f0' }, ticks: { font: { size: 10 }, color: '#6c757d' } }
        }
    }
});

function switchChart(type) {
    currentDataset = type;
    const isMotor = type === 'motor';
    chartBulanan.data.datasets[0].data      = isMotor ? dataMotor : dataPend;
    chartBulanan.data.datasets[0].label     = isMotor ? 'Motor' : 'Pendapatan';
    chartBulanan.data.datasets[0].backgroundColor = isMotor ? bgMotor : labels.map(() => '#2980b9');
    chartBulanan.update();
    document.getElementById('btn-motor').style.borderColor     = isMotor ? 'var(--red)' : 'var(--border)';
    document.getElementById('btn-motor').style.color           = isMotor ? 'var(--red)' : 'var(--text-muted)';
    document.getElementById('btn-pendapatan').style.borderColor= !isMotor ? 'var(--info)' : 'var(--border)';
    document.getElementById('btn-pendapatan').style.color      = !isMotor ? 'var(--info)' : 'var(--text-muted)';
}

// ── Donut distribusi ────────────────────────────────────────
@if($distribusiServis->isNotEmpty())
const dData   = @json($distribusiServis->pluck('total')->toArray());
const dLabels = @json($distribusiServis->pluck('jenis_servis')->toArray());
const dColors = { servis_rutin:'#C0392B', ganti_part:'#2980b9', servis_besar:'#27ae60', tune_up:'#e67e22', lainnya:'#95a5a6' };

new Chart(document.getElementById('donutBulanan').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: dLabels,
        datasets: [{ data: dData, backgroundColor: dLabels.map(k => dColors[k] || '#ccc'), borderWidth: 2, borderColor: '#fff' }]
    },
    options: { responsive: false, cutout: '62%', plugins: { legend: { display: false } } }
});
@endif
</script>
@endpush
