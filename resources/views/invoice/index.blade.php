@extends('layouts.app')
@section('title', 'Daftar Invoice')
@section('page-title', 'Invoice')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="bc-sep">&rsaquo;</span>
    Keuangan<span class="bc-sep">&rsaquo;</span>
    <span class="bc-active">Invoice Pelanggan</span>
@endsection

@section('content')

{{-- KPI Invoice --}}
<div class="kpi-grid mb-16">
    <div class="card kpi-card">
        <div class="kpi-icon red">
            <svg viewBox="0 0 24 24" fill="none" stroke="#C0392B" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
        </div>
        <div>
            <div class="kpi-label">Total Invoice Bulan Ini</div>
            <div class="kpi-value">{{ $totalInvoice }}</div>
        </div>
    </div>
    <div class="card kpi-card">
        <div class="kpi-icon green">
            <svg viewBox="0 0 24 24" fill="none" stroke="#27ae60" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <div>
            <div class="kpi-label">Total Nilai Invoice</div>
            <div class="kpi-value" style="font-size:17px;">Rp {{ number_format($totalNilai,0,',','.') }}</div>
        </div>
    </div>
    <div class="card kpi-card">
        <div class="kpi-icon green">
            <svg viewBox="0 0 24 24" fill="none" stroke="#27ae60" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <div>
            <div class="kpi-label">Sudah Lunas</div>
            <div class="kpi-value" style="color:var(--success);">{{ $totalLunas }}</div>
            <div class="kpi-sub">{{ $totalInvoice > 0 ? round(($totalLunas/$totalInvoice)*100) : 0 }}% dari total</div>
        </div>
    </div>
    <div class="card kpi-card">
        <div class="kpi-icon amber">
            <svg viewBox="0 0 24 24" fill="none" stroke="#e67e22" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
            <div class="kpi-label">Belum Dibayar</div>
            <div class="kpi-value" style="color:var(--warning);">{{ $totalBelum }}</div>
            <div class="kpi-sub">perlu penagihan</div>
        </div>
    </div>
</div>

{{-- Filter toolbar --}}
<div class="card mb-16" style="padding:12px 18px;">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
        <form method="GET" action="{{ route('invoice.index') }}" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
            <input type="month" name="bulan" value="{{ $bulan }}" class="form-control" style="width:160px;padding:7px 10px;" onchange="this.form.submit()">
            <div style="position:relative;">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari no. invoice / polisi / pemilik..."
                       class="form-control" style="width:260px;padding-left:32px;">
                <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:12px;"></i>
            </div>
            <button type="submit" class="btn btn-outline btn-sm">Cari</button>
        </form>
        <a href="{{ route('laporan.bulanan', ['bulan' => $bulan]) }}" class="btn btn-outline btn-sm">
            <i class="fa-solid fa-chart-line"></i> Laporan Bulanan
        </a>
    </div>
</div>

{{-- Tabel invoice --}}
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Daftar Invoice</div>
            <div class="card-subtitle">{{ $invoices->total() }} total invoice</div>
        </div>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No. Invoice</th>
                    <th>Tanggal</th>
                    <th>No. Polisi</th>
                    <th>Motor</th>
                    <th>Pemilik</th>
                    <th>Jenis Servis</th>
                    <th style="text-align:right;">Total</th>
                    <th style="text-align:center;">Status Bayar</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                <tr>
                    <td style="font-weight:700;font-size:12px;color:var(--red);">{{ $inv->nomor_invoice }}</td>
                    <td style="font-size:12px;">{{ \Carbon\Carbon::parse($inv->tanggal_invoice)->format('d/m/Y') }}</td>
                    <td><strong>{{ $inv->no_polisi }}</strong></td>
                    <td style="font-size:12px;">{{ $inv->merek }} {{ $inv->jenis_motor }}</td>
                    <td style="font-size:13px;">{{ $inv->nama_pemilik }}</td>
                    <td>
                        @php $jLabel=['servis_rutin'=>'Servis Rutin','ganti_part'=>'Ganti Part','servis_besar'=>'Servis Besar','tune_up'=>'Tune Up','lainnya'=>'Lainnya']; @endphp
                        <span style="font-size:11px;padding:2px 8px;border-radius:8px;background:var(--gray-bg);color:var(--text-muted);font-weight:600;">
                            {{ $jLabel[$inv->jenis_servis] ?? '-' }}
                        </span>
                    </td>
                    <td style="text-align:right;font-size:13px;font-weight:700;color:var(--red);">Rp {{ number_format($inv->total,0,',','.') }}</td>
                    <td style="text-align:center;">
                        @if($inv->sudah_bayar)
                            <span style="background:#eafaf1;color:var(--success);padding:3px 10px;border-radius:8px;font-size:11px;font-weight:700;">&#10003; Lunas</span>
                        @else
                            <span style="background:var(--red-pale);color:var(--red);padding:3px 10px;border-radius:8px;font-size:11px;font-weight:700;">Belum</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:4px;justify-content:center;">
                            <a href="{{ route('invoice.show', $inv->id) }}" class="btn btn-sm btn-edit" title="Lihat" style="padding:5px 8px;"><i class="fa-solid fa-eye"></i></a>
                            <a href="{{ route('invoice.download', $inv->id) }}" class="btn btn-sm btn-update" title="Download PDF" style="padding:5px 8px;"><i class="fa-solid fa-download"></i></a>
                            <a href="{{ route('invoice.print', $inv->id) }}" target="_blank" class="btn btn-sm btn-outline" title="Cetak" style="padding:5px 8px;"><i class="fa-solid fa-print"></i></a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align:center;padding:40px;color:var(--text-muted);">
                        <i class="fa-solid fa-file-invoice" style="font-size:36px;opacity:.2;display:block;margin-bottom:10px;"></i>
                        Belum ada invoice bulan ini
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($invoices->hasPages())
    <div style="padding:14px 16px;border-top:.5px solid var(--border);">
        {{ $invoices->links() }}
    </div>
    @endif
</div>

@endsection
