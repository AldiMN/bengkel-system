@extends('layouts.app')

@section('title', 'Laporan Harian')
@section('page-title', 'Laporan Harian')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="bc-sep">&rsaquo;</span>
    Laporan
    <span class="bc-sep">&rsaquo;</span>
    <span class="bc-active">Laporan Harian</span>
@endsection

@push('styles')
<style>
/* ── Timeline jam ───────────────────────────── */
.timeline-wrap {
    display: flex; align-items: flex-end; gap: 4px;
    height: 80px; padding-bottom: 4px;
}
.timeline-bar-col { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 4px; }
.timeline-bar {
    width: 100%; border-radius: 4px 4px 0 0;
    background: #f5c6c6; min-height: 4px; transition: height .3s;
    cursor: pointer; position: relative;
}
.timeline-bar.has-data { background: var(--red); }
.timeline-bar:hover::after {
    content: attr(data-tip);
    position: absolute; bottom: calc(100% + 4px); left: 50%; transform: translateX(-50%);
    background: #1a1a1a; color: white; font-size: 10px; padding: 3px 7px;
    border-radius: 4px; white-space: nowrap; z-index: 10;
}
.timeline-label { font-size: 9px; color: var(--text-muted); }

/* ── Kinerja mekanik card ───────────────────── */
.mekanik-card {
    display: flex; align-items: center; gap: 12px;
    padding: 12px; border-radius: 8px;
    border: 1px solid var(--border); background: white; margin-bottom: 8px;
}
.mekanik-card:last-child { margin-bottom: 0; }
.mek-avatar {
    width: 42px; height: 42px; border-radius: 50%;
    background: var(--red); color: white;
    font-size: 14px; font-weight: 700;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.mek-info { flex: 1; }
.mek-name { font-size: 13px; font-weight: 700; color: var(--black); }
.mek-stats { font-size: 11px; color: var(--text-muted); margin-top: 2px; }
.mek-right { text-align: right; }
.mek-komisi { font-size: 14px; font-weight: 700; color: var(--success); }
.mek-komisi-label { font-size: 11px; color: var(--text-muted); }

/* ── Progress completion bar ────────────────── */
.completion-bar { background: #f0f0f0; border-radius: 10px; height: 6px; overflow: hidden; margin-top: 4px; }
.completion-fill { height: 100%; border-radius: 10px; background: var(--success); }

/* ── Distribusi row ────────────────────────── */
.distrib-row { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
.distrib-row:last-child { margin-bottom: 0; }
.distrib-label { font-size: 12px; color: var(--text-muted); width: 100px; flex-shrink: 0; }
.distrib-bar-wrap { flex: 1; background: #f0f0f0; border-radius: 10px; height: 8px; overflow: hidden; }
.distrib-bar-fill { height: 100%; border-radius: 10px; }
.distrib-val { font-size: 12px; font-weight: 600; color: var(--black); width: 28px; text-align: right; }

/* ── Print ──────────────────────────────────── */
@media print {
    .topbar, .navbar, .breadcrumb-bar, .no-print, footer { display: none !important; }
    .main-content { padding: 0 !important; }
    .card { box-shadow: none !important; border: 1px solid #ddd !important; }
    body { background: white; }
}
</style>
@endpush

@section('content')

{{-- ══ TOOLBAR ══ --}}
<div class="card mb-16 no-print" style="padding:14px 20px;">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
        <div style="display:flex;align-items:center;gap:10px;">
            <form method="GET" action="{{ route('laporan.harian') }}" style="display:flex;gap:8px;align-items:center;">
                <label style="font-size:12px;font-weight:600;color:var(--text-muted);">Pilih Tanggal:</label>
                <input
                    type="date"
                    name="tanggal"
                    value="{{ $tanggal }}"
                    max="{{ Carbon\Carbon::today()->toDateString() }}"
                    class="form-control"
                    style="width:180px;padding:7px 10px;"
                    onchange="this.form.submit()"
                >
            </form>
            {{-- Navigasi hari --}}
            <a href="{{ route('laporan.harian', ['tanggal' => $tgl->copy()->subDay()->toDateString()]) }}"
               class="btn btn-outline btn-sm">
               <i class="fa-solid fa-chevron-left"></i> Kemarin
            </a>
            @if($tgl->toDateString() < Carbon\Carbon::today()->toDateString())
            <a href="{{ route('laporan.harian', ['tanggal' => $tgl->copy()->addDay()->toDateString()]) }}"
               class="btn btn-outline btn-sm">
               Besok <i class="fa-solid fa-chevron-right"></i>
            </a>
            @endif
            <a href="{{ route('laporan.harian') }}" class="btn btn-outline btn-sm">
               <i class="fa-solid fa-rotate-right"></i> Hari Ini
            </a>
        </div>
        <div style="display:flex;gap:8px;">
            <button onclick="window.print()" class="btn btn-outline btn-sm">
                <i class="fa-solid fa-print"></i> Cetak
            </button>
            <a href="{{ route('laporan.harian', ['tanggal' => $tanggal, 'export' => 'pdf']) }}"
               class="btn btn-primary btn-sm">
                <i class="fa-solid fa-file-pdf"></i> Export PDF
            </a>
        </div>
    </div>
</div>

{{-- ══ HEADER LAPORAN ══ --}}
<div class="card mb-16" style="border-left:4px solid var(--red);">
    <div style="display:flex;align-items:center;justify-content:space-between;">
        <div>
            <div style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);font-weight:600;margin-bottom:4px;">
                Laporan Operasional Harian
            </div>
            <h2 style="font-size:20px;font-weight:700;color:var(--black);">
                {{ $tgl->translatedFormat('l, d F Y') }}
            </h2>
            <div style="font-size:13px;color:var(--text-muted);margin-top:2px;">
                Dicetak: {{ now()->translatedFormat('d F Y, H:i') }} &bull;
                Oleh: {{ auth()->user()->name }}
            </div>
        </div>
        <div style="text-align:right;">
            @if($tgl->isToday())
                <span style="background:#eafaf1;color:var(--success);padding:5px 14px;border-radius:10px;font-size:12px;font-weight:600;">
                    <i class="fa-solid fa-circle" style="font-size:7px;margin-right:4px;"></i>Live Hari Ini
                </span>
            @else
                <span style="background:var(--gray-light);color:var(--text-muted);padding:5px 14px;border-radius:10px;font-size:12px;font-weight:600;">
                    Data Historis
                </span>
            @endif
        </div>
    </div>
</div>

{{-- ══ KPI HARIAN (4 card) ══ --}}
<div class="kpi-grid mb-16">

    {{-- KPI 1 --}}
    <div class="card kpi-card">
        <div class="kpi-icon red">
            <svg viewBox="0 0 24 24" fill="none" stroke="#C0392B" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
        </div>
        <div>
            <div class="kpi-label">Total Servis Masuk</div>
            <div class="kpi-value">{{ $totalServis }}</div>
            <div class="kpi-sub" style="display:block;margin-top:6px;">
                <div style="display:flex;gap:4px;flex-wrap:wrap;">
                    <span style="font-size:10px;background:#eafaf1;color:var(--success);padding:2px 7px;border-radius:8px;">
                        ✓ {{ $totalSelesai }} selesai
                    </span>
                    <span style="font-size:10px;background:#fef9e7;color:var(--warning);padding:2px 7px;border-radius:8px;">
                        ⟳ {{ $totalOnProgress }} proses
                    </span>
                    <span style="font-size:10px;background:#eaf2fc;color:var(--info);padding:2px 7px;border-radius:8px;">
                        ⌛ {{ $totalMenunggu }} antri
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- KPI 2 --}}
    <div class="card kpi-card">
        <div class="kpi-icon green">
            <svg viewBox="0 0 24 24" fill="none" stroke="#27ae60" stroke-width="2">
                <line x1="12" y1="1" x2="12" y2="23"/>
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
            </svg>
        </div>
        <div>
            <div class="kpi-label">Pendapatan Hari Ini</div>
            <div class="kpi-value" style="font-size:18px;">
                Rp {{ number_format($pendapatanHarian, 0, ',', '.') }}
            </div>
            <div class="kpi-sub">
                @if($growthHarian > 0)
                    <span class="kpi-badge up"><i class="fa-solid fa-arrow-up" style="font-size:8px;"></i> {{ $growthHarian }}%</span>
                @elseif($growthHarian < 0)
                    <span class="kpi-badge down"><i class="fa-solid fa-arrow-down" style="font-size:8px;"></i> {{ abs($growthHarian) }}%</span>
                @else
                    <span class="kpi-badge flat">= sama</span>
                @endif
                vs kemarin (Rp {{ number_format($pendapatanKemarin, 0, ',', '.') }})
            </div>
        </div>
    </div>

    {{-- KPI 3 --}}
    <div class="card kpi-card">
        <div class="kpi-icon blue">
            <svg viewBox="0 0 24 24" fill="none" stroke="#2980b9" stroke-width="2">
                <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
            </svg>
        </div>
        <div style="flex:1;">
            <div class="kpi-label">Biaya Jasa Servis</div>
            <div class="kpi-value" style="font-size:18px;">
                Rp {{ number_format($totalBiayaJasa, 0, ',', '.') }}
            </div>
            <div class="kpi-sub" style="display:block;margin-top:5px;">
                <div class="completion-bar">
                    <div class="completion-fill"
                         style="width:{{ $pendapatanHarian > 0 ? round(($totalBiayaJasa/$pendapatanHarian)*100) : 0 }}%;background:var(--info);">
                    </div>
                </div>
                <span style="font-size:10px;margin-top:3px;display:block;">
                    {{ $pendapatanHarian > 0 ? round(($totalBiayaJasa/$pendapatanHarian)*100) : 0 }}% dari total pendapatan
                </span>
            </div>
        </div>
    </div>

    {{-- KPI 4 --}}
    <div class="card kpi-card">
        <div class="kpi-icon amber">
            <svg viewBox="0 0 24 24" fill="none" stroke="#e67e22" stroke-width="2">
                <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
            </svg>
        </div>
        <div>
            <div class="kpi-label">Biaya Sparepart</div>
            <div class="kpi-value" style="font-size:18px;">
                Rp {{ number_format($totalBiayaPart, 0, ',', '.') }}
            </div>
            <div class="kpi-sub">
                {{ $pendapatanHarian > 0 ? round(($totalBiayaPart/$pendapatanHarian)*100) : 0 }}%
                dari total pendapatan hari ini
            </div>
        </div>
    </div>
</div>

{{-- ══ TIMELINE + DISTRIBUSI ══ --}}
<div class="grid-2 mb-16">

    {{-- TIMELINE JAM ──────────────────────────── --}}
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Aktivitas per Jam</div>
                <div class="card-subtitle">Pola masuk kendaraan sepanjang hari</div>
            </div>
        </div>
        @php
            $maxMotor = collect($timelineJam)->max('total') ?: 1;
        @endphp
        <div class="timeline-wrap">
            @foreach($timelineJam as $jam => $data)
            @php $h = $maxMotor > 0 ? round(($data['total']/$maxMotor)*72) : 4; @endphp
            <div class="timeline-bar-col">
                <div class="timeline-bar {{ $data['total'] > 0 ? 'has-data' : '' }}"
                     style="height:{{ max($h, 4) }}px"
                     data-tip="{{ $data['jam'] }}: {{ $data['total'] }} motor | Rp {{ number_format($data['pendapatan'],0,',','.') }}">
                </div>
                <div class="timeline-label">{{ $data['jam'] }}</div>
            </div>
            @endforeach
        </div>
        <div style="margin-top:12px;padding-top:12px;border-top:.5px solid var(--border);">
            @php
                $jamTersibuk = collect($timelineJam)->sortByDesc('total')->first();
            @endphp
            <div style="font-size:12px;color:var(--text-muted);">
                <i class="fa-solid fa-fire" style="color:var(--red);"></i>
                Jam tersibuk:
                <strong style="color:var(--black);">
                    {{ $jamTersibuk['jam'] ?? '-' }}
                    ({{ $jamTersibuk['total'] ?? 0 }} motor)
                </strong>
            </div>
        </div>
    </div>

    {{-- DISTRIBUSI JENIS SERVIS ──────────────── --}}
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Distribusi Jenis Servis</div>
                <div class="card-subtitle">Komposisi layanan hari ini</div>
            </div>
        </div>
        @php
            $jenisLabel = [
                'servis_rutin' => 'Servis Rutin',
                'ganti_part'   => 'Ganti Part',
                'servis_besar' => 'Servis Besar',
                'tune_up'      => 'Tune Up',
                'lainnya'      => 'Lainnya',
            ];
            $jenisColor = [
                'servis_rutin' => '#C0392B',
                'ganti_part'   => '#2980b9',
                'servis_besar' => '#27ae60',
                'tune_up'      => '#e67e22',
                'lainnya'      => '#95a5a6',
            ];
            $maxDistrib = $distribusiServis->max('total') ?: 1;
        @endphp
        @forelse($distribusiServis as $d)
        <div class="distrib-row">
            <div class="distrib-label">{{ $jenisLabel[$d->jenis_servis] ?? $d->jenis_servis }}</div>
            <div class="distrib-bar-wrap">
                <div class="distrib-bar-fill"
                     style="width:{{ round(($d->total/$maxDistrib)*100) }}%;background:{{ $jenisColor[$d->jenis_servis] ?? '#ccc' }};">
                </div>
            </div>
            <div class="distrib-val">{{ $d->total }}x</div>
        </div>
        @empty
        <div style="text-align:center;padding:20px;color:var(--text-muted);font-size:13px;">
            Belum ada data hari ini
        </div>
        @endforelse

        @if($distribusiServis->isNotEmpty())
        <div style="margin-top:14px;padding-top:12px;border-top:.5px solid var(--border);">
            <canvas id="donutHarian" width="70" height="70" style="float:right;margin-left:10px;"></canvas>
            <div style="font-size:12px;color:var(--text-muted);">Total pendapatan distribusi:</div>
            @foreach($distribusiServis as $d)
            <div style="font-size:12px;margin-top:3px;">
                <span class="legend-dot" style="background:{{ $jenisColor[$d->jenis_servis] ?? '#ccc' }};"></span>
                {{ $jenisLabel[$d->jenis_servis] ?? $d->jenis_servis }}:
                <strong>Rp {{ number_format($d->nilai, 0, ',', '.') }}</strong>
            </div>
            @endforeach
            <div style="clear:both;"></div>
        </div>
        @endif
    </div>
</div>

{{-- ══ KINERJA MEKANIK HARI INI ══ --}}
<div class="card mb-16">
    <div class="card-header">
        <div>
            <div class="card-title">Kinerja Mekanik Hari Ini</div>
            <div class="card-subtitle">Komisi dihitung {{ $persenKomisi }}% dari biaya jasa</div>
        </div>
    </div>
    @forelse($kinerja as $mek)
    <div class="mekanik-card">
        <div class="mek-avatar">{{ strtoupper(substr($mek->name, 0, 2)) }}</div>
        <div class="mek-info">
            <div class="mek-name">{{ $mek->name }}</div>
            <div class="mek-stats">
                {{ $mek->total_motor }} motor ditangani &bull;
                {{ $mek->selesai }} selesai &bull;
                Jasa: Rp {{ number_format($mek->total_jasa, 0, ',', '.') }}
            </div>
            @if($mek->total_motor > 0)
            <div class="completion-bar" style="margin-top:5px;width:160px;">
                <div class="completion-fill"
                     style="width:{{ round(($mek->selesai/$mek->total_motor)*100) }}%;">
                </div>
            </div>
            @endif
        </div>
        <div class="mek-right">
            <div class="mek-komisi">Rp {{ number_format($mek->komisi, 0, ',', '.') }}</div>
            <div class="mek-komisi-label">Komisi ({{ $persenKomisi }}%)</div>
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:24px;color:var(--text-muted);font-size:13px;">
        <i class="fa-solid fa-user-slash" style="font-size:28px;opacity:.3;display:block;margin-bottom:8px;"></i>
        Belum ada mekanik yang bertugas hari ini
    </div>
    @endforelse
</div>

{{-- ══ TABEL DETAIL SERVIS ══ --}}
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Detail Servis Harian</div>
            <div class="card-subtitle">{{ count($detailServis) }} total transaksi</div>
        </div>
        <button onclick="window.print()" class="btn btn-outline btn-sm no-print">
            <i class="fa-solid fa-print"></i> Cetak Laporan
        </button>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Jam</th>
                    <th>No. Polisi</th>
                    <th>Motor</th>
                    <th>Pemilik</th>
                    <th>Jenis Servis</th>
                    <th>Mekanik</th>
                    <th>Status</th>
                    <th style="text-align:right;">Biaya Jasa</th>
                    <th style="text-align:right;">Biaya Part</th>
                    <th style="text-align:right;">Total</th>
                    <th style="text-align:center;">Bayar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($detailServis as $i => $s)
                <tr>
                    <td style="color:var(--text-muted);font-size:12px;">{{ $i+1 }}</td>
                    <td style="font-size:11px;color:var(--text-muted);">{{ $s->kode_servis }}</td>
                    <td style="font-size:12px;">{{ $s->jam_masuk ? \Carbon\Carbon::parse($s->jam_masuk)->format('H:i') : '-' }}</td>
                    <td><strong>{{ $s->no_polisi }}</strong></td>
                    <td style="font-size:12px;">{{ $s->merek }} {{ $s->jenis_motor }}</td>
                    <td style="font-size:12px;">{{ $s->nama_pemilik }}</td>
                    <td>
                        @php
                            $jLabel = ['servis_rutin'=>'Servis Rutin','ganti_part'=>'Ganti Part','servis_besar'=>'Servis Besar','tune_up'=>'Tune Up','lainnya'=>'Lainnya'];
                            $jColor = ['servis_rutin'=>'#C0392B','ganti_part'=>'#2980b9','servis_besar'=>'#27ae60','tune_up'=>'#e67e22','lainnya'=>'#95a5a6'];
                        @endphp
                        <span style="font-size:11px;background:{{ $jColor[$s->jenis_servis] ?? '#eee' }}22;color:{{ $jColor[$s->jenis_servis] ?? '#666' }};padding:2px 8px;border-radius:8px;font-weight:600;">
                            {{ $jLabel[$s->jenis_servis] ?? '-' }}
                        </span>
                    </td>
                    <td style="font-size:12px;">{{ $s->nama_mekanik ?? '—' }}</td>
                    <td><span class="badge badge-{{ $s->status }}">{{ ['menunggu'=>'Menunggu','on_progress'=>'On Progress','selesai'=>'Selesai','batal'=>'Batal'][$s->status] }}</span></td>
                    <td style="text-align:right;font-size:13px;">Rp {{ number_format($s->biaya_jasa, 0, ',', '.') }}</td>
                    <td style="text-align:right;font-size:13px;">Rp {{ number_format($s->biaya_part, 0, ',', '.') }}</td>
                    <td style="text-align:right;font-size:13px;font-weight:700;color:var(--red);">Rp {{ number_format($s->total_biaya, 0, ',', '.') }}</td>
                    <td style="text-align:center;">
                        @if($s->sudah_bayar)
                            <span style="color:var(--success);font-size:13px;"><i class="fa-solid fa-circle-check"></i></span>
                        @else
                            <span style="color:var(--text-muted);font-size:13px;"><i class="fa-regular fa-circle"></i></span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="13" style="text-align:center;padding:40px;color:var(--text-muted);">
                        <i class="fa-solid fa-inbox" style="font-size:32px;opacity:.3;display:block;margin-bottom:10px;"></i>
                        Tidak ada data servis pada tanggal ini
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if(count($detailServis) > 0)
            <tfoot>
                <tr style="background:var(--gray-bg);">
                    <td colspan="9" style="font-size:13px;font-weight:700;padding:12px;">
                        TOTAL ({{ count($detailServis) }} transaksi)
                    </td>
                    <td style="text-align:right;font-weight:700;color:var(--info);font-size:13px;">
                        Rp {{ number_format($totalBiayaJasa, 0, ',', '.') }}
                    </td>
                    <td style="text-align:right;font-weight:700;color:var(--warning);font-size:13px;">
                        Rp {{ number_format($totalBiayaPart, 0, ',', '.') }}
                    </td>
                    <td style="text-align:right;font-weight:700;color:var(--red);font-size:14px;">
                        Rp {{ number_format($pendapatanHarian, 0, ',', '.') }}
                    </td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ── Donut distribusi servis ─────────────────────
@if($distribusiServis->isNotEmpty())
const distribHarian = @json($distribusiServis->pluck('total')->toArray());
const distribLabels = @json($distribusiServis->pluck('jenis_servis')->toArray());
const distribColors = { servis_rutin:'#C0392B', ganti_part:'#2980b9', servis_besar:'#27ae60', tune_up:'#e67e22', lainnya:'#95a5a6' };
const bgColors = distribLabels.map(k => distribColors[k] || '#ccc');

new Chart(document.getElementById('donutHarian').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: distribLabels,
        datasets: [{ data: distribHarian, backgroundColor: bgColors, borderWidth: 2, borderColor: '#fff' }]
    },
    options: {
        responsive: false,
        cutout: '62%',
        plugins: { legend: { display: false }, tooltip: { enabled: true } }
    }
});
@endif

// ── Auto refresh KPI jika hari ini (setiap 60 detik) ───────
@if($tgl->isToday())
setInterval(() => {
    fetch('{{ route("laporan.kpi") }}?tanggal={{ $tanggal }}')
        .then(r => r.json())
        .then(data => {
            // Update bisa dikembangkan di sini
            console.log('KPI refreshed:', data);
        });
}, 60000);
@endif
</script>
@endpush
