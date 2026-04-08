<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Invoice {{ $invoice->nomor_invoice }}</title>
<style>
  /* ── Reset ── */
  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    font-family: 'DejaVu Sans', sans-serif;
    font-size: 11pt;
    color: #1a1a1a;
    background: #fff;
    line-height: 1.5;
  }

  /* ── Page ── */
  .page {
    width: 210mm;
    min-height: 297mm;
    padding: 14mm 16mm 14mm 16mm;
    position: relative;
  }

  /* ══════════════════════════════════════
     HEADER
  ══════════════════════════════════════ */
  .header {
    display: table;
    width: 100%;
    border-bottom: 3px solid #C0392B;
    padding-bottom: 12px;
    margin-bottom: 16px;
  }
  .header-left  { display: table-cell; width: 55%; vertical-align: top; }
  .header-right { display: table-cell; width: 45%; vertical-align: top; text-align: right; }

  /* Logo area */
  .logo-wrap { display: table; }
  .logo-icon {
    display: table-cell;
    width: 44px; height: 44px;
    background: #C0392B;
    border-radius: 10px;
    vertical-align: middle;
    text-align: center;
    color: white;
    font-size: 22pt;
    font-weight: 700;
    line-height: 44px;
  }
  .logo-text { display: table-cell; vertical-align: middle; padding-left: 10px; }
  .logo-text .brand   { font-size: 16pt; font-weight: 700; color: #C0392B; line-height: 1; }
  .logo-text .tagline { font-size: 8pt;  color: #7f8c8d; margin-top: 2px; }

  .bengkel-alamat { margin-top: 8px; font-size: 8.5pt; color: #555; line-height: 1.6; }

  /* Invoice info kanan atas */
  .inv-title {
    font-size: 18pt;
    font-weight: 700;
    color: #C0392B;
    letter-spacing: -0.5px;
  }
  .inv-nomor {
    font-size: 10pt;
    font-weight: 700;
    color: #1a1a1a;
    margin-top: 2px;
  }
  .inv-meta { font-size: 8.5pt; color: #7f8c8d; margin-top: 6px; line-height: 1.7; }
  .inv-status {
    display: inline-block;
    margin-top: 8px;
    padding: 3px 12px;
    border-radius: 12px;
    font-size: 9pt;
    font-weight: 700;
  }
  .inv-status.lunas  { background: #eafaf1; color: #27ae60; border: 1px solid #c3e8d3; }
  .inv-status.belum  { background: #fdf2f2; color: #C0392B; border: 1px solid #f5c6c6; }

  /* ══════════════════════════════════════
     INFO PELANGGAN & KENDARAAN
  ══════════════════════════════════════ */
  .info-section {
    display: table;
    width: 100%;
    margin-bottom: 16px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    overflow: hidden;
  }
  .info-col {
    display: table-cell;
    width: 50%;
    padding: 12px 14px;
    vertical-align: top;
  }
  .info-col:first-child { border-right: 1px solid #e2e8f0; }
  .info-col-title {
    font-size: 7.5pt;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #C0392B;
    margin-bottom: 8px;
    padding-bottom: 5px;
    border-bottom: 1px solid #f5c6c6;
  }
  .info-row { display: table; width: 100%; margin-bottom: 4px; }
  .info-key {
    display: table-cell;
    width: 38%;
    font-size: 8.5pt;
    color: #7f8c8d;
    vertical-align: top;
  }
  .info-val {
    display: table-cell;
    font-size: 8.5pt;
    font-weight: 600;
    color: #1a1a1a;
    vertical-align: top;
  }

  /* ══════════════════════════════════════
     TABEL LAYANAN
  ══════════════════════════════════════ */
  .section-title {
    font-size: 9pt;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #1a1a1a;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .section-title::after {
    content: '';
    flex: 1;
    height: 1px;
    background: #e2e8f0;
    display: inline-block;
    margin-left: 8px;
    vertical-align: middle;
  }

  table.layanan {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 0;
  }
  table.layanan thead tr {
    background: #C0392B;
    color: white;
  }
  table.layanan thead th {
    padding: 8px 10px;
    font-size: 8.5pt;
    font-weight: 700;
    text-align: left;
    border: none;
  }
  table.layanan thead th.right { text-align: right; }
  table.layanan thead th.center{ text-align: center; }

  table.layanan tbody tr { border-bottom: 0.5px solid #f0f0f0; }
  table.layanan tbody tr:nth-child(even) { background: #fafafa; }
  table.layanan tbody td {
    padding: 9px 10px;
    font-size: 9pt;
    vertical-align: top;
    border: none;
  }
  table.layanan tbody td.right  { text-align: right; }
  table.layanan tbody td.center { text-align: center; }
  table.layanan tbody td.muted  { color: #7f8c8d; font-size: 8.5pt; }

  /* Tfoot total */
  .tfoot-row { display: table; width: 100%; margin-top: 0; }
  .tfoot-table { width: 100%; border-collapse: collapse; }
  .tfoot-table tr td { padding: 5px 10px; font-size: 9pt; }
  .tfoot-table .lbl  { color: #7f8c8d; }
  .tfoot-table .val  { text-align: right; font-weight: 600; }
  .tfoot-total {
    background: #1a1a1a;
    color: white;
  }
  .tfoot-total td { padding: 10px; }
  .tfoot-total .lbl { color: #ccc; font-size: 9.5pt; }
  .tfoot-total .val { font-size: 12pt; font-weight: 700; color: white; text-align: right; }

  /* ══════════════════════════════════════
     KELUHAN
  ══════════════════════════════════════ */
  .keluhan-box {
    background: #fafafa;
    border: 1px solid #e2e8f0;
    border-left: 3px solid #C0392B;
    border-radius: 0 6px 6px 0;
    padding: 10px 12px;
    margin-bottom: 16px;
    font-size: 9pt;
    color: #555;
    line-height: 1.6;
  }
  .keluhan-box strong { color: #1a1a1a; font-size: 8.5pt; display: block; margin-bottom: 3px; }

  /* ══════════════════════════════════════
     TANDA TANGAN
  ══════════════════════════════════════ */
  .ttd-section {
    display: table;
    width: 100%;
    margin-top: 28px;
    border-top: 1px dashed #e2e8f0;
    padding-top: 20px;
  }
  .ttd-col {
    display: table-cell;
    width: 50%;
    text-align: center;
    vertical-align: top;
    padding: 0 16px;
  }
  .ttd-label  { font-size: 8.5pt; color: #7f8c8d; margin-bottom: 4px; }
  .ttd-nama   { font-size: 9pt; font-weight: 700; color: #1a1a1a; }
  .ttd-title  { font-size: 8pt;  color: #aaa; margin-top: 1px; }
  .ttd-box {
    height: 56px;
    border-bottom: 1.5px solid #1a1a1a;
    margin: 6px 20px 6px 20px;
    position: relative;
  }
  .ttd-box .ttd-hint {
    position: absolute;
    bottom: 4px;
    left: 0; right: 0;
    text-align: center;
    font-size: 7.5pt;
    color: #ccc;
    font-style: italic;
  }

  /* ══════════════════════════════════════
     CATATAN KAKI
  ══════════════════════════════════════ */
  .footer-note {
    margin-top: 20px;
    padding-top: 12px;
    border-top: 1px solid #f0f0f0;
    display: table;
    width: 100%;
  }
  .footer-left  { display: table-cell; vertical-align: bottom; font-size: 7.5pt; color: #bbb; }
  .footer-right { display: table-cell; text-align: right; vertical-align: bottom; }
  .footer-right .page-num { font-size: 7.5pt; color: #bbb; }

  /* ── Strip bawah merah ── */
  .bottom-strip {
    position: fixed;
    bottom: 0; left: 0; right: 0;
    height: 6px;
    background: #C0392B;
  }

  /* ── Watermark LUNAS ── */
  .watermark {
    position: fixed;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%) rotate(-35deg);
    font-size: 68pt;
    font-weight: 900;
    color: rgba(39, 174, 96, 0.08);
    letter-spacing: 4px;
    z-index: 0;
    pointer-events: none;
  }
</style>
</head>
<body>

@if($invoice->sudah_bayar)
<div class="watermark">LUNAS</div>
@endif

<div class="page">

  {{-- ══ HEADER ══ --}}
  <div class="header">
    <div class="header-left">
      <div class="logo-wrap">
        <div class="logo-icon">B</div>
        <div class="logo-text">
          <div class="brand">{{ $namaBengkel }}</div>
          <div class="tagline">Bengkel Motor Terpercaya</div>
        </div>
      </div>
      <div class="bengkel-alamat">
        {{ $alamat }}<br>
        Telp: {{ $noTelp }}
      </div>
    </div>
    <div class="header-right">
      <div class="inv-title">INVOICE</div>
      <div class="inv-nomor">{{ $invoice->nomor_invoice }}</div>
      <div class="inv-meta">
        Tanggal: <strong>{{ \Carbon\Carbon::parse($invoice->tanggal_invoice)->translatedFormat('d F Y') }}</strong><br>
        Waktu: <strong>{{ \Carbon\Carbon::parse($invoice->created_at)->format('H:i') }} WIB</strong><br>
        Dibuat oleh: <strong>{{ $invoice->nama_admin }}</strong>
      </div>
      <div>
        @if($invoice->sudah_bayar)
          <span class="inv-status lunas">&#10003; LUNAS</span>
        @else
          <span class="inv-status belum">BELUM DIBAYAR</span>
        @endif
      </div>
    </div>
  </div>

  {{-- ══ INFO PELANGGAN & KENDARAAN ══ --}}
  <div class="info-section">
    <div class="info-col">
      <div class="info-col-title">Data Pelanggan</div>
      <div class="info-row">
        <div class="info-key">Nama</div>
        <div class="info-val">{{ $invoice->nama_pemilik }}</div>
      </div>
      <div class="info-row">
        <div class="info-key">No. HP</div>
        <div class="info-val">{{ $invoice->no_hp_pemilik }}</div>
      </div>
      <div class="info-row">
        <div class="info-key">Kode Servis</div>
        <div class="info-val">{{ $invoice->kode_servis }}</div>
      </div>
      <div class="info-row">
        <div class="info-key">Tanggal Masuk</div>
        <div class="info-val">{{ \Carbon\Carbon::parse($invoice->tanggal_masuk)->translatedFormat('d F Y') }}</div>
      </div>
    </div>
    <div class="info-col">
      <div class="info-col-title">Data Kendaraan</div>
      <div class="info-row">
        <div class="info-key">No. Polisi</div>
        <div class="info-val" style="font-size:10pt;color:#C0392B;font-weight:700;">{{ $invoice->no_polisi }}</div>
      </div>
      <div class="info-row">
        <div class="info-key">Jenis Motor</div>
        <div class="info-val">{{ $invoice->merek }} {{ $invoice->jenis_motor }}</div>
      </div>
      @if($invoice->tahun)
      <div class="info-row">
        <div class="info-key">Tahun</div>
        <div class="info-val">{{ $invoice->tahun }}</div>
      </div>
      @endif
      @if($invoice->warna)
      <div class="info-row">
        <div class="info-key">Warna</div>
        <div class="info-val">{{ $invoice->warna }}</div>
      </div>
      @endif
      @if($invoice->nama_mekanik)
      <div class="info-row">
        <div class="info-key">Mekanik</div>
        <div class="info-val">{{ $invoice->nama_mekanik }}</div>
      </div>
      @endif
    </div>
  </div>

  {{-- ══ KELUHAN ══ --}}
  <div class="keluhan-box">
    <strong>Keluhan / Keterangan Servis:</strong>
    {{ $invoice->keluhan }}
  </div>

  {{-- ══ TABEL LAYANAN ══ --}}
  <div style="margin-bottom:0;">
    <table class="layanan">
      <thead>
        <tr>
          <th style="width:4%;">#</th>
          <th style="width:36%;">Layanan / Keterangan</th>
          <th style="width:22%;">Keterangan Tambahan</th>
          <th class="center" style="width:8%;">Qty</th>
          <th class="right"  style="width:14%;">Harga Satuan</th>
          <th class="right"  style="width:16%;">Jumlah</th>
        </tr>
      </thead>
      <tbody>
        @forelse($detailLayanan as $i => $row)
        <tr>
          <td class="muted">{{ $i+1 }}</td>
          <td><strong>{{ $row['layanan'] }}</strong></td>
          <td class="muted">{{ $row['keterangan'] ?? '-' }}</td>
          <td class="center">{{ $row['qty'] }}</td>
          <td class="right">Rp {{ number_format($row['harga'], 0, ',', '.') }}</td>
          <td class="right"><strong>Rp {{ number_format($row['jumlah'], 0, ',', '.') }}</strong></td>
        </tr>
        @empty
        <tr>
          <td colspan="6" style="text-align:center;color:#bbb;padding:20px;">Tidak ada data layanan</td>
        </tr>
        @endforelse
      </tbody>
    </table>

    {{-- Total ──────────────────────────── --}}
    <table class="tfoot-table" style="margin-top:0;">
      <tr style="border-top:1px solid #eee;">
        <td style="width:72%;" class="lbl" style="text-align:right;">Subtotal</td>
        <td class="val">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</td>
      </tr>
      @if($invoice->diskon > 0)
      <tr>
        <td class="lbl" style="text-align:right;">Diskon</td>
        <td class="val" style="color:#27ae60;">- Rp {{ number_format($invoice->diskon, 0, ',', '.') }}</td>
      </tr>
      @endif
      <tr class="tfoot-total">
        <td class="lbl" style="text-align:right;font-size:10pt;font-weight:700;color:white;padding:10px;">
          TOTAL PEMBAYARAN
        </td>
        <td class="val" style="padding:10px;">
          Rp {{ number_format($invoice->total, 0, ',', '.') }}
        </td>
      </tr>
    </table>
  </div>

  {{-- ══ TANDA TANGAN ══ --}}
  <div class="ttd-section">
    <div class="ttd-col">
      <div class="ttd-label">Tanda Tangan Pelanggan</div>
      <div class="ttd-box">
        <div class="ttd-hint">( tanda tangan )</div>
      </div>
      <div class="ttd-nama">{{ $invoice->nama_pemilik }}</div>
      <div class="ttd-title">Pelanggan</div>
    </div>
    <div class="ttd-col">
      <div class="ttd-label">Tanda Tangan Admin</div>
      <div class="ttd-box">
        <div class="ttd-hint">( tanda tangan )</div>
      </div>
      <div class="ttd-nama">{{ $invoice->nama_admin }}</div>
      <div class="ttd-title">Admin / Pemilik Bengkel</div>
    </div>
  </div>

  {{-- ══ FOOTER ══ --}}
  <div class="footer-note">
    <div class="footer-left">
      Dicetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB &bull;
      {{ $namaBengkel }} &bull; {{ $noTelp }}<br>
      <em>Simpan invoice ini sebagai bukti pembayaran yang sah.</em>
    </div>
    <div class="footer-right">
      <div class="page-num">{{ $invoice->nomor_invoice }}</div>
    </div>
  </div>

</div>{{-- .page --}}

<div class="bottom-strip"></div>

</body>
</html>
