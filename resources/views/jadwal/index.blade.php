@extends('layouts.app')

@section('title', 'Jadwal Servis')
@section('page-title', 'Jadwal Servis')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="bc-sep">&rsaquo;</span>
    <span class="bc-active">Jadwal Servis</span>
@endsection

@push('styles')
<style>
/* ── KPI Strip ────────────────────────────────────── */
.kpi-strip {
    display: grid;
    grid-template-columns: repeat(5, minmax(0,1fr));
    gap: 10px;
    margin-bottom: 16px;
}
.kpi-strip-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: border-color .15s, transform .15s;
    cursor: default;
}
.kpi-strip-card:hover { border-color: var(--red); transform: translateY(-2px); }
.kpi-strip-card.clickable { cursor: pointer; }
.kpi-strip-icon {
    width: 40px; height: 40px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    font-size: 18px;
}
.kpi-strip-label { font-size: 11px; color: var(--text-muted); margin-bottom: 3px; }
.kpi-strip-val   { font-size: 22px; font-weight: 700; color: var(--black); line-height: 1; }

/* ── Toolbar ─────────────────────────────────────── */
.jadwal-toolbar {
    display: flex; align-items: center;
    justify-content: space-between;
    flex-wrap: wrap; gap: 10px;
    margin-bottom: 14px;
}
.filter-group { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }

