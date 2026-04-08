@extends('layouts.app')
@section('title', 'Edit Jadwal ' . $jadwal->kode_servis)
@section('page-title', 'Edit Jadwal')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="bc-sep">&rsaquo;</span>
    <a href="{{ route('jadwal.index') }}">Jadwal</a><span class="bc-sep">&rsaquo;</span>
    <a href="{{ route('jadwal.show', $jadwal->id) }}">{{ $jadwal->kode_servis }}</a><span class="bc-sep">&rsaquo;</span>
    <span class="bc-active">Edit</span>
@endsection

@section('content')
<div style="max-width:720px;margin:0 auto;">

{{-- Error bag --}}
@if($errors->any())
<div class="alert alert-danger mb-16">
    <i class="fa-solid fa-circle-exclamation"></i>
    <div><strong>Terdapat kesalahan:</strong><br>
        @foreach($errors->all() as $e)<div style="font-size:12px;margin-top:2px;">• {{ $e }}</div>@endforeach
    </div>
</div>
@endif

<div class="card">
    <div class="card-header" style="margin-bottom:0;">
        <div>
            <div class="card-title">Edit Jadwal Servis</div>
            <div class="card-subtitle">{{ $jadwal->kode_servis }} &bull; {{ $jadwal->no_polisi }} &bull; {{ $jadwal->nama_pemilik }}</div>
        </div>
        <span class="badge badge-{{ $jadwal->status }}">{{ ['menunggu'=>'Menunggu','on_progress'=>'On Progress','selesai'=>'Selesai','batal'=>'Batal'][$jadwal->status] }}</span>
    </div>

    <form method="POST" action="{{ route('jadwal.update', $jadwal->id) }}" style="margin-top:20px;">
        @csrf
        @method('PUT')

        {{-- Info kendaraan (readonly) --}}
        <div style="background:var(--gray-bg);border-radius:8px;padding:14px 16px;margin-bottom:20px;display:flex;align-items:center;gap:14px;">
            <div style="width:44px;height:44px;border-radius:10px;background:var(--red);color:white;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">
                <i class="fa-solid fa-motorcycle"></i>
            </div>
            <div>
                <div style="font-size:15px;font-weight:700;">{{ $jadwal->no_polisi }}</div>
                <div style="font-size:13px;color:var(--text-muted);">{{ $jadwal->merek }} {{ $jadwal->jenis_motor }} &bull; {{ $jadwal->nama_pemilik }}</div>
            </div>
        </div>

        {{-- Section: Jadwal --}}
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--red);margin-bottom:12px;padding-bottom:8px;border-bottom:1px solid var(--border);">
            Informasi Jadwal
        </div>
        <div class="form-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:20px;">
            <div class="form-group">
                <label class="form-label">Tanggal Masuk *</label>
                <input type="date" name="tanggal_masuk" class="form-control"
                       value="{{ old('tanggal_masuk', substr($jadwal->tanggal_masuk,0,10)) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Jam Masuk</label>
                <input type="time" name="jam_masuk" class="form-control"
                       value="{{ old('jam_masuk', $jadwal->jam_masuk ? substr($jadwal->jam_masuk,0,5) : '') }}">
            </div>
            <div style="grid-column:1/-1;" class="form-group">
                <label class="form-label">Keluhan Pelanggan *</label>
                <textarea name="keluhan" class="form-control" rows="3" required
                          style="resize:vertical;">{{ old('keluhan', $jadwal->keluhan) }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Jenis Servis *</label>
                <select name="jenis_servis" class="form-select" required>
                    @foreach(['servis_rutin'=>'Servis Rutin','ganti_part'=>'Ganti Part','servis_besar'=>'Servis Besar','tune_up'=>'Tune Up','lainnya'=>'Lainnya'] as $k=>$v)
                    <option value="{{ $k }}" {{ old('jenis_servis',$jadwal->jenis_servis)===$k?'selected':'' }}>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Status *</label>
                <select name="status" class="form-select" required>
                    @foreach(['menunggu'=>'Menunggu','on_progress'=>'On Progress','selesai'=>'Selesai','batal'=>'Batal'] as $k=>$v)
                    <option value="{{ $k }}" {{ old('status',$jadwal->status)===$k?'selected':'' }}>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Assign Mekanik</label>
                <select name="mekanik_id" class="form-select">
                    <option value="">-- Belum Diassign --</option>
                    @foreach($mekaniks as $m)
                    <option value="{{ $m->id }}" {{ old('mekanik_id',$jadwal->mekanik_id)==$m->id?'selected':'' }}>{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Section: Biaya --}}
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--red);margin-bottom:12px;padding-bottom:8px;border-bottom:1px solid var(--border);">
            Rincian Biaya
        </div>
        <div class="form-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:20px;">
            <div class="form-group">
                <label class="form-label">Biaya Jasa (Rp)</label>
                <input type="number" name="biaya_jasa" class="form-control" min="0" step="1000"
                       value="{{ old('biaya_jasa', $jadwal->biaya_jasa) }}"
                       oninput="hitungTotal()">
            </div>
            <div class="form-group">
                <label class="form-label">Biaya Sparepart (Rp)</label>
                <input type="number" name="biaya_part" class="form-control" min="0" step="1000"
                       value="{{ old('biaya_part', $jadwal->biaya_part) }}"
                       oninput="hitungTotal()">
            </div>
            <div style="grid-column:1/-1;">
                <div style="background:var(--gray-bg);border-radius:8px;padding:12px 16px;display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:13px;color:var(--text-muted);">Total Biaya:</span>
                    <span style="font-size:18px;font-weight:700;color:var(--red);" id="preview-total">
                        Rp {{ number_format($jadwal->total_biaya, 0, ',', '.') }}
                    </span>
                </div>
            </div>
            <div style="grid-column:1/-1;" class="form-group">
                <label class="form-label">Catatan Mekanik</label>
                <textarea name="catatan_mekanik" class="form-control" rows="2"
                          style="resize:vertical;">{{ old('catatan_mekanik', $jadwal->catatan_mekanik) }}</textarea>
            </div>
            <div style="grid-column:1/-1;" class="form-group">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" name="sudah_bayar" value="1"
                           {{ old('sudah_bayar', $jadwal->sudah_bayar) ? 'checked' : '' }}
                           style="accent-color:var(--red);width:16px;height:16px;">
                    <span style="font-size:13px;font-weight:600;">Tandai Sudah Lunas / Bayar</span>
                </label>
            </div>
        </div>

        {{-- Actions --}}
        <div style="display:flex;gap:10px;justify-content:flex-end;padding-top:14px;border-top:1px solid var(--border);">
            <a href="{{ route('jadwal.show', $jadwal->id) }}" class="btn btn-outline">
                <i class="fa-solid fa-arrow-left"></i> Batal
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>

</div>
@endsection

@push('scripts')
<script>
function hitungTotal() {
    const jasa = parseFloat(document.querySelector('[name=biaya_jasa]').value)||0;
    const part = parseFloat(document.querySelector('[name=biaya_part]').value)||0;
    document.getElementById('preview-total').textContent = 'Rp '+(jasa+part).toLocaleString('id-ID');
}
</script>
@endpush
