@extends('layouts.app')
@section('title', 'Detail Jadwal ' . $jadwal->kode_servis)
@section('page-title', 'Detail Jadwal')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="bc-sep">&rsaquo;</span>
    <a href="{{ route('jadwal.index') }}">Jadwal</a><span class="bc-sep">&rsaquo;</span>
    <span class="bc-active">{{ $jadwal->kode_servis }}</span>
@endsection

@section('content')
<div class="grid-2">

{{-- ══ PANEL KIRI ══ --}}
<div>
    {{-- Header status --}}
    <div class="card mb-16" style="border-top:4px solid {{ ['menunggu'=>'#2980b9','on_progress'=>'#e67e22','selesai'=>'#27ae60','batal'=>'#C0392B'][$jadwal->status] }};">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:14px;">
            <div>
                <div style="font-size:12px;color:var(--text-muted);margin-bottom:4px;">Kode Servis</div>
                <div style="font-size:20px;font-weight:700;color:var(--black);">{{ $jadwal->kode_servis }}</div>
            </div>
            <span class="badge badge-{{ $jadwal->status }}" style="font-size:13px;padding:6px 14px;">
                {{ ['menunggu'=>'Menunggu','on_progress'=>'On Progress','selesai'=>'Selesai','batal'=>'Batal'][$jadwal->status] }}
            </span>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:13px;">
            <div><span style="color:var(--text-muted);">Tanggal Masuk:</span><br><strong>{{ \Carbon\Carbon::parse($jadwal->tanggal_masuk)->translatedFormat('d F Y') }}</strong></div>
            <div><span style="color:var(--text-muted);">Jam Masuk:</span><br><strong>{{ $jadwal->jam_masuk ? \Carbon\Carbon::parse($jadwal->jam_masuk)->format('H:i') : '-' }}</strong></div>
            @if($jadwal->tanggal_selesai)
            <div><span style="color:var(--text-muted);">Tanggal Selesai:</span><br><strong style="color:var(--success);">{{ \Carbon\Carbon::parse($jadwal->tanggal_selesai)->translatedFormat('d F Y') }}</strong></div>
            @endif
            <div><span style="color:var(--text-muted);">Jenis Servis:</span><br>
                @php $jLabel=['servis_rutin'=>'Servis Rutin','ganti_part'=>'Ganti Part','servis_besar'=>'Servis Besar','tune_up'=>'Tune Up','lainnya'=>'Lainnya']; @endphp
                <strong>{{ $jLabel[$jadwal->jenis_servis] ?? '-' }}</strong>
            </div>
        </div>
    </div>

    {{-- Data kendaraan --}}
    <div class="card mb-16">
        <div class="card-header"><div class="card-title"><i class="fa-solid fa-motorcycle" style="color:var(--red);margin-right:6px;"></i> Data Kendaraan</div></div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:13px;">
            <div><span style="color:var(--text-muted);font-size:11px;">NO. POLISI</span><br><strong style="font-size:16px;">{{ $jadwal->no_polisi }}</strong></div>
            <div><span style="color:var(--text-muted);font-size:11px;">MOTOR</span><br><strong>{{ $jadwal->merek }} {{ $jadwal->jenis_motor }}</strong></div>
            <div><span style="color:var(--text-muted);font-size:11px;">PEMILIK</span><br><strong>{{ $jadwal->nama_pemilik }}</strong></div>
            <div><span style="color:var(--text-muted);font-size:11px;">NO. HP</span><br>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$jadwal->no_hp_pemilik) }}" target="_blank" style="color:var(--success);font-weight:600;">
                    <i class="fa-brands fa-whatsapp"></i> {{ $jadwal->no_hp_pemilik }}
                </a>
            </div>
            @if($jadwal->tahun)<div><span style="color:var(--text-muted);font-size:11px;">TAHUN</span><br><strong>{{ $jadwal->tahun }}</strong></div>@endif
            @if($jadwal->warna)<div><span style="color:var(--text-muted);font-size:11px;">WARNA</span><br><strong>{{ $jadwal->warna }}</strong></div>@endif
        </div>
    </div>

    {{-- Keluhan & catatan --}}
    <div class="card mb-16">
        <div class="card-header"><div class="card-title"><i class="fa-solid fa-comment" style="color:var(--red);margin-right:6px;"></i> Keluhan & Catatan</div></div>
        <div style="font-size:13px;margin-bottom:14px;">
            <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.4px;margin-bottom:6px;">Keluhan Pelanggan</div>
            <div style="background:var(--gray-bg);border-radius:8px;padding:12px;line-height:1.6;">{{ $jadwal->keluhan }}</div>
        </div>
        @if($jadwal->catatan_mekanik)
        <div style="font-size:13px;">
            <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.4px;margin-bottom:6px;">Catatan Mekanik</div>
            <div style="background:#eafaf1;border-radius:8px;padding:12px;line-height:1.6;border-left:3px solid var(--success);">{{ $jadwal->catatan_mekanik }}</div>
        </div>
        @endif
    </div>
