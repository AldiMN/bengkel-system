@extends('layouts.app')
@section('title', 'Invoice ' . $invoice->nomor_invoice)
@section('page-title', 'Invoice')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="bc-sep">&rsaquo;</span>
    <a href="{{ route('invoice.index') }}">Invoice</a><span class="bc-sep">&rsaquo;</span>
    <span class="bc-active">{{ $invoice->nomor_invoice }}</span>
@endsection

@section('content')
<div style="max-width:900px;margin:0 auto;">

{{-- Toolbar --}}
<div class="card mb-16 no-print" style="padding:12px 18px;">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
        <div style="display:flex;align-items:center;gap:10px;">
            <a href="{{ route('invoice.index') }}" class="btn btn-outline btn-sm">
                <i class="fa-solid fa-arrow-left"></i> Daftar Invoice
            </a>
            <span class="badge badge-{{ $invoice->status ?? 'menunggu' }}" style="font-size:12px;">
                {{ $invoice->sudah_bayar ? 'LUNAS' : 'BELUM BAYAR' }}
            </span>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <form method="POST" action="{{ route('invoice.lunas', $invoice->id) }}" style="display:inline;">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-sm"
                    style="background:{{ $invoice->sudah_bayar ? 'var(--red-pale)' : '#eafaf1' }};color:{{ $invoice->sudah_bayar ? 'var(--red)' : 'var(--success)' }};border-color:{{ $invoice->sudah_bayar ? '#f5c6c6' : '#c3e8d3' }};">
                    @if($invoice->sudah_bayar)
                        <i class="fa-solid fa-rotate-left"></i> Batal Lunas
                    @else
                        <i class="fa-solid fa-circle-check"></i> Tandai Lunas
                    @endif
                </button>
            </form>
            <a href="{{ route('invoice.print', $invoice->id) }}" target="_blank"
               class="btn btn-outline btn-sm">
                <i class="fa-solid fa-print"></i> Cetak PDF
            </a>
            <a href="{{ route('invoice.download', $invoice->id) }}"
               class="btn btn-primary btn-sm">
                <i class="fa-solid fa-download"></i> Download PDF
            </a>
        </div>
    </div>
</div>