/* ── Status pill tabs ────────────────────────────── */
.status-tabs { display: flex; gap: 6px; flex-wrap: wrap; }
.status-pill {
    padding: 5px 14px; border-radius: 20px; font-size: 12px;
    font-weight: 600; cursor: pointer; border: 1.5px solid transparent;
    transition: all .15s; text-decoration: none; display: inline-block;
}
.status-pill.semua     { background: var(--black); color: white; }
.status-pill.menunggu  { background: #eaf2fc; color: var(--info);    border-color: #c6dff5; }
.status-pill.progress  { background: #fef9e7; color: var(--warning); border-color: #fad98b; }
.status-pill.selesai   { background: #eafaf1; color: var(--success); border-color: #c3e8d3; }
.status-pill.batal     { background: var(--red-pale); color: var(--red); border-color: #f5c6c6; }
.status-pill:not(.semua):not(.active-pill) { background: white; }
.status-pill.active-pill { box-shadow: 0 2px 8px rgba(0,0,0,.1); }

/* ── Tabel row ────────────────────────────────────── */
.tbl-polisi { font-weight: 700; font-size: 13px; }
.tbl-motor  { font-size: 12px; color: var(--text-muted); }
.assign-btn {
    font-size: 11px; padding: 3px 10px;
    background: var(--red-pale); color: var(--red);
    border: 1px dashed #f5c6c6; border-radius: 6px; cursor: pointer;
    display: inline-flex; align-items: center; gap: 4px;
}
.assign-btn:hover { background: #fbe8e8; }
.bayar-chip {
    display: inline-flex; align-items: center; gap: 4px;
    font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 8px;
    cursor: pointer; border: none; transition: all .15s;
}
.bayar-chip.lunas  { background: #eafaf1; color: var(--success); }
.bayar-chip.belum  { background: var(--red-pale); color: var(--red); }
.bayar-chip:hover  { opacity: .8; }

/* ── Modal overlay ────────────────────────────────── */
.modal-overlay {
    display: none; position: fixed;
    inset: 0; background: rgba(0,0,0,.45);
    z-index: 1000; align-items: center; justify-content: center;
    padding: 20px;
}
.modal-overlay.open { display: flex; }
.modal-box {
    background: white; border-radius: 14px;
    width: 100%; max-width: 620px;
    max-height: 90vh; overflow-y: auto;
    box-shadow: 0 20px 60px rgba(0,0,0,.2);
    animation: slideUp .2s ease;
}
.modal-box.wide { max-width: 760px; }
@keyframes slideUp {
    from { transform: translateY(30px); opacity: 0; }
    to   { transform: translateY(0);    opacity: 1; }
}
.modal-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 18px 24px; border-bottom: 1px solid var(--border);
    position: sticky; top: 0; background: white; z-index: 1;
}
.modal-title { font-size: 16px; font-weight: 700; color: var(--black); }
.modal-close {
    width: 30px; height: 30px; border-radius: 6px; border: none;
    background: var(--gray-bg); cursor: pointer; display: flex;
    align-items: center; justify-content: center; font-size: 16px; color: var(--text-muted);
}
.modal-close:hover { background: var(--red-pale); color: var(--red); }
.modal-body   { padding: 20px 24px; }
.modal-footer {
    padding: 14px 24px; border-top: 1px solid var(--border);
    display: flex; justify-content: flex-end; gap: 8px;
    position: sticky; bottom: 0; background: white;
}

/* ── Form two-col ─────────────────────────────────── */
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.form-grid .full { grid-column: 1 / -1; }
.form-section-title {
    font-size: 11px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .5px; color: var(--red); margin: 16px 0 10px;
    display: flex; align-items: center; gap: 8px;
}
.form-section-title::after {
    content: ''; flex: 1; height: 1px; background: var(--border);
}

/* ── Status update modal ─────────────────────────── */
.status-option {
    display: flex; align-items: center; gap: 12px;
    padding: 12px 16px; border-radius: 8px; border: 1.5px solid var(--border);
    cursor: pointer; margin-bottom: 8px; transition: all .15s;
}
.status-option:hover { border-color: var(--red); background: var(--red-pale); }
.status-option.selected { border-color: var(--red); background: var(--red-pale); }
.status-option input[type="radio"] { accent-color: var(--red); width: 16px; height: 16px; }
.status-option-label { font-size: 13px; font-weight: 600; }
.status-option-desc  { font-size: 11px; color: var(--text-muted); }

/* ── Konfirmasi delete ───────────────────────────── */
.delete-warning {
    background: var(--red-pale); border: 1px solid #f5c6c6;
    border-radius: 8px; padding: 14px;
    display: flex; align-items: flex-start; gap: 10px;
    margin-bottom: 16px;
}

/* ── Kendaraan baru card ────────────────────────── */
.new-kendaraan-toggle {
    font-size: 12px; color: var(--red); cursor: pointer;
    font-weight: 600; display: inline-flex; align-items: center; gap: 4px;
    margin-top: 4px;
}
.new-kendaraan-box {
    background: var(--gray-bg); border: 1px dashed var(--border);
    border-radius: 8px; padding: 14px; margin-top: 10px; display: none;
}

/* ── Progress lingkaran kecil ───────────────────── */
.pct-circle {
    width: 44px; height: 44px; flex-shrink: 0;
}

/* ── Toast notifikasi ────────────────────────────── */
.toast {
    position: fixed; bottom: 24px; right: 24px;
    background: #1a1a1a; color: white; padding: 12px 20px;
    border-radius: 8px; font-size: 13px; font-weight: 500;
    z-index: 9999; box-shadow: 0 8px 24px rgba(0,0,0,.2);
    display: flex; align-items: center; gap: 8px;
    transform: translateY(100px); opacity: 0;
    transition: all .3s;
}
.toast.show { transform: translateY(0); opacity: 1; }
.toast.success { background: var(--success); }
.toast.error   { background: var(--red); }

/* Print */
@media print {
    .topbar, .navbar, .breadcrumb-bar, .jadwal-toolbar, .kpi-strip,
    .modal-overlay, .no-print, footer { display: none !important; }
    .main-content { padding: 0; }
}
@media (max-width: 768px) {
    .kpi-strip { grid-template-columns: repeat(2, 1fr); }
    .form-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')

{{-- ══ KPI STRIP (realtime) ══ --}}
<div class="kpi-strip" id="kpi-strip">

    <div class="kpi-strip-card">
        <div class="kpi-strip-icon" style="background:#fdf2f2;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#C0392B" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
        </div>
        <div>
            <div class="kpi-strip-label">Total Masuk</div>
            <div class="kpi-strip-val" id="kpi-total">{{ $kpi['total'] }}</div>
        </div>
    </div>

    <div class="kpi-strip-card clickable" onclick="filterStatus('menunggu')">
        <div class="kpi-strip-icon" style="background:#eaf2fc;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2980b9" stroke-width="2">
                <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
            </svg>
        </div>
        <div>
            <div class="kpi-strip-label">Menunggu</div>
            <div class="kpi-strip-val" id="kpi-menunggu" style="color:var(--info);">{{ $kpi['menunggu'] }}</div>
        </div>
    </div>

    <div class="kpi-strip-card clickable" onclick="filterStatus('on_progress')">
        <div class="kpi-strip-icon" style="background:#fef9e7;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#e67e22" stroke-width="2">
                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
            </svg>
        </div>
        <div>
            <div class="kpi-strip-label">On Progress</div>
            <div class="kpi-strip-val" id="kpi-progress" style="color:var(--warning);">{{ $kpi['onProgress'] }}</div>
        </div>
    </div>

    <div class="kpi-strip-card clickable" onclick="filterStatus('selesai')">
        <div class="kpi-strip-icon" style="background:#eafaf1;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#27ae60" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
        </div>
        <div>
            <div class="kpi-strip-label">Selesai</div>
            <div class="kpi-strip-val" id="kpi-selesai" style="color:var(--success);">{{ $kpi['selesai'] }}</div>
        </div>
    </div>

    <div class="kpi-strip-card clickable"
         onclick="window.location='{{ route('laporan.harian', ['tanggal' => $tanggal]) }}'">
        <div class="kpi-strip-icon" style="background:#eafaf1;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#27ae60" stroke-width="2">
                <line x1="12" y1="1" x2="12" y2="23"/>
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
            </svg>
        </div>
        <div>
            <div class="kpi-strip-label">Pendapatan</div>
            <div class="kpi-strip-val" id="kpi-pendapatan" style="font-size:15px;color:var(--success);">
                Rp {{ number_format($kpi['pendapatan'], 0, ',', '.') }}
            </div>
        </div>
    </div>
</div>

{{-- ══ TOOLBAR & FILTER ══ --}}
<div class="card mb-16 no-print" style="padding:14px 18px;">
    <div class="jadwal-toolbar">
        <div class="filter-group">
            {{-- Tanggal --}}
            <form method="GET" action="{{ route('jadwal.index') }}" id="filter-form">
                <input type="hidden" name="status"     value="{{ $status }}">
                <input type="hidden" name="mekanik_id" value="{{ $mekanikId }}">
                <input type="date" name="tanggal"
                       value="{{ $tanggal }}"
                       max="{{ now()->toDateString() }}"
                       class="form-control" style="width:160px;padding:7px 10px;"
                       onchange="document.getElementById('filter-form').submit()">
            </form>

            {{-- Navigasi hari --}}
            <a href="{{ route('jadwal.index', array_merge(request()->all(), ['tanggal' => \Carbon\Carbon::parse($tanggal)->subDay()->toDateString()])) }}"
               class="btn btn-outline btn-sm">
                <i class="fa-solid fa-chevron-left"></i>
            </a>
            <a href="{{ route('jadwal.index', array_merge(request()->all(), ['tanggal' => now()->toDateString()])) }}"
               class="btn btn-outline btn-sm">Hari Ini</a>
            @if($tanggal < now()->toDateString())
            <a href="{{ route('jadwal.index', array_merge(request()->all(), ['tanggal' => \Carbon\Carbon::parse($tanggal)->addDay()->toDateString()])) }}"
               class="btn btn-outline btn-sm">
                <i class="fa-solid fa-chevron-right"></i>
            </a>
            @endif

            {{-- Filter mekanik --}}
            <select class="filter-select"
                    onchange="document.getElementById('filter-form').querySelector('[name=mekanik_id]').value=this.value; document.getElementById('filter-form').submit()">
                <option value="">Semua Mekanik</option>
                @foreach($mekaniks as $m)
                <option value="{{ $m->id }}" {{ $mekanikId == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                @endforeach
            </select>

            {{-- Search --}}
            <div style="position:relative;">
                <input type="text" id="search-input" placeholder="Cari no. polisi / pemilik..."
                       value="{{ $search }}"
                       class="form-control" style="width:220px;padding-left:32px;"
                       oninput="liveSearch(this.value)">
                <i class="fa-solid fa-magnifying-glass"
                   style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:12px;"></i>
            </div>
        </div>

        {{-- Aksi utama --}}
        <div style="display:flex;gap:8px;">
            <a href="{{ route('laporan.harian', ['tanggal' => $tanggal]) }}"
               class="btn btn-outline btn-sm">
                <i class="fa-solid fa-chart-line"></i> Laporan
            </a>
            <button onclick="openModal('modal-kendaraan')" class="btn btn-outline btn-sm">
                <i class="fa-solid fa-car"></i> + Kendaraan Baru
            </button>
            <button onclick="openModal('modal-tambah')" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus"></i> Tambah Jadwal
            </button>
        </div>
    </div>

    {{-- Status filter pills --}}
    <div class="status-tabs" style="margin-top:10px;">
        @php
            $statuses = [
                'semua'       => ['label' => 'Semua ('.$kpi['total'].')',   'class' => 'semua'],
                'menunggu'    => ['label' => 'Menunggu ('.$kpi['menunggu'].')',   'class' => 'menunggu'],
                'on_progress' => ['label' => 'On Progress ('.$kpi['onProgress'].')', 'class' => 'progress'],
                'selesai'     => ['label' => 'Selesai ('.$kpi['selesai'].')',    'class' => 'selesai'],
                'batal'       => ['label' => 'Batal ('.$kpi['batal'].')',      'class' => 'batal'],
            ];
        @endphp
        @foreach($statuses as $key => $s)
        <a href="{{ route('jadwal.index', array_merge(request()->all(), ['status' => $key])) }}"
           class="status-pill {{ $s['class'] }} {{ $status === $key ? 'active-pill' : '' }}"
           id="pill-{{ $key }}">
            {{ $s['label'] }}
        </a>
        @endforeach
    </div>
</div>

{{-- ══ TABEL JADWAL ══ --}}
<div class="card">
    <div class="card-header" style="margin-bottom:0;">
        <div>
            <div class="card-title">
                Jadwal Servis — {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}
            </div>
            <div class="card-subtitle">{{ count($jadwals) }} data ditampilkan</div>
        </div>
        <button onclick="window.print()" class="btn btn-outline btn-sm no-print">
            <i class="fa-solid fa-print"></i> Cetak
        </button>
    </div>

    <div class="table-wrap" style="margin-top:14px;">
        <table id="tabel-jadwal">
            <thead>
                <tr>
                    <th style="width:36px;">No</th>
                    <th>Kode</th>
                    <th>Jam</th>
                    <th>No. Polisi</th>
                    <th>Jenis Motor</th>
                    <th>Pemilik</th>
                    <th>Keluhan</th>
                    <th>Jenis Servis</th>
                    <th>Mekanik</th>
                    <th>Status</th>
                    <th style="text-align:right;">Total</th>
                    <th style="text-align:center;">Bayar</th>
                    <th style="text-align:center;width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwals as $i => $j)
                <tr id="row-{{ $j->id }}" data-status="{{ $j->status }}" data-search="{{ strtolower($j->no_polisi.' '.$j->nama_pemilik.' '.$j->kode_servis) }}">
                    <td style="color:var(--text-muted);font-size:12px;">{{ $i+1 }}</td>
                    <td style="font-size:11px;color:var(--text-muted);">{{ $j->kode_servis }}</td>
                    <td style="font-size:12px;">{{ $j->jam_masuk ? \Carbon\Carbon::parse($j->jam_masuk)->format('H:i') : '-' }}</td>
                    <td>
                        <div class="tbl-polisi">{{ $j->no_polisi }}</div>
                        <div class="tbl-motor">{{ $j->merek }} {{ $j->jenis_motor }}</div>
                    </td>
                    <td style="font-size:12px;">{{ $j->merek }} {{ $j->jenis_motor }}</td>
                    <td>
                        <div style="font-size:13px;font-weight:500;">{{ $j->nama_pemilik }}</div>
                        <div style="font-size:11px;color:var(--text-muted);">{{ $j->no_hp_pemilik }}</div>
                    </td>
                    <td style="max-width:150px;font-size:12px;color:var(--text-muted);">
                        {{ \Illuminate\Support\Str::limit($j->keluhan, 45) }}
                    </td>
                    <td>
                        @php
                            $jLabel = ['servis_rutin'=>'Servis Rutin','ganti_part'=>'Ganti Part','servis_besar'=>'Servis Besar','tune_up'=>'Tune Up','lainnya'=>'Lainnya'];
                            $jColor = ['servis_rutin'=>'#C0392B','ganti_part'=>'#2980b9','servis_besar'=>'#27ae60','tune_up'=>'#e67e22','lainnya'=>'#95a5a6'];
                        @endphp
                        <span style="font-size:11px;background:{{ ($jColor[$j->jenis_servis] ?? '#ccc') }}18;color:{{ $jColor[$j->jenis_servis] ?? '#666' }};padding:3px 8px;border-radius:8px;font-weight:600;">
                            {{ $jLabel[$j->jenis_servis] ?? '-' }}
                        </span>
                    </td>
                    <td id="mekanik-{{ $j->id }}">
                        @if($j->nama_mekanik)
                            <div style="display:flex;align-items:center;gap:6px;">
                                <div style="width:24px;height:24px;border-radius:50%;background:var(--red);color:white;font-size:9px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    {{ strtoupper(substr($j->nama_mekanik,0,2)) }}
                                </div>
                                <span style="font-size:12px;">{{ $j->nama_mekanik }}</span>
                            </div>
                        @else
                            <button class="assign-btn"
                                onclick="openAssign({{ $j->id }}, '{{ $j->kode_servis }}')">
                                <i class="fa-solid fa-user-plus" style="font-size:10px;"></i> Assign
                            </button>
                        @endif
                    </td>
                    <td id="status-{{ $j->id }}">
                        <span class="badge badge-{{ $j->status }}">
                            {{ ['menunggu'=>'Menunggu','on_progress'=>'On Progress','selesai'=>'Selesai','batal'=>'Batal'][$j->status] }}
                        </span>
                    </td>
                    <td style="text-align:right;font-size:13px;font-weight:700;color:var(--red);" id="total-{{ $j->id }}">
                        @if($j->total_biaya > 0)
                            Rp {{ number_format($j->total_biaya, 0, ',', '.') }}
                        @else
                            <span style="color:var(--text-muted);font-weight:400;">—</span>
                        @endif
                    </td>
                    <td style="text-align:center;" id="bayar-{{ $j->id }}">
                        <button class="bayar-chip {{ $j->sudah_bayar ? 'lunas' : 'belum' }}"
                            onclick="toggleBayar({{ $j->id }}, this)"
                            title="{{ $j->sudah_bayar ? 'Klik untuk tandai belum bayar' : 'Klik untuk tandai lunas' }}">
                            @if($j->sudah_bayar)
                                <i class="fa-solid fa-circle-check" style="font-size:11px;"></i> Lunas
                            @else
                                <i class="fa-regular fa-circle" style="font-size:11px;"></i> Belum
                            @endif
                        </button>
                    </td>
                    <td>
                        <div style="display:flex;gap:4px;justify-content:center;">
                            {{-- Detail --}}
                            <a href="{{ route('jadwal.show', $j->id) }}"
                               class="btn btn-sm btn-outline" title="Detail" style="padding:5px 8px;">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            {{-- Update Status --}}
                            <button class="btn btn-sm btn-update" style="padding:5px 8px;"
                                title="Update Status"
                                onclick="openStatus({{ $j->id }}, '{{ $j->kode_servis }}', '{{ $j->status }}')">
                                <i class="fa-solid fa-arrows-rotate"></i>
                            </button>
                            {{-- Edit --}}
                            <a href="{{ route('jadwal.edit', $j->id) }}"
                               class="btn btn-sm btn-edit" title="Edit" style="padding:5px 8px;">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            {{-- Invoice --}}
                            @if($j->status === 'selesai')
                            <a href="{{ route('invoice.create', $j->id) ?? '#' }}"
                               class="btn btn-sm btn-invoice" title="Buat Invoice" style="padding:5px 8px;">
                                <i class="fa-solid fa-file-invoice"></i>
                            </a>
                            @endif
                            {{-- Hapus --}}
                            <button class="btn btn-sm btn-hapus" style="padding:5px 8px;"
                                title="Hapus"
                                onclick="openDelete({{ $j->id }}, '{{ $j->kode_servis }}', '{{ $j->no_polisi }}')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="13" style="text-align:center;padding:60px 20px;color:var(--text-muted);">
                        <i class="fa-solid fa-calendar-xmark" style="font-size:40px;opacity:.2;display:block;margin-bottom:12px;"></i>
                        <div style="font-size:14px;font-weight:500;margin-bottom:4px;">Belum ada jadwal</div>
                        <div style="font-size:12px;">{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</div>
                        <button onclick="openModal('modal-tambah')"
                            class="btn btn-primary btn-sm" style="margin-top:14px;">
                            <i class="fa-solid fa-plus"></i> Tambah Jadwal Pertama
                        </button>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ════════════════════════════════════════
     MODAL: TAMBAH JADWAL BARU
════════════════════════════════════════ --}}
<div class="modal-overlay" id="modal-tambah">
<div class="modal-box wide">
    <div class="modal-header">
        <div class="modal-title"><i class="fa-solid fa-plus" style="color:var(--red);margin-right:6px;"></i> Tambah Jadwal Servis</div>
        <button class="modal-close" onclick="closeModal('modal-tambah')">&#10005;</button>
    </div>
    <form method="POST" action="{{ route('jadwal.store') }}">
        @csrf
        <div class="modal-body">

            {{-- Pilih/Cari Kendaraan --}}
            <div class="form-section-title">Data Kendaraan</div>
            <div class="form-group">
                <label class="form-label">Cari Kendaraan (No. Polisi / Pemilik)</label>
                <div style="position:relative;">
                    <input type="text" id="search-kendaraan" placeholder="Ketik no. polisi atau nama pemilik..."
                           class="form-control" autocomplete="off">
                    <div id="kendaraan-results"
                         style="display:none;position:absolute;top:100%;left:0;right:0;background:white;border:1px solid var(--border);border-radius:0 0 8px 8px;z-index:100;max-height:200px;overflow-y:auto;box-shadow:var(--shadow-md);">
                    </div>
                </div>
                <input type="hidden" name="kendaraan_id" id="kendaraan_id" required>
                <div id="kendaraan-selected"
                     style="display:none;background:var(--red-pale);border:1px solid #f5c6c6;border-radius:8px;padding:10px 14px;margin-top:8px;">
                    <div style="font-size:13px;font-weight:700;" id="ks-polisi"></div>
                    <div style="font-size:12px;color:var(--text-muted);" id="ks-motor"></div>
                    <div style="font-size:12px;color:var(--text-muted);" id="ks-pemilik"></div>
                    <button type="button" onclick="clearKendaraan()"
                        style="font-size:11px;color:var(--red);background:none;border:none;cursor:pointer;margin-top:4px;">
                        × Ganti kendaraan
                    </button>
                </div>
                <div class="new-kendaraan-toggle" onclick="toggleNewKendaraan()">
                    <i class="fa-solid fa-plus"></i> Kendaraan baru (belum terdaftar)
                </div>
            </div>

            {{-- Form kendaraan baru (hidden) --}}
            <div class="new-kendaraan-box" id="new-kendaraan-box">
                <div style="font-size:12px;font-weight:600;color:var(--red);margin-bottom:10px;">
                    <i class="fa-solid fa-car"></i> Input Kendaraan Baru
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Nama Pemilik *</label>
                        <input type="text" name="nama_pemilik" class="form-control" placeholder="Pak Budi">
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. HP Pemilik *</label>
                        <input type="text" name="no_hp_pemilik" class="form-control" placeholder="081234567890">
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. Polisi *</label>
                        <input type="text" name="no_polisi_baru" class="form-control" placeholder="D 1234 ABC" style="text-transform:uppercase;">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Merek Motor *</label>
                        <select name="merek" class="form-select">
                            <option value="">-- Pilih --</option>
                            @foreach(['Honda','Yamaha','Suzuki','Kawasaki','Bajaj','KTM','Royal Enfield'] as $m)
                            <option value="{{ $m }}">{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jenis / Model *</label>
                        <input type="text" name="jenis_motor" class="form-control" placeholder="Beat, NMAX, Vario...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tahun</label>
                        <input type="number" name="tahun" class="form-control" placeholder="{{ date('Y') }}" min="1990" max="{{ date('Y') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Warna</label>
                        <input type="text" name="warna" class="form-control" placeholder="Hitam, Merah...">
                    </div>
                </div>
            </div>

            {{-- Data Servis --}}
            <div class="form-section-title">Data Servis</div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Tanggal Masuk *</label>
                    <input type="date" name="tanggal_masuk" class="form-control"
                           value="{{ $tanggal }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Jam Masuk</label>
                    <input type="time" name="jam_masuk" class="form-control"
                           value="{{ now()->format('H:i') }}">
                </div>
                <div class="form-group full">
                    <label class="form-label">Keluhan Pelanggan *</label>
                    <textarea name="keluhan" class="form-control" rows="2"
                              placeholder="Deskripsikan keluhan / permintaan pelanggan..." required
                              style="resize:vertical;"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Jenis Servis *</label>
                    <select name="jenis_servis" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <option value="servis_rutin">Servis Rutin</option>
                        <option value="ganti_part">Ganti Part</option>
                        <option value="servis_besar">Servis Besar</option>
                        <option value="tune_up">Tune Up</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Assign Mekanik</label>
                    <select name="mekanik_id" class="form-select">
                        <option value="">-- Belum (Menunggu) --</option>
                        @foreach($mekaniks as $m)
                        <option value="{{ $m->id }}">{{ $m->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Estimasi biaya (opsional) --}}
            <div class="form-section-title">Estimasi Biaya (Opsional)</div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Biaya Jasa</label>
                    <input type="number" name="biaya_jasa" class="form-control"
                           placeholder="0" min="0" step="1000"
                           oninput="hitungTotal()">
                </div>
                <div class="form-group">
                    <label class="form-label">Biaya Sparepart</label>
                    <input type="number" name="biaya_part" class="form-control"
                           placeholder="0" min="0" step="1000"
                           oninput="hitungTotal()">
                </div>
                <div class="form-group full">
                    <div style="background:var(--gray-bg);border-radius:8px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;">
                        <span style="font-size:13px;color:var(--text-muted);">Estimasi Total:</span>
                        <span style="font-size:16px;font-weight:700;color:var(--red);" id="preview-total">Rp 0</span>
                    </div>
                </div>
                <div class="form-group full">
                    <label class="form-label">Catatan Mekanik</label>
                    <textarea name="catatan_mekanik" class="form-control" rows="2"
                              placeholder="Catatan teknis (opsional)..." style="resize:vertical;"></textarea>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" onclick="closeModal('modal-tambah')" class="btn btn-outline">Batal</button>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Jadwal
            </button>
        </div>
    </form>
</div>
</div>

{{-- ════════════════════════════════════════
     MODAL: KENDARAAN BARU
════════════════════════════════════════ --}}
<div class="modal-overlay" id="modal-kendaraan">
<div class="modal-box">
    <div class="modal-header">
        <div class="modal-title"><i class="fa-solid fa-car" style="color:var(--red);margin-right:6px;"></i> Tambah Kendaraan Baru</div>
        <button class="modal-close" onclick="closeModal('modal-kendaraan')">&#10005;</button>
    </div>
    <form method="POST" action="{{ route('kendaraan.store') }}">
        @csrf
        <div class="modal-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Nama Pemilik *</label>
                    <input type="text" name="nama_pemilik" class="form-control" required placeholder="Nama lengkap">
                </div>
                <div class="form-group">
                    <label class="form-label">No. HP *</label>
                    <input type="text" name="no_hp_pemilik" class="form-control" required placeholder="08xxxxxxxxxx">
                </div>
                <div class="form-group">
                    <label class="form-label">No. Polisi *</label>
                    <input type="text" name="no_polisi" class="form-control" required
                           placeholder="D 1234 ABC" style="text-transform:uppercase;">
                </div>
                <div class="form-group">
                    <label class="form-label">Merek Motor *</label>
                    <select name="merek" class="form-select" required>
                        <option value="">-- Pilih Merek --</option>
                        @foreach(['Honda','Yamaha','Suzuki','Kawasaki','Bajaj','KTM','TVS','Royal Enfield'] as $m)
                        <option value="{{ $m }}">{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Jenis / Model *</label>
                    <input type="text" name="jenis_motor" class="form-control" required placeholder="Beat, NMAX, Vario 150...">
                </div>
                <div class="form-group">
                    <label class="form-label">Tahun</label>
                    <input type="number" name="tahun" class="form-control" placeholder="{{ date('Y') }}"
                           min="1990" max="{{ date('Y') }}">
                </div>
                <div class="form-group full">
                    <label class="form-label">Warna</label>
                    <input type="text" name="warna" class="form-control" placeholder="Hitam, Merah, Biru...">
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" onclick="closeModal('modal-kendaraan')" class="btn btn-outline">Batal</button>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Kendaraan
            </button>
        </div>
    </form>
</div>
</div>

{{-- ════════════════════════════════════════
     MODAL: UPDATE STATUS
════════════════════════════════════════ --}}
<div class="modal-overlay" id="modal-status">
<div class="modal-box" style="max-width:420px;">
    <div class="modal-header">
        <div class="modal-title"><i class="fa-solid fa-arrows-rotate" style="color:var(--warning);margin-right:6px;"></i> Update Status</div>
        <button class="modal-close" onclick="closeModal('modal-status')">&#10005;</button>
    </div>
    <div class="modal-body">
        <div style="font-size:12px;color:var(--text-muted);margin-bottom:14px;" id="status-kode-label"></div>
        <form id="form-status">
            @csrf
            @method('PATCH')
            <input type="hidden" id="status-jadwal-id">

            <div class="status-option" onclick="selectStatus(this,'menunggu')">
                <input type="radio" name="status_pick" value="menunggu">
                <div>
                    <div class="status-option-label" style="color:var(--info);">⌛ Menunggu</div>
                    <div class="status-option-desc">Motor belum mulai dikerjakan</div>
                </div>
            </div>
            <div class="status-option" onclick="selectStatus(this,'on_progress')">
                <input type="radio" name="status_pick" value="on_progress">
                <div>
                    <div class="status-option-label" style="color:var(--warning);">⟳ On Progress</div>
                    <div class="status-option-desc">Sedang dalam pengerjaan mekanik</div>
                </div>
            </div>
            <div class="status-option" onclick="selectStatus(this,'selesai')">
                <input type="radio" name="status_pick" value="selesai">
                <div>
                    <div class="status-option-label" style="color:var(--success);">✓ Selesai</div>
                    <div class="status-option-desc">Pekerjaan selesai, siap diserahkan</div>
                </div>
            </div>
            <div class="status-option" onclick="selectStatus(this,'batal')">
                <input type="radio" name="status_pick" value="batal">
                <div>
                    <div class="status-option-label" style="color:var(--red);">✕ Batal</div>
                    <div class="status-option-desc">Servis dibatalkan</div>
                </div>
            </div>
        </form>
    </div>
    <div class="modal-footer">
        <button onclick="closeModal('modal-status')" class="btn btn-outline">Batal</button>
        <button onclick="submitStatus()" class="btn btn-primary">
            <i class="fa-solid fa-check"></i> Simpan Status
        </button>
    </div>
</div>
</div>

{{-- ════════════════════════════════════════
     MODAL: ASSIGN MEKANIK
════════════════════════════════════════ --}}
<div class="modal-overlay" id="modal-assign">
<div class="modal-box" style="max-width:400px;">
    <div class="modal-header">
        <div class="modal-title"><i class="fa-solid fa-user-plus" style="color:var(--red);margin-right:6px;"></i> Assign Mekanik</div>
        <button class="modal-close" onclick="closeModal('modal-assign')">&#10005;</button>
    </div>
    <div class="modal-body">
        <div style="font-size:12px;color:var(--text-muted);margin-bottom:14px;" id="assign-kode-label"></div>
        <input type="hidden" id="assign-jadwal-id">
        @foreach($mekaniks as $m)
        <div class="status-option" onclick="selectAssign(this, {{ $m->id }})">
            <input type="radio" name="assign_pick" value="{{ $m->id }}">
            <div style="width:36px;height:36px;border-radius:50%;background:var(--red);color:white;font-size:12px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                {{ strtoupper(substr($m->name,0,2)) }}
            </div>
            <div>
                <div class="status-option-label">{{ $m->name }}</div>
                <div class="status-option-desc">{{ $m->no_hp ?? '-' }}</div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="modal-footer">
        <button onclick="closeModal('modal-assign')" class="btn btn-outline">Batal</button>
        <button onclick="submitAssign()" class="btn btn-primary">
            <i class="fa-solid fa-check"></i> Assign & Mulai
        </button>
    </div>
</div>
</div>

{{-- ════════════════════════════════════════
     MODAL: HAPUS KONFIRMASI
════════════════════════════════════════ --}}
<div class="modal-overlay" id="modal-delete">
<div class="modal-box" style="max-width:400px;">
    <div class="modal-header">
        <div class="modal-title" style="color:var(--red);">
            <i class="fa-solid fa-triangle-exclamation" style="margin-right:6px;"></i> Hapus Jadwal
        </div>
        <button class="modal-close" onclick="closeModal('modal-delete')">&#10005;</button>
    </div>
    <div class="modal-body">
        <div class="delete-warning">
            <i class="fa-solid fa-circle-exclamation" style="color:var(--red);font-size:18px;flex-shrink:0;"></i>
            <div>
                <div style="font-size:13px;font-weight:600;color:var(--red);">Tindakan ini tidak bisa dibatalkan!</div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:4px;" id="delete-label">
                    Data jadwal akan dihapus permanen.
                </div>
            </div>
        </div>
        <div style="font-size:13px;color:var(--black);">
            Yakin ingin menghapus jadwal <strong id="delete-kode"></strong>?
        </div>
        <input type="hidden" id="delete-jadwal-id">
    </div>
    <div class="modal-footer">
        <button onclick="closeModal('modal-delete')" class="btn btn-outline">Batal</button>
        <button onclick="submitDelete()" class="btn btn-primary" style="background:var(--red);">
            <i class="fa-solid fa-trash"></i> Ya, Hapus
        </button>
    </div>
</div>
</div>

{{-- Toast --}}
<div class="toast" id="toast">
    <i class="fa-solid fa-circle-check"></i>
    <span id="toast-msg"></span>
</div>

@endsection

@push('scripts')
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
const tanggal = '{{ $tanggal }}';

// ── Modal helpers ───────────────────────────────────────────────
function openModal(id)  { document.getElementById(id).classList.add('open'); document.body.style.overflow='hidden'; }
function closeModal(id) { document.getElementById(id).classList.remove('open'); document.body.style.overflow=''; }
document.querySelectorAll('.modal-overlay').forEach(o =>
    o.addEventListener('click', e => { if(e.target===o) closeModal(o.id); })
);

// ── Toast ────────────────────────────────────────────────────────
function showToast(msg, type='success') {
    const t = document.getElementById('toast');
    document.getElementById('toast-msg').textContent = msg;
    t.className = `toast ${type} show`;
    setTimeout(() => t.classList.remove('show'), 3200);
}

// ── Hitung estimasi total (form tambah) ─────────────────────────
function hitungTotal() {
    const jasa = parseFloat(document.querySelector('[name=biaya_jasa]').value) || 0;
    const part = parseFloat(document.querySelector('[name=biaya_part]').value) || 0;
    document.getElementById('preview-total').textContent =
        'Rp ' + (jasa + part).toLocaleString('id-ID');
}

// ── Update KPI strip realtime ───────────────────────────────────
function updateKpi(data) {
    document.getElementById('kpi-total').textContent    = data.total;
    document.getElementById('kpi-menunggu').textContent = data.menunggu;
    document.getElementById('kpi-progress').textContent = data.onProgress;
    document.getElementById('kpi-selesai').textContent  = data.selesai;
    document.getElementById('kpi-pendapatan').textContent =
        'Rp ' + Number(data.pendapatan).toLocaleString('id-ID');
    // Update pill labels
    document.getElementById('pill-semua').textContent        = `Semua (${data.total})`;
    document.getElementById('pill-menunggu').textContent     = `Menunggu (${data.menunggu})`;
    document.getElementById('pill-on_progress').textContent  = `On Progress (${data.onProgress})`;
    document.getElementById('pill-selesai').textContent      = `Selesai (${data.selesai})`;
    document.getElementById('pill-batal').textContent        = `Batal (${data.batal})`;
}

// ── Live search filter tabel ────────────────────────────────────
function liveSearch(q) {
    q = q.toLowerCase();
    document.querySelectorAll('#tabel-jadwal tbody tr[data-search]').forEach(row => {
        row.style.display = row.dataset.search.includes(q) ? '' : 'none';
    });
}

// ── Filter status pills (klik pill → filter) ────────────────────
function filterStatus(status) {
    document.querySelectorAll('#tabel-jadwal tbody tr[data-status]').forEach(row => {
        row.style.display = (status === 'semua' || row.dataset.status === status) ? '' : 'none';
    });
}

// ── TOGGLE BAYAR ────────────────────────────────────────────────
function toggleBayar(id, btn) {
    fetch(`/jadwal/${id}/bayar`, {
        method: 'PATCH',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const lunas = data.sudah_bayar;
            btn.className = `bayar-chip ${lunas ? 'lunas' : 'belum'}`;
            btn.innerHTML = lunas
                ? '<i class="fa-solid fa-circle-check" style="font-size:11px;"></i> Lunas'
                : '<i class="fa-regular fa-circle" style="font-size:11px;"></i> Belum';
            updateKpi(data.kpi);
            showToast(lunas ? 'Ditandai lunas ✓' : 'Ditandai belum bayar');
        }
    });
}

// ── UPDATE STATUS ───────────────────────────────────────────────
let currentStatusId = null;
function openStatus(id, kode, currentStatus) {
    currentStatusId = id;
    document.getElementById('status-kode-label').textContent = `Jadwal: ${kode}`;
    document.getElementById('status-jadwal-id').value = id;
    // Mark current
    document.querySelectorAll('.status-option').forEach(o => {
        o.classList.remove('selected');
        const radio = o.querySelector('input[type=radio]');
        if (radio.value === currentStatus) { o.classList.add('selected'); radio.checked = true; }
    });
    openModal('modal-status');
}
function selectStatus(el, val) {
    document.querySelectorAll('#modal-status .status-option').forEach(o => o.classList.remove('selected'));
    el.classList.add('selected');
    el.querySelector('input').checked = true;
}
function submitStatus() {
    const id = document.getElementById('status-jadwal-id').value;
    const status = document.querySelector('#modal-status input[name=status_pick]:checked')?.value;
    if (!status) { showToast('Pilih status dulu!', 'error'); return; }

    fetch(`/jadwal/${id}/status`, {
        method: 'PATCH',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ status })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const badge = document.getElementById(`status-${id}`);
            const labels = { menunggu:'Menunggu', on_progress:'On Progress', selesai:'Selesai', batal:'Batal' };
            badge.innerHTML = `<span class="badge badge-${status}">${labels[status]}</span>`;
            const row = document.getElementById(`row-${id}`);
            if (row) row.dataset.status = status;
            updateKpi(data.kpi);
            closeModal('modal-status');
            showToast('Status berhasil diperbarui ✓');
        }
    });
}

// ── ASSIGN MEKANIK ──────────────────────────────────────────────
let currentAssignId = null;
let selectedMekanikId = null;
function openAssign(id, kode) {
    currentAssignId = id;
    document.getElementById('assign-kode-label').textContent = `Pilih mekanik untuk ${kode}`;
    document.getElementById('assign-jadwal-id').value = id;
    document.querySelectorAll('#modal-assign .status-option').forEach(o => o.classList.remove('selected'));
    selectedMekanikId = null;
    openModal('modal-assign');
}
function selectAssign(el, id) {
    document.querySelectorAll('#modal-assign .status-option').forEach(o => o.classList.remove('selected'));
    el.classList.add('selected');
    el.querySelector('input').checked = true;
    selectedMekanikId = id;
}
function submitAssign() {
    if (!selectedMekanikId) { showToast('Pilih mekanik dulu!', 'error'); return; }
    const id = document.getElementById('assign-jadwal-id').value;

    fetch(`/jadwal/${id}/assign-mekanik`, {
        method: 'PATCH',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ mekanik_id: selectedMekanikId })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const cell = document.getElementById(`mekanik-${id}`);
            const inits = data.nama_mekanik.substring(0,2).toUpperCase();
            cell.innerHTML = `<div style="display:flex;align-items:center;gap:6px;">
                <div style="width:24px;height:24px;border-radius:50%;background:var(--red);color:white;font-size:9px;font-weight:700;display:flex;align-items:center;justify-content:center;">${inits}</div>
                <span style="font-size:12px;">${data.nama_mekanik}</span>
            </div>`;
            // Update status badge juga
            const badge = document.getElementById(`status-${id}`);
            if (badge) badge.innerHTML = `<span class="badge badge-on_progress">On Progress</span>`;
            const row = document.getElementById(`row-${id}`);
            if (row) row.dataset.status = 'on_progress';
            updateKpi(data.kpi);
            closeModal('modal-assign');
            showToast(`${data.nama_mekanik} berhasil di-assign ✓`);
        }
    });
}

// ── DELETE ──────────────────────────────────────────────────────
let currentDeleteId = null;
function openDelete(id, kode, polisi) {
    currentDeleteId = id;
    document.getElementById('delete-kode').textContent = `${kode} (${polisi})`;
    document.getElementById('delete-jadwal-id').value = id;
    openModal('modal-delete');
}
function submitDelete() {
    const id = currentDeleteId;
    fetch(`/jadwal/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const row = document.getElementById(`row-${id}`);
            if (row) { row.style.opacity='0'; setTimeout(()=>row.remove(),300); }
            updateKpi(data.kpi);
            closeModal('modal-delete');
            showToast('Jadwal berhasil dihapus');
        } else {
            showToast(data.message || 'Tidak bisa dihapus!', 'error');
            closeModal('modal-delete');
        }
    });
}

// ── Kendaraan autocomplete ──────────────────────────────────────
const searchKendaraan = document.getElementById('search-kendaraan');
const resultsBox      = document.getElementById('kendaraan-results');

if (searchKendaraan) {
    searchKendaraan.addEventListener('input', function() {
        const q = this.value.trim();
        if (q.length < 2) { resultsBox.style.display='none'; return; }

        fetch(`/kendaraan/search?q=${encodeURIComponent(q)}`, {
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(data => {
            if (!data.length) {
                resultsBox.innerHTML = `<div style="padding:12px;font-size:12px;color:var(--text-muted);">Tidak ditemukan. Gunakan "Kendaraan baru" di bawah.</div>`;
            } else {
                resultsBox.innerHTML = data.map(k => `
                    <div onclick="selectKendaraan(${k.id},'${k.no_polisi}','${k.merek} ${k.jenis_motor}','${k.nama_pemilik}')"
                         style="padding:10px 14px;cursor:pointer;border-bottom:.5px solid var(--border);"
                         onmouseover="this.style.background='#fdf2f2'" onmouseout="this.style.background=''">
                        <strong style="font-size:13px;">${k.no_polisi}</strong>
                        <span style="font-size:12px;color:var(--text-muted);margin-left:8px;">${k.merek} ${k.jenis_motor}</span><br>
                        <span style="font-size:11px;color:var(--text-muted);">${k.nama_pemilik}</span>
                    </div>
                `).join('');
            }
            resultsBox.style.display = 'block';
        });
    });
}

function selectKendaraan(id, polisi, motor, pemilik) {
    document.getElementById('kendaraan_id').value = id;
    document.getElementById('search-kendaraan').value = polisi;
    resultsBox.style.display = 'none';
    document.getElementById('kendaraan-selected').style.display = 'block';
    document.getElementById('ks-polisi').textContent  = polisi;
    document.getElementById('ks-motor').textContent   = motor;
    document.getElementById('ks-pemilik').textContent = pemilik;
    searchKendaraan.style.display = 'none';
}
function clearKendaraan() {
    document.getElementById('kendaraan_id').value = '';
    document.getElementById('kendaraan-selected').style.display = 'none';
    searchKendaraan.style.display = 'block';
    searchKendaraan.value = '';
    searchKendaraan.focus();
}
function toggleNewKendaraan() {
    const box = document.getElementById('new-kendaraan-box');
    box.style.display = box.style.display === 'block' ? 'none' : 'block';
}

// ── Close results on outside click ────────────────────────────
document.addEventListener('click', e => {
    if (!e.target.closest('#search-kendaraan') && !e.target.closest('#kendaraan-results')) {
        if(resultsBox) resultsBox.style.display = 'none';
    }
});

// ── Auto-refresh KPI setiap 30 detik (hari ini) ────────────────
@if($tanggal === now()->toDateString())
setInterval(() => {
    fetch(`/jadwal/api/kpi?tanggal=${tanggal}`, { headers: { 'Accept': 'application/json' } })
        .then(r => r.json()).then(updateKpi);
}, 30000);
@endif
</script>
@endpush