</div>

{{-- ══ PANEL KANAN ══ --}}
<div>
    {{-- Mekanik --}}
    <div class="card mb-16">
        <div class="card-header"><div class="card-title"><i class="fa-solid fa-user-gear" style="color:var(--red);margin-right:6px;"></i> Mekanik</div></div>
        @if($jadwal->nama_mekanik)
        <div style="display:flex;align-items:center;gap:14px;">
            <div style="width:52px;height:52px;border-radius:50%;background:var(--red);color:white;font-size:18px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                {{ strtoupper(substr($jadwal->nama_mekanik,0,2)) }}
            </div>
            <div>
                <div style="font-size:15px;font-weight:700;">{{ $jadwal->nama_mekanik }}</div>
                @if($jadwal->hp_mekanik)
                <div style="font-size:12px;color:var(--text-muted);margin-top:2px;"><i class="fa-solid fa-phone" style="width:14px;"></i> {{ $jadwal->hp_mekanik }}</div>
                @endif
            </div>
        </div>
        @else
        <div style="text-align:center;padding:20px;color:var(--text-muted);">
            <i class="fa-solid fa-user-slash" style="font-size:28px;opacity:.3;display:block;margin-bottom:8px;"></i>
            Belum ada mekanik yang ditugaskan
        </div>
        @endif
    </div>

    {{-- Rincian biaya --}}
    <div class="card mb-16">
        <div class="card-header"><div class="card-title"><i class="fa-solid fa-sack-dollar" style="color:var(--red);margin-right:6px;"></i> Rincian Biaya</div></div>
        <div class="summary-row"><span class="summary-label">Biaya Jasa</span><span class="summary-val">Rp {{ number_format($jadwal->biaya_jasa, 0, ',', '.') }}</span></div>
        <div class="summary-row"><span class="summary-label">Biaya Sparepart</span><span class="summary-val">Rp {{ number_format($jadwal->biaya_part, 0, ',', '.') }}</span></div>
        <div class="summary-row" style="border-top:2px solid var(--border);padding-top:12px;margin-top:4px;">
            <span class="summary-label" style="font-weight:700;font-size:14px;">Total</span>
            <span class="summary-val red" style="font-size:18px;">Rp {{ number_format($jadwal->total_biaya, 0, ',', '.') }}</span>
        </div>
        <div style="margin-top:12px;">
            @if($jadwal->sudah_bayar)
                <span style="background:#eafaf1;color:var(--success);padding:6px 14px;border-radius:8px;font-size:13px;font-weight:600;display:inline-flex;align-items:center;gap:6px;">
                    <i class="fa-solid fa-circle-check"></i> Sudah Lunas
                </span>
            @else
                <span style="background:var(--red-pale);color:var(--red);padding:6px 14px;border-radius:8px;font-size:13px;font-weight:600;display:inline-flex;align-items:center;gap:6px;">
                    <i class="fa-regular fa-circle"></i> Belum Bayar
                </span>
            @endif
        </div>
    </div>

    {{-- Aksi --}}
    <div class="card mb-16" style="padding:14px;">
        <div style="display:flex;flex-direction:column;gap:8px;">
            <a href="{{ route('jadwal.edit', $jadwal->id) }}" class="btn btn-primary" style="justify-content:center;">
                <i class="fa-solid fa-pen-to-square"></i> Edit Jadwal
            </a>
            @if($jadwal->status === 'selesai')
            <a href="#" class="btn btn-outline" style="justify-content:center;border-color:var(--warning);color:var(--warning);">
                <i class="fa-solid fa-file-invoice"></i> Buat Invoice PDF
            </a>
            @endif
            <a href="{{ route('jadwal.index', ['tanggal' => substr($jadwal->tanggal_masuk, 0, 10)]) }}"
               class="btn btn-outline" style="justify-content:center;">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Jadwal
            </a>
        </div>
    </div>

    {{-- Riwayat servis motor ini --}}
    @if($riwayat->isNotEmpty())
    <div class="card">
        <div class="card-header"><div class="card-title">Riwayat Servis Motor Ini</div><span style="font-size:11px;color:var(--text-muted);">{{ $riwayat->count() }} terakhir</span></div>
        @foreach($riwayat as $r)
        <div style="padding:10px 0;border-bottom:.5px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
            <div>
                <div style="font-size:12px;font-weight:600;">{{ $r->kode_servis }}</div>
                <div style="font-size:11px;color:var(--text-muted);">{{ \Carbon\Carbon::parse($r->tanggal_masuk)->translatedFormat('d M Y') }}</div>
            </div>
            <span class="badge badge-{{ $r->status }}" style="font-size:10px;">
                {{ ['menunggu'=>'Menunggu','on_progress'=>'On Progress','selesai'=>'Selesai','batal'=>'Batal'][$r->status] }}
            </span>
        </div>
        @endforeach
    </div>
    @endif
</div>

</div>
@endsection