{{-- ══ PREVIEW INVOICE (mirip PDF) ══ --}}
<div class="card" style="padding:32px 36px;border:2px solid var(--border);">

    {{-- Header --}}
    <div style="display:flex;justify-content:space-between;align-items:flex-start;padding-bottom:16px;border-bottom:3px solid var(--red);margin-bottom:20px;">
        <div>
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                <div style="width:44px;height:44px;background:var(--red);border-radius:10px;display:flex;align-items:center;justify-content:center;color:white;font-size:20px;font-weight:700;flex-shrink:0;">B</div>
                <div>
                    <div style="font-size:17px;font-weight:700;color:var(--red);">{{ $namaBengkel }}</div>
                    <div style="font-size:11px;color:var(--text-muted);">Bengkel Motor Terpercaya</div>
                </div>
            </div>
            <div style="font-size:12px;color:var(--text-muted);line-height:1.7;">
                {{ $alamat }}<br>Telp: {{ $noTelp }}
            </div>
        </div>
        <div style="text-align:right;">
            <div style="font-size:26px;font-weight:700;color:var(--red);letter-spacing:-1px;">INVOICE</div>
            <div style="font-size:14px;font-weight:700;margin-top:2px;">{{ $invoice->nomor_invoice }}</div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:6px;line-height:1.7;">
                Tanggal: <strong>{{ \Carbon\Carbon::parse($invoice->tanggal_invoice)->translatedFormat('d F Y') }}</strong><br>
                Waktu: <strong>{{ \Carbon\Carbon::parse($invoice->created_at)->format('H:i') }} WIB</strong><br>
                Oleh: <strong>{{ $invoice->nama_admin }}</strong>
            </div>
            <div style="margin-top:8px;">
                @if($invoice->sudah_bayar)
                    <span style="background:#eafaf1;color:var(--success);padding:4px 14px;border-radius:12px;font-size:12px;font-weight:700;border:1px solid #c3e8d3;">&#10003; LUNAS</span>
                @else
                    <span style="background:var(--red-pale);color:var(--red);padding:4px 14px;border-radius:12px;font-size:12px;font-weight:700;border:1px solid #f5c6c6;">BELUM BAYAR</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Info Pelanggan & Kendaraan --}}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0;border:1px solid var(--border);border-radius:8px;overflow:hidden;margin-bottom:16px;">
        <div style="padding:14px 16px;border-right:1px solid var(--border);">
            <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--red);margin-bottom:10px;padding-bottom:6px;border-bottom:1px solid #f5c6c6;">Data Pelanggan</div>
            @foreach([['Nama',$invoice->nama_pemilik],['No. HP',$invoice->no_hp_pemilik],['Kode Servis',$invoice->kode_servis],['Tgl Masuk',\Carbon\Carbon::parse($invoice->tanggal_masuk)->translatedFormat('d F Y')]] as [$k,$v])
            <div style="display:flex;margin-bottom:5px;font-size:12px;">
                <span style="width:90px;color:var(--text-muted);">{{ $k }}</span>
                <span style="font-weight:600;">{{ $v }}</span>
            </div>
            @endforeach
        </div>
        <div style="padding:14px 16px;">
            <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--red);margin-bottom:10px;padding-bottom:6px;border-bottom:1px solid #f5c6c6;">Data Kendaraan</div>
            @foreach([['No. Polisi',$invoice->no_polisi],['Motor',$invoice->merek.' '.$invoice->jenis_motor],['Mekanik',$invoice->nama_mekanik ?? '—']] as [$k,$v])
            <div style="display:flex;margin-bottom:5px;font-size:12px;">
                <span style="width:90px;color:var(--text-muted);">{{ $k }}</span>
                <span style="font-weight:600;{{ $k==='No. Polisi' ? 'color:var(--red);font-size:14px;' : '' }}">{{ $v }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Keluhan --}}
    <div style="background:var(--gray-bg);border-left:3px solid var(--red);padding:10px 14px;border-radius:0 8px 8px 0;margin-bottom:16px;font-size:12px;color:var(--text-muted);">
        <strong style="color:var(--black);">Keluhan:</strong> {{ $invoice->keluhan }}
    </div>

    {{-- Tabel layanan --}}
    <table style="width:100%;border-collapse:collapse;margin-bottom:0;">
        <thead>
            <tr style="background:var(--red);color:white;">
                <th style="padding:9px 12px;font-size:11px;text-align:left;width:4%;">#</th>
                <th style="padding:9px 12px;font-size:11px;text-align:left;">Layanan / Item</th>
                <th style="padding:9px 12px;font-size:11px;text-align:left;width:22%;">Keterangan</th>
                <th style="padding:9px 12px;font-size:11px;text-align:center;width:7%;">Qty</th>
                <th style="padding:9px 12px;font-size:11px;text-align:right;width:15%;">Harga Satuan</th>
                <th style="padding:9px 12px;font-size:11px;text-align:right;width:16%;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($detailLayanan as $i => $row)
            <tr style="{{ $i%2===1 ? 'background:#fafafa;' : '' }}border-bottom:.5px solid var(--border);">
                <td style="padding:10px 12px;font-size:12px;color:var(--text-muted);">{{ $i+1 }}</td>
                <td style="padding:10px 12px;font-size:13px;font-weight:600;">{{ $row['layanan'] }}</td>
                <td style="padding:10px 12px;font-size:12px;color:var(--text-muted);">{{ $row['keterangan'] ?: '-' }}</td>
                <td style="padding:10px 12px;font-size:13px;text-align:center;">{{ $row['qty'] }}</td>
                <td style="padding:10px 12px;font-size:13px;text-align:right;">Rp {{ number_format($row['harga'],0,',','.') }}</td>
                <td style="padding:10px 12px;font-size:13px;text-align:right;font-weight:700;">Rp {{ number_format($row['jumlah'],0,',','.') }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;padding:20px;color:var(--text-muted);">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- Totals --}}
    <div style="display:flex;justify-content:flex-end;margin-top:0;border-top:1px solid var(--border);">
        <div style="min-width:300px;">
            <div style="display:flex;justify-content:space-between;padding:8px 12px;font-size:13px;">
                <span style="color:var(--text-muted);">Subtotal</span>
                <span style="font-weight:600;">Rp {{ number_format($invoice->subtotal,0,',','.') }}</span>
            </div>
            @if($invoice->diskon > 0)
            <div style="display:flex;justify-content:space-between;padding:8px 12px;font-size:13px;">
                <span style="color:var(--success);">Diskon</span>
                <span style="color:var(--success);font-weight:600;">- Rp {{ number_format($invoice->diskon,0,',','.') }}</span>
            </div>
            @endif
            <div style="display:flex;justify-content:space-between;padding:12px;background:#1a1a1a;border-radius:0 0 8px 8px;">
                <span style="color:#ccc;font-size:12px;font-weight:600;">TOTAL PEMBAYARAN</span>
                <span style="color:white;font-size:16px;font-weight:700;">Rp {{ number_format($invoice->total,0,',','.') }}</span>
            </div>
        </div>
    </div>

    {{-- Tanda tangan --}}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px;margin-top:32px;padding-top:20px;border-top:1px dashed var(--border);">
        @foreach([['Tanda Tangan Pelanggan',$invoice->nama_pemilik,'Pelanggan'],['Tanda Tangan Admin',$invoice->nama_admin,'Admin / Pemilik Bengkel']] as [$label,$nama,$jabatan])
        <div style="text-align:center;">
            <div style="font-size:11px;color:var(--text-muted);margin-bottom:6px;">{{ $label }}</div>
            <div style="height:60px;border-bottom:1.5px solid var(--black);margin:0 24px;position:relative;">
                <div style="position:absolute;bottom:4px;left:0;right:0;text-align:center;font-size:10px;color:#ddd;font-style:italic;">( tanda tangan )</div>
            </div>
            <div style="font-size:13px;font-weight:700;margin-top:6px;">{{ $nama }}</div>
            <div style="font-size:11px;color:var(--text-muted);">{{ $jabatan }}</div>
        </div>
        @endforeach
    </div>

    {{-- Footer --}}
    <div style="margin-top:20px;padding-top:12px;border-top:.5px solid var(--border);display:flex;justify-content:space-between;font-size:11px;color:#bbb;">
        <span>Dicetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB &bull; {{ $namaBengkel }}</span>
        <span>{{ $invoice->nomor_invoice }}</span>
    </div>

</div>{{-- .card --}}
</div>
@endsection
