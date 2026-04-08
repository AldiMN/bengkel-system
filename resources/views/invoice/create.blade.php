@extends('layouts.app')
@section('title', 'Buat Invoice')
@section('page-title', 'Buat Invoice')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="bc-sep">&rsaquo;</span>
    <a href="{{ route('invoice.index') }}">Invoice</a><span class="bc-sep">&rsaquo;</span>
    <span class="bc-active">Buat Baru</span>
@endsection

@push('styles')
<style>
.inv-form-header {
    background: linear-gradient(135deg, #C0392B 0%, #922B21 100%);
    border-radius: 12px; padding: 20px 24px; margin-bottom: 16px;
    color: white;
}
.inv-form-header h2 { font-size: 18px; font-weight: 700; margin-bottom: 2px; }
.inv-form-header p  { font-size: 13px; opacity: .8; }

.layanan-row {
    display: grid;
    grid-template-columns: 1fr 220px 90px 130px 120px 36px;
    gap: 8px; align-items: start; margin-bottom: 8px;
}
.layanan-header {
    display: grid;
    grid-template-columns: 1fr 220px 90px 130px 120px 36px;
    gap: 8px; margin-bottom: 6px;
}
.layanan-header div {
    font-size: 11px; font-weight: 600; color: var(--text-muted);
    text-transform: uppercase; letter-spacing: .3px;
}
.layanan-header .right { text-align: right; }

.row-jumlah {
    text-align: right; padding: 9px 12px;
    background: var(--gray-bg); border-radius: 6px;
    font-size: 13px; font-weight: 700; color: var(--red);
    min-height: 38px; display: flex; align-items: center; justify-content: flex-end;
}
.btn-del-row {
    width: 36px; height: 36px; border-radius: 6px;
    background: var(--red-pale); color: var(--red);
    border: 1px solid #f5c6c6; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: background .15s;
}
.btn-del-row:hover { background: #fbe8e8; }

.total-box {
    background: #1a1a1a; color: white; border-radius: 10px;
    padding: 16px 20px;
}
.total-box .lbl { font-size: 12px; opacity: .7; margin-bottom: 4px; }
.total-box .val { font-size: 24px; font-weight: 700; }

@media (max-width: 900px) {
    .layanan-row, .layanan-header {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush

@section('content')
<div style="max-width:900px;margin:0 auto;">

{{-- Header --}}
<div class="inv-form-header">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;">
        <div>
            <h2><i class="fa-solid fa-file-invoice" style="margin-right:8px;"></i>Buat Invoice Baru</h2>
            <p>Jadwal: {{ $jadwal->kode_servis }} &bull; {{ $jadwal->no_polisi }} &bull; {{ $jadwal->nama_pemilik }}</p>
        </div>
        <div style="text-align:right;font-size:13px;opacity:.85;">
            {{ now()->translatedFormat('d F Y, H:i') }} WIB
        </div>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger mb-16">
    <i class="fa-solid fa-circle-exclamation"></i>
    <div>@foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach</div>
</div>
@endif

<form method="POST" action="{{ route('invoice.store') }}" id="form-invoice">
@csrf
<input type="hidden" name="jadwal_servis_id" value="{{ $jadwal->id }}">
<input type="hidden" name="kendaraan_id"     value="{{ $jadwal->kendaraan_id }}">

<div class="grid-2" style="gap:16px;margin-bottom:16px;">

    {{-- Info invoice --}}
    <div class="card">
        <div class="card-header"><div class="card-title"><i class="fa-solid fa-hashtag" style="color:var(--red);margin-right:6px;"></i>Info Invoice</div></div>
        <div class="form-group">
            <label class="form-label">Nomor Invoice</label>
            <input type="text" name="nomor_invoice" class="form-control"
                   value="{{ $noInvoice }}" required readonly
                   style="background:var(--gray-bg);font-weight:700;color:var(--red);">
        </div>
        <div class="form-group">
            <label class="form-label">Tanggal Invoice</label>
            <input type="date" name="tanggal_invoice" class="form-control"
                   value="{{ now()->toDateString() }}" required>
        </div>
        <div class="form-group" style="margin-bottom:0;">
            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                <input type="checkbox" name="sudah_bayar" value="1"
                       style="accent-color:var(--red);width:16px;height:16px;">
                <span style="font-size:13px;font-weight:600;">Tandai Sudah Lunas saat dibuat</span>
            </label>
        </div>
    </div>

    {{-- Info kendaraan --}}
    <div class="card">
        <div class="card-header"><div class="card-title"><i class="fa-solid fa-motorcycle" style="color:var(--red);margin-right:6px;"></i>Data Servis</div></div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:13px;">
            <div>
                <div style="font-size:10px;color:var(--text-muted);text-transform:uppercase;margin-bottom:3px;">No. Polisi</div>
                <div style="font-weight:700;color:var(--red);font-size:15px;">{{ $jadwal->no_polisi }}</div>
            </div>
            <div>
                <div style="font-size:10px;color:var(--text-muted);text-transform:uppercase;margin-bottom:3px;">Motor</div>
                <div style="font-weight:600;">{{ $jadwal->merek }} {{ $jadwal->jenis_motor }}</div>
            </div>
            <div>
                <div style="font-size:10px;color:var(--text-muted);text-transform:uppercase;margin-bottom:3px;">Pemilik</div>
                <div style="font-weight:600;">{{ $jadwal->nama_pemilik }}</div>
            </div>
            <div>
                <div style="font-size:10px;color:var(--text-muted);text-transform:uppercase;margin-bottom:3px;">Mekanik</div>
                <div style="font-weight:600;">{{ $jadwal->nama_mekanik ?? '—' }}</div>
            </div>
        </div>
        <div style="margin-top:12px;padding:10px;background:var(--gray-bg);border-radius:8px;font-size:12px;color:var(--text-muted);">
            <strong style="color:var(--black);">Keluhan:</strong> {{ $jadwal->keluhan }}
        </div>
    </div>
</div>

{{-- ══ TABEL LAYANAN DINAMIS ══ --}}
<div class="card" style="margin-bottom:16px;">
    <div class="card-header">
        <div>
            <div class="card-title"><i class="fa-solid fa-list-check" style="color:var(--red);margin-right:6px;"></i>Detail Layanan & Biaya</div>
            <div class="card-subtitle">Klik "+ Tambah Baris" untuk menambah item layanan</div>
        </div>
        <button type="button" onclick="tambahBaris()" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-plus"></i> Tambah Baris
        </button>
    </div>

    {{-- Header kolom --}}
    <div class="layanan-header">
        <div>Layanan / Nama Item</div>
        <div>Keterangan</div>
        <div style="text-align:center;">Qty</div>
        <div style="text-align:right;">Harga Satuan (Rp)</div>
        <div style="text-align:right;">Jumlah</div>
        <div></div>
    </div>

    <div id="layanan-container"></div>

    {{-- Subtotal / Diskon / Total --}}
    <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border);">
        <div style="display:grid;grid-template-columns:1fr 360px;gap:16px;align-items:end;">
            <div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Diskon (Rp)</label>
                    <input type="number" name="diskon" id="inp-diskon" class="form-control"
                           style="max-width:200px;" placeholder="0" min="0" step="1000"
                           oninput="hitungTotal()">
                </div>
            </div>
            <div>
                <div style="background:var(--gray-bg);border-radius:8px;padding:12px 14px;margin-bottom:8px;">
                    <div style="display:flex;justify-content:space-between;font-size:13px;">
                        <span style="color:var(--text-muted);">Subtotal</span>
                        <span id="show-subtotal" style="font-weight:600;">Rp 0</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:13px;margin-top:4px;" id="row-diskon" style="display:none;">
                        <span style="color:var(--success);">Diskon</span>
                        <span id="show-diskon" style="color:var(--success);font-weight:600;">- Rp 0</span>
                    </div>
                </div>
                <div class="total-box">
                    <div class="lbl">TOTAL PEMBAYARAN</div>
                    <div class="val" id="show-total">Rp 0</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tombol aksi --}}
<div style="display:flex;justify-content:flex-end;gap:10px;">
    <a href="{{ route('jadwal.index') }}" class="btn btn-outline">
        <i class="fa-solid fa-arrow-left"></i> Batal
    </a>
    <button type="submit" class="btn btn-primary" style="padding:10px 28px;">
        <i class="fa-solid fa-file-invoice"></i> Buat Invoice & Simpan
    </button>
</div>

</form>
</div>
@endsection

@push('scripts')
<script>
let rowCount = 0;
const defaultRows = [
    { nama: 'Biaya Jasa Servis', ket: '', qty: 1, harga: {{ $jadwal->biaya_jasa ?? 0 }} },
    { nama: 'Biaya Sparepart',   ket: '', qty: 1, harga: {{ $jadwal->biaya_part ?? 0 }} },
];

function tambahBaris(nama='', ket='', qty=1, harga=0) {
    const i = rowCount++;
    const div = document.createElement('div');
    div.className = 'layanan-row';
    div.id = `baris-${i}`;
    div.innerHTML = `
        <input type="text" name="layanan[${i}][nama]" class="form-control"
               placeholder="Nama layanan / item..." value="${nama}" required>
        <input type="text" name="layanan[${i}][keterangan]" class="form-control"
               placeholder="Keterangan (opsional)" value="${ket}">
        <input type="number" name="layanan[${i}][qty]" class="form-control"
               placeholder="1" min="1" value="${qty}" style="text-align:center;"
               oninput="hitungRow(${i})">
        <input type="number" name="layanan[${i}][harga]" class="form-control"
               placeholder="0" min="0" step="1000" value="${harga}"
               oninput="hitungRow(${i})">
        <div class="row-jumlah" id="jumlah-${i}">
            Rp ${(qty*harga).toLocaleString('id-ID')}
        </div>
        <button type="button" class="btn-del-row" onclick="hapusBaris(${i})">
            <i class="fa-solid fa-xmark" style="font-size:13px;"></i>
        </button>
    `;
    document.getElementById('layanan-container').appendChild(div);
    hitungTotal();
}

function hapusBaris(i) {
    const el = document.getElementById(`baris-${i}`);
    if (el) el.remove();
    hitungTotal();
}

function hitungRow(i) {
    const qty   = parseFloat(document.querySelector(`[name="layanan[${i}][qty]"]`)?.value)   || 0;
    const harga = parseFloat(document.querySelector(`[name="layanan[${i}][harga]"]`)?.value) || 0;
    const jumlah = qty * harga;
    const el = document.getElementById(`jumlah-${i}`);
    if (el) el.textContent = 'Rp ' + jumlah.toLocaleString('id-ID');
    hitungTotal();
}

function hitungTotal() {
    let subtotal = 0;
    document.querySelectorAll('#layanan-container .layanan-row').forEach(row => {
        const qty   = parseFloat(row.querySelector('input[name*="[qty]"]')?.value)   || 0;
        const harga = parseFloat(row.querySelector('input[name*="[harga]"]')?.value) || 0;
        subtotal += qty * harga;
    });
    const diskon = parseFloat(document.getElementById('inp-diskon')?.value) || 0;
    const total  = subtotal - diskon;

    document.getElementById('show-subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
    document.getElementById('show-diskon').textContent   = '- Rp ' + diskon.toLocaleString('id-ID');
    document.getElementById('row-diskon').style.display  = diskon > 0 ? 'flex' : 'none';
    document.getElementById('show-total').textContent    = 'Rp ' + total.toLocaleString('id-ID');
}

// Init baris default dari data jadwal
defaultRows.forEach(r => { if (r.harga > 0) tambahBaris(r.nama, r.ket, r.qty, r.harga); });
if (rowCount === 0) tambahBaris(); // minimal 1 baris kosong
</script>
@endpush
