@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', '<span class="bc-active">Dashboard</span>')

@push('styles')
<style>
    /* Chart container */
    .chart-container { position: relative; height: 140px; }

    /* Motor progress bar */
    .progress-bar-wrap { background: #f0f0f0; border-radius: 10px; height: 8px; overflow: hidden; margin-top: 6px; }
    .progress-bar-fill { height: 100%; border-radius: 10px; background: var(--red); transition: width .4s; }

    /* Mekanik card mini */
    .mekanik-mini { display: flex; align-items: center; gap: 10px; padding: 10px 0; border-bottom: .5px solid var(--border); }
    .mekanik-mini:last-child { border-bottom: none; }
    .mekanik-avatar {
        width: 36px; height: 36px; border-radius: 50%;
        background: var(--red); color: white;
        font-size: 13px; font-weight: 700;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .mekanik-info { flex: 1; }
    .mekanik-name { font-size: 13px; font-weight: 600; color: var(--black); }
    .mekanik-task { font-size: 11px; color: var(--text-muted); }
    .mekanik-count {
        font-size: 13px; font-weight: 700; color: var(--red);
        background: var(--red-pale); padding: 3px 10px; border-radius: 10px;
    }

    /* Kop surat hint */
    .kpi-card { overflow: hidden; position: relative; }
    .kpi-accent { position: absolute; right: -8px; top: -8px; width: 50px; height: 50px; border-radius: 50%; opacity: .05; }
    .kpi-accent.red    { background: #C0392B; }
    .kpi-accent.green  { background: #27ae60; }
    .kpi-accent.blue   { background: #2980b9; }
    .kpi-accent.amber  { background: #e67e22; }
</style>
@endpush

@section('content')

{{-- ══ WELCOME CARD ══ --}}
<div class="welcome-card mb-16">
    <div>
        <h3>Selamat Datang, {{ auth()->user()->name }}!</h3>
        <p>Pantau operasional bengkel hari ini &mdash; jadwal servis, pendapatan, dan kinerja mekanik.</p>
        <div style="margin-top:10px;display:flex;gap:8px;flex-wrap:wrap;">
            <span style="font-size:11px;background:var(--red-pale);color:var(--red);padding:3px 10px;border-radius:10px;font-weight:600;">
                <i class="fa-solid fa-circle" style="font-size:7px;margin-right:4px;"></i>
                Sistem Aktif
            </span>
            <span style="font-size:11px;background:#eafaf1;color:var(--success);padding:3px 10px;border-radius:10px;font-weight:600;">
                {{ ucfirst(auth()->user()->role) }}
            </span>
        </div>
    </div>
    <div class="date-badge">
        <div class="date-day">{{ now()->format('d') }}</div>
        <div class="date-month">{{ now()->translatedFormat('F Y') }}</div>
    </div>
</div>

{{-- ══ KPI CARDS ══ --}}
<div class="kpi-grid mb-16">

    {{-- KPI 1: Servis Hari Ini → Laporan Harian --}}
    <a href="{{ route('laporan.harian') }}" style="text-decoration:none;color:inherit;" class="kpi-link">
    <div class="card kpi-card">
        <div class="kpi-accent red"></div>
        <div class="kpi-icon red">
            <svg viewBox="0 0 24 24">
                <rect x="3" y="4" width="18" height="18" rx="2" fill="none" stroke="#C0392B" stroke-width="2"/>
                <line x1="16" y1="2" x2="16" y2="6" stroke="#C0392B" stroke-width="2"/>
                <line x1="8"  y1="2" x2="8"  y2="6" stroke="#C0392B" stroke-width="2"/>
                <line x1="3"  y1="10" x2="21" y2="10" stroke="#C0392B" stroke-width="1.5"/>
                <circle cx="8"  cy="15" r="1.5" fill="#C0392B"/>
                <circle cx="12" cy="15" r="1.5" fill="#C0392B"/>
                <circle cx="16" cy="15" r="1.5" fill="#C0392B"/>
            </svg>
        </div>
        <div>
            <div class="kpi-label">Servis Hari Ini</div>
            <div class="kpi-value">{{ $servisHariIni }}</div>
            <div class="kpi-sub">
                @if($selisihServis > 0)
                    <span class="kpi-badge up"><i class="fa-solid fa-arrow-up"></i> {{ $selisihServis }}</span>
                @elseif($selisihServis < 0)
                    <span class="kpi-badge down"><i class="fa-solid fa-arrow-down"></i> {{ abs($selisihServis) }}</span>
                @else
                    <span class="kpi-badge flat">= sama</span>
                @endif
                dari kemarin
                <span class="kpi-goto"><i class="fa-solid fa-arrow-right" style="font-size:9px;margin-left:4px;opacity:.5;"></i> Lihat laporan</span>
            </div>
        </div>
    </div>
    </a>

    {{-- KPI 2: Pendapatan → Laporan Harian --}}
    <a href="{{ route('laporan.harian') }}" style="text-decoration:none;color:inherit;" class="kpi-link">
    <div class="card kpi-card">
        <div class="kpi-accent green"></div>
        <div class="kpi-icon green">
            <svg viewBox="0 0 24 24" fill="none" stroke="#27ae60" stroke-width="2">
                <line x1="12" y1="1" x2="12" y2="23"/>
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
            </svg>
        </div>
        <div>
            <div class="kpi-label">Pendapatan Hari Ini</div>
            <div class="kpi-value" style="font-size:18px;">
                Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}
            </div>
            <div class="kpi-sub">
                @if($growthPendapatan > 0)
                    <span class="kpi-badge up"><i class="fa-solid fa-arrow-up"></i> {{ $growthPendapatan }}%</span>
                @elseif($growthPendapatan < 0)
                    <span class="kpi-badge down"><i class="fa-solid fa-arrow-down"></i> {{ abs($growthPendapatan) }}%</span>
                @else
                    <span class="kpi-badge flat">stabil</span>
                @endif
                vs bulan lalu
                <span class="kpi-goto"><i class="fa-solid fa-arrow-right" style="font-size:9px;margin-left:4px;opacity:.5;"></i> Lihat laporan</span>
            </div>
        </div>
    </div>
    </a>

    {{-- KPI 3: Motor On Progress → Laporan Harian --}}
    <a href="{{ route('laporan.harian') }}" style="text-decoration:none;color:inherit;" class="kpi-link">
    <div class="card kpi-card">
        <div class="kpi-accent blue"></div>
        <div class="kpi-icon blue">
            <svg viewBox="0 0 24 24" fill="none" stroke="#2980b9" stroke-width="2">
                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
            </svg>
        </div>
        <div style="flex:1;">
            <div class="kpi-label">Motor On Progress</div>
            <div class="kpi-value">{{ $motorOnProgress }}</div>
            <div class="kpi-sub" style="display:block;">
                dari {{ $totalAntrian }} antrian hari ini
                @if($totalAntrian > 0)
                <div class="progress-bar-wrap" style="margin-top:6px;">
                    <div class="progress-bar-fill"
                         style="width:{{ $totalAntrian > 0 ? round(($motorOnProgress/$totalAntrian)*100) : 0 }}%;background:var(--info);">
                    </div>
                </div>
                @endif
                <span class="kpi-goto" style="display:block;margin-top:2px;">
                    <i class="fa-solid fa-arrow-right" style="font-size:9px;opacity:.5;"></i> Lihat laporan
                </span>
            </div>
        </div>
    </div>
    </a>

    {{-- KPI 4: Pendapatan Bulanan → Laporan Bulanan --}}
    <a href="{{ route('laporan.bulanan') }}" style="text-decoration:none;color:inherit;" class="kpi-link">
    <div class="card kpi-card">
        <div class="kpi-accent amber"></div>
        <div class="kpi-icon amber">
            <svg viewBox="0 0 24 24" fill="none" stroke="#e67e22" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
                <line x1="8" y1="14" x2="8" y2="18" stroke-width="1.5"/>
                <line x1="12" y1="12" x2="12" y2="18" stroke-width="1.5"/>
                <line x1="16" y1="15" x2="16" y2="18" stroke-width="1.5"/>
            </svg>
        </div>
        <div>
            <div class="kpi-label">Pendapatan Bulan Ini</div>
            <div class="kpi-value" style="font-size:17px;">
                Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}
            </div>
            <div class="kpi-sub">
                @if($growthPendapatan > 0)
                    <span class="kpi-badge up"><i class="fa-solid fa-arrow-up"></i> {{ $growthPendapatan }}%</span>
                @elseif($growthPendapatan < 0)
                    <span class="kpi-badge down"><i class="fa-solid fa-arrow-down"></i> {{ abs($growthPendapatan) }}%</span>
                @else
                    <span class="kpi-badge flat">stabil</span>
                @endif
                vs bulan lalu
                <span class="kpi-goto"><i class="fa-solid fa-arrow-right" style="font-size:9px;margin-left:4px;opacity:.5;"></i> Laporan bulanan</span>
            </div>
        </div>
    </div>
    </a>
</div>

{{-- ══ CHART + KEUANGAN ══ --}}
<div class="grid-chart mb-16">

    {{-- GRAFIK SERVIS --}}
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Grafik Servis Bulanan</div>
                <div class="card-subtitle">Tahun {{ now()->year }} &mdash; Total motor diservice</div>
            </div>
            <select class="filter-select" onchange="updateChart(this.value)">
                <option value="{{ now()->year }}">{{ now()->year }}</option>
                <option value="{{ now()->year - 1 }}">{{ now()->year - 1 }}</option>
            </select>
        </div>
        <div class="chart-container">
            <canvas id="chartServis"></canvas>
        </div>
    </div>

    {{-- RINGKASAN KEUANGAN --}}
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Ringkasan Keuangan</div>
                <div class="card-subtitle">{{ now()->translatedFormat('F Y') }}</div>
            </div>
        </div>

        <div class="summary-row">
            <span class="summary-label"><i class="fa-solid fa-arrow-up" style="color:var(--success);width:14px;"></i> Total Pendapatan</span>
            <span class="summary-val red">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
            <span class="summary-label"><i class="fa-solid fa-arrow-down" style="color:var(--red);width:14px;"></i> Biaya Operasional</span>
            <span class="summary-val">Rp {{ number_format($biayaOperasional, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
            <span class="summary-label"><i class="fa-solid fa-arrow-down" style="color:var(--warning);width:14px;"></i> Komisi Mekanik</span>
            <span class="summary-val">Rp {{ number_format($komisiMekanik, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row" style="border-top:1.5px solid var(--border);padding-top:12px;margin-top:4px;">
            <span class="summary-label" style="font-weight:700;color:var(--black);">Laba Bersih</span>
            <span class="summary-val red" style="font-size:16px;">Rp {{ number_format($labaBersih, 0, ',', '.') }}</span>
        </div>

        {{-- Donut chart distribusi --}}
        <div style="margin-top:16px;padding-top:14px;border-top:.5px solid var(--border);">
            <div style="font-size:12px;color:var(--text-muted);margin-bottom:10px;">Distribusi Jenis Servis</div>
            <div style="display:flex;align-items:center;gap:16px;">
                <canvas id="chartDonut" width="80" height="80" style="flex-shrink:0;"></canvas>
                <div class="donut-legend">
                    <div><span class="legend-dot" style="background:#C0392B;"></span>Servis Rutin {{ $distribusi['servis_rutin'] ?? 0 }}x</div>
                    <div><span class="legend-dot" style="background:#2980b9;"></span>Ganti Part {{ $distribusi['ganti_part'] ?? 0 }}x</div>
                    <div><span class="legend-dot" style="background:#27ae60;"></span>Servis Besar {{ $distribusi['servis_besar'] ?? 0 }}x</div>
                    <div><span class="legend-dot" style="background:#e67e22;"></span>Tune Up {{ $distribusi['tune_up'] ?? 0 }}x</div>
                    <div><span class="legend-dot" style="background:#95a5a6;"></span>Lainnya {{ $distribusi['lainnya'] ?? 0 }}x</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ══ JADWAL SERVIS HARI INI ══ --}}
<div class="card mb-16">
    <div class="card-header">
        <div>
            <div class="card-title">Jadwal Servis Hari Ini</div>
            <div class="card-subtitle">{{ now()->translatedFormat('l, d F Y') }}</div>
        </div>
        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
            <div class="tabs" style="border:none;margin:0;">
                <button class="tab-btn active" onclick="filterTab(this,'semua')">Semua</button>
                <button class="tab-btn" onclick="filterTab(this,'menunggu')">Menunggu</button>
                <button class="tab-btn" onclick="filterTab(this,'on_progress')">On Progress</button>
                <button class="tab-btn" onclick="filterTab(this,'selesai')">Selesai</button>
            </div>
            <a href="#" class="btn btn-primary btn-sm">
                <svg viewBox="0 0 24 24" style="width:13px;height:13px;fill:white;">
                    <line x1="12" y1="5" x2="12" y2="19" stroke="white" stroke-width="2"/>
                    <line x1="5"  y1="12" x2="19" y2="12" stroke="white" stroke-width="2"/>
                </svg>
                Tambah Kendaraan
            </a>
        </div>
    </div>

    <div class="table-wrap">
        <table id="tabel-jadwal">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>No. Polisi</th>
                    <th>Jenis Motor</th>
                    <th>Pemilik</th>
                    <th>Keluhan</th>
                    <th>Mekanik</th>
                    <th>Status</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwalHariIni as $i => $jadwal)
                <tr data-status="{{ $jadwal->status }}">
                    <td style="color:var(--text-muted);font-size:12px;">{{ $i + 1 }}</td>
                    <td style="font-size:12px;color:var(--text-muted);">{{ $jadwal->kode_servis }}</td>
                    <td>
                        <strong style="font-size:13px;">{{ $jadwal->no_polisi }}</strong>
                    </td>
                    <td>{{ $jadwal->merek }} {{ $jadwal->jenis_motor }}</td>
                    <td style="font-size:13px;">{{ $jadwal->nama_pemilik }}</td>
                    <td style="max-width:160px;font-size:12px;color:var(--text-muted);">
                        {{ Str::limit($jadwal->keluhan, 40) }}
                    </td>
                    <td>
                        @if($jadwal->nama_mekanik)
                            <span style="display:flex;align-items:center;gap:5px;">
                                <span style="width:22px;height:22px;border-radius:50%;background:var(--red);color:white;font-size:9px;font-weight:700;display:flex;align-items:center;justify-content:center;">
                                    {{ strtoupper(substr($jadwal->nama_mekanik, 0, 2)) }}
                                </span>
                                <span style="font-size:13px;">{{ $jadwal->nama_mekanik }}</span>
                            </span>
                        @else
                            <span style="color:var(--text-muted);font-size:12px;">— Belum assign</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-{{ $jadwal->status }}">
                            {{ ['menunggu'=>'Menunggu','on_progress'=>'On Progress','selesai'=>'Selesai','batal'=>'Batal'][$jadwal->status] }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;gap:4px;justify-content:center;flex-wrap:nowrap;">
                            <button class="btn btn-sm btn-edit" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </button>
                            <button class="btn btn-sm btn-update" title="Update Status">
                                <i class="fa-solid fa-arrows-rotate"></i>
                            </button>
                            <button class="btn btn-sm btn-invoice" title="Buat Invoice">
                                <i class="fa-solid fa-file-invoice"></i>
                            </button>
                            <button class="btn btn-sm btn-hapus" title="Hapus"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align:center;padding:40px;color:var(--text-muted);">
                        <i class="fa-solid fa-calendar-xmark" style="font-size:32px;margin-bottom:10px;display:block;opacity:.3;"></i>
                        Belum ada jadwal servis hari ini
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(count($jadwalHariIni) >= 5)
    <div style="text-align:center;margin-top:16px;padding-top:16px;border-top:.5px solid var(--border);">
        <a href="#" class="btn btn-outline btn-sm">
            Lihat Semua Jadwal <i class="fa-solid fa-arrow-right" style="font-size:11px;margin-left:4px;"></i>
        </a>
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
// ── Chart Servis Bulanan (Bar) ─────────────────────────────
const chartData = @json($chartData);
const months    = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
const currentMonth = {{ now()->month - 1 }};

const ctxBar = document.getElementById('chartServis').getContext('2d');
const bgColors = months.map((_, i) =>
    i === currentMonth ? '#C0392B' : '#f5c6c6'
);
const chartServis = new Chart(ctxBar, {
    type: 'bar',
    data: {
        labels: months,
        datasets: [{
            label: 'Motor diservice',
            data: chartData,
            backgroundColor: bgColors,
            borderRadius: 5,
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
                    label: ctx => ` ${ctx.parsed.y} motor`
                }
            }
        },
        scales: {
            x: {
                grid: { display: false },
                ticks: { font: { size: 11 }, color: '#6c757d' }
            },
            y: {
                beginAtZero: true,
                grid: { color: '#f0f0f0' },
                ticks: { stepSize: 5, font: { size: 11 }, color: '#6c757d' }
            }
        }
    }
});

// ── Chart Donut Distribusi ─────────────────────────────────
const distribusi = @json($distribusi);
const ctxDonut = document.getElementById('chartDonut').getContext('2d');
new Chart(ctxDonut, {
    type: 'doughnut',
    data: {
        labels: ['Servis Rutin','Ganti Part','Servis Besar','Tune Up','Lainnya'],
        datasets: [{
            data: [
                distribusi.servis_rutin  || 0,
                distribusi.ganti_part    || 0,
                distribusi.servis_besar  || 0,
                distribusi.tune_up       || 0,
                distribusi.lainnya       || 0,
            ],
            backgroundColor: ['#C0392B','#2980b9','#27ae60','#e67e22','#95a5a6'],
            borderWidth: 2,
            borderColor: '#fff',
        }]
    },
    options: {
        responsive: false,
        cutout: '65%',
        plugins: { legend: { display: false }, tooltip: { enabled: true } }
    }
});

// ── Tab Filter Jadwal ──────────────────────────────────────
function filterTab(btn, status) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const rows = document.querySelectorAll('#tabel-jadwal tbody tr[data-status]');
    rows.forEach(row => {
        if (status === 'semua' || row.dataset.status === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>
@endpush
