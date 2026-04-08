<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class JadwalController extends Controller
{
    // ══════════════════════════════════════════════════
    //  INDEX – Daftar Jadwal Servis
    // ══════════════════════════════════════════════════
    public function index(Request $request)
    {
        $today     = Carbon::today()->toDateString();
        $tanggal   = $request->get('tanggal', $today);
        $status    = $request->get('status', 'semua');
        $search    = $request->get('search', '');
        $mekanikId = $request->get('mekanik_id', '');

        // ── Query jadwal ──────────────────────────────────
        $query = DB::table('jadwal_servis')
            ->join('kendaraan', 'jadwal_servis.kendaraan_id', '=', 'kendaraan.id')
            ->leftJoin('users', 'jadwal_servis.mekanik_id', '=', 'users.id')
            ->select(
                'jadwal_servis.*',
                'kendaraan.no_polisi',
                'kendaraan.jenis_motor',
                'kendaraan.merek',
                'kendaraan.nama_pemilik',
                'kendaraan.no_hp_pemilik',
                'users.name as nama_mekanik'
            );

        // Filter tanggal
        if ($tanggal) {
            $query->whereDate('jadwal_servis.tanggal_masuk', $tanggal);
        }

        // Filter status
        if ($status && $status !== 'semua') {
            $query->where('jadwal_servis.status', $status);
        }

        // Filter mekanik
        if ($mekanikId) {
            $query->where('jadwal_servis.mekanik_id', $mekanikId);
        }

        // Search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('kendaraan.no_polisi', 'like', "%$search%")
                  ->orWhere('kendaraan.nama_pemilik', 'like', "%$search%")
                  ->orWhere('jadwal_servis.kode_servis', 'like', "%$search%")
                  ->orWhere('kendaraan.jenis_motor', 'like', "%$search%");
            });
        }

        $jadwals = $query->orderBy('jadwal_servis.jam_masuk')->get();

        // ── KPI terintegrasi (hari yang dipilih) ──────────
        $kpi = $this->getKpiByTanggal($tanggal);

        // ── Data untuk form ────────────────────────────────
        $mekaniks  = DB::table('users')->where('role', 'mekanik')->where('is_active', true)->get();
        $kendaraans = DB::table('kendaraan')->orderBy('no_polisi')->get();

        return view('jadwal.index', compact(
            'jadwals', 'kpi', 'mekaniks', 'kendaraans',
            'tanggal', 'status', 'search', 'mekanikId', 'today'
        ));
    }

    // ══════════════════════════════════════════════════
    //  STORE – Tambah Jadwal Baru
    // ══════════════════════════════════════════════════
    public function store(Request $request)
    {
        $request->validate([
            'kendaraan_id'  => 'required|exists:kendaraan,id',
            'tanggal_masuk' => 'required|date',
            'jam_masuk'     => 'nullable|date_format:H:i',
            'keluhan'       => 'required|string|max:500',
            'jenis_servis'  => 'required|in:servis_rutin,ganti_part,servis_besar,tune_up,lainnya',
            'mekanik_id'    => 'nullable|exists:users,id',
            'biaya_jasa'    => 'nullable|numeric|min:0',
            'biaya_part'    => 'nullable|numeric|min:0',
            'catatan_mekanik' => 'nullable|string|max:500',
        ]);

        // Generate kode servis otomatis: SRV-YYYYMMDD-XXX
        $kodePrefix = 'SRV-' . date('Ymd', strtotime($request->tanggal_masuk)) . '-';
        $lastKode   = DB::table('jadwal_servis')
            ->where('kode_servis', 'like', $kodePrefix . '%')
            ->orderByDesc('kode_servis')
            ->value('kode_servis');
        $seq = $lastKode ? (intval(substr($lastKode, -3)) + 1) : 1;
        $kode = $kodePrefix . str_pad($seq, 3, '0', STR_PAD_LEFT);

        $biayaJasa = $request->biaya_jasa ?? 0;
        $biayaPart = $request->biaya_part ?? 0;
        $total     = $biayaJasa + $biayaPart;

        // Status otomatis: jika mekanik sudah diassign → on_progress
        $status = $request->mekanik_id ? 'on_progress' : 'menunggu';

        DB::table('jadwal_servis')->insert([
            'kode_servis'     => $kode,
            'kendaraan_id'    => $request->kendaraan_id,
            'mekanik_id'      => $request->mekanik_id ?: null,
            'tanggal_masuk'   => $request->tanggal_masuk,
            'jam_masuk'       => $request->jam_masuk ?? now()->format('H:i'),
            'keluhan'         => $request->keluhan,
            'jenis_servis'    => $request->jenis_servis,
            'catatan_mekanik' => $request->catatan_mekanik,
            'status'          => $status,
            'biaya_jasa'      => $biayaJasa,
            'biaya_part'      => $biayaPart,
            'total_biaya'     => $total,
            'sudah_bayar'     => false,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        return redirect()
            ->route('jadwal.index', ['tanggal' => $request->tanggal_masuk])
            ->with('success', "Jadwal $kode berhasil ditambahkan.");
    }

    // ══════════════════════════════════════════════════
    //  SHOW – Detail Jadwal
    // ══════════════════════════════════════════════════
    public function show($id)
    {
        $jadwal = DB::table('jadwal_servis')
            ->join('kendaraan', 'jadwal_servis.kendaraan_id', '=', 'kendaraan.id')
            ->leftJoin('users', 'jadwal_servis.mekanik_id', '=', 'users.id')
            ->where('jadwal_servis.id', $id)
            ->select(
                'jadwal_servis.*',
                'kendaraan.no_polisi', 'kendaraan.jenis_motor',
                'kendaraan.merek',     'kendaraan.nama_pemilik',
                'kendaraan.no_hp_pemilik', 'kendaraan.tahun', 'kendaraan.warna',
                'users.name as nama_mekanik', 'users.no_hp as hp_mekanik'
            )
            ->first();

        abort_if(!$jadwal, 404);

        $riwayat = DB::table('jadwal_servis')
            ->join('kendaraan', 'jadwal_servis.kendaraan_id', '=', 'kendaraan.id')
            ->where('jadwal_servis.kendaraan_id', $jadwal->kendaraan_id)
            ->where('jadwal_servis.id', '!=', $id)
            ->orderByDesc('jadwal_servis.tanggal_masuk')
            ->limit(5)
            ->select('jadwal_servis.*', 'kendaraan.no_polisi')
            ->get();

        $mekaniks = DB::table('users')->where('role', 'mekanik')->where('is_active', true)->get();

        return view('jadwal.show', compact('jadwal', 'riwayat', 'mekaniks'));
    }

    // ══════════════════════════════════════════════════
    //  EDIT – Form Edit
    // ══════════════════════════════════════════════════
    public function edit($id)
    {
        $jadwal = DB::table('jadwal_servis')
            ->join('kendaraan', 'jadwal_servis.kendaraan_id', '=', 'kendaraan.id')
            ->leftJoin('users', 'jadwal_servis.mekanik_id', '=', 'users.id')
            ->where('jadwal_servis.id', $id)
            ->select('jadwal_servis.*', 'kendaraan.no_polisi', 'kendaraan.jenis_motor',
                     'kendaraan.merek', 'kendaraan.nama_pemilik', 'users.name as nama_mekanik')
            ->first();

        abort_if(!$jadwal, 404);

        $mekaniks   = DB::table('users')->where('role', 'mekanik')->where('is_active', true)->get();
        $kendaraans = DB::table('kendaraan')->orderBy('no_polisi')->get();

        return view('jadwal.edit', compact('jadwal', 'mekaniks', 'kendaraans'));
    }

    // ══════════════════════════════════════════════════
    //  UPDATE – Simpan Edit
    // ══════════════════════════════════════════════════
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_masuk'   => 'required|date',
            'jam_masuk'       => 'nullable|date_format:H:i',
            'keluhan'         => 'required|string|max:500',
            'jenis_servis'    => 'required|in:servis_rutin,ganti_part,servis_besar,tune_up,lainnya',
            'mekanik_id'      => 'nullable|exists:users,id',
            'status'          => 'required|in:menunggu,on_progress,selesai,batal',
            'biaya_jasa'      => 'nullable|numeric|min:0',
            'biaya_part'      => 'nullable|numeric|min:0',
            'catatan_mekanik' => 'nullable|string|max:500',
            'sudah_bayar'     => 'nullable|boolean',
        ]);

        $biayaJasa = $request->biaya_jasa ?? 0;
        $biayaPart = $request->biaya_part ?? 0;

        $data = [
            'mekanik_id'      => $request->mekanik_id ?: null,
            'tanggal_masuk'   => $request->tanggal_masuk,
            'jam_masuk'       => $request->jam_masuk,
            'keluhan'         => $request->keluhan,
            'jenis_servis'    => $request->jenis_servis,
            'catatan_mekanik' => $request->catatan_mekanik,
            'status'          => $request->status,
            'biaya_jasa'      => $biayaJasa,
            'biaya_part'      => $biayaPart,
            'total_biaya'     => $biayaJasa + $biayaPart,
            'sudah_bayar'     => $request->boolean('sudah_bayar'),
            'updated_at'      => now(),
        ];

        // Jika status selesai, catat tanggal selesai
        if ($request->status === 'selesai') {
            $data['tanggal_selesai'] = Carbon::today()->toDateString();
        }

        DB::table('jadwal_servis')->where('id', $id)->update($data);

        return redirect()
            ->route('jadwal.index', ['tanggal' => $request->tanggal_masuk])
            ->with('success', 'Data jadwal berhasil diperbarui.');
    }

    // ══════════════════════════════════════════════════
    //  UPDATE STATUS – Quick action dari tabel
    // ══════════════════════════════════════════════════
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,on_progress,selesai,batal',
        ]);

        $update = ['status' => $request->status, 'updated_at' => now()];

        if ($request->status === 'selesai') {
            $update['tanggal_selesai'] = Carbon::today()->toDateString();
        }
        if ($request->status === 'on_progress' && $request->mekanik_id) {
            $update['mekanik_id'] = $request->mekanik_id;
        }

        DB::table('jadwal_servis')->where('id', $id)->update($update);

        // Kalau AJAX return JSON
        if ($request->wantsJson()) {
            $jadwal = DB::table('jadwal_servis')
                ->join('kendaraan', 'jadwal_servis.kendaraan_id', '=', 'kendaraan.id')
                ->leftJoin('users', 'jadwal_servis.mekanik_id', '=', 'users.id')
                ->where('jadwal_servis.id', $id)
                ->select('jadwal_servis.*', 'kendaraan.no_polisi', 'users.name as nama_mekanik')
                ->first();

            $tanggal = $jadwal->tanggal_masuk;
            return response()->json([
                'success' => true,
                'status'  => $request->status,
                'kpi'     => $this->getKpiByTanggal($tanggal),
            ]);
        }

        return back()->with('success', 'Status berhasil diperbarui.');
    }

    // ══════════════════════════════════════════════════
    //  ASSIGN MEKANIK – Dari tabel tanpa buka form
    // ══════════════════════════════════════════════════
    public function assignMekanik(Request $request, $id)
    {
        $request->validate([
            'mekanik_id' => 'required|exists:users,id',
        ]);

        DB::table('jadwal_servis')->where('id', $id)->update([
            'mekanik_id' => $request->mekanik_id,
            'status'     => 'on_progress',
            'updated_at' => now(),
        ]);

        if ($request->wantsJson()) {
            $mekanik = DB::table('users')->find($request->mekanik_id);
            $jadwal  = DB::table('jadwal_servis')->find($id);
            return response()->json([
                'success'      => true,
                'nama_mekanik' => $mekanik->name,
                'kpi'          => $this->getKpiByTanggal($jadwal->tanggal_masuk),
            ]);
        }

        return back()->with('success', 'Mekanik berhasil di-assign.');
    }

    // ══════════════════════════════════════════════════
    //  DESTROY – Hapus Jadwal
    // ══════════════════════════════════════════════════
    public function destroy(Request $request, $id)
    {
        $jadwal = DB::table('jadwal_servis')->find($id);
        abort_if(!$jadwal, 404);

        // Jangan hapus jika sudah ada invoice
        if ($jadwal->invoice_id) {
            return back()->with('error', 'Tidak bisa dihapus, sudah memiliki invoice.');
        }

        $tanggal = $jadwal->tanggal_masuk;
        DB::table('jadwal_servis')->where('id', $id)->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'kpi'     => $this->getKpiByTanggal($tanggal),
            ]);
        }

        return redirect()
            ->route('jadwal.index', ['tanggal' => $tanggal])
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    // ══════════════════════════════════════════════════
    //  TANDAI BAYAR – Update pembayaran
    // ══════════════════════════════════════════════════
    public function tandaiBayar(Request $request, $id)
    {
        $jadwal = DB::table('jadwal_servis')->find($id);
        abort_if(!$jadwal, 404);

        DB::table('jadwal_servis')->where('id', $id)->update([
            'sudah_bayar' => !$jadwal->sudah_bayar,
            'updated_at'  => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success'     => true,
                'sudah_bayar' => !$jadwal->sudah_bayar,
                'kpi'         => $this->getKpiByTanggal($jadwal->tanggal_masuk),
            ]);
        }

        return back()->with('success', 'Status pembayaran diperbarui.');
    }

    // ══════════════════════════════════════════════════
    //  API KPI – Real-time update dari AJAX
    // ══════════════════════════════════════════════════
    public function kpiRealtime(Request $request)
    {
        $tanggal = $request->get('tanggal', Carbon::today()->toDateString());
        return response()->json($this->getKpiByTanggal($tanggal));
    }

    // ══════════════════════════════════════════════════
    //  PRIVATE: Hitung KPI per Tanggal
    // ══════════════════════════════════════════════════
    private function getKpiByTanggal($tanggal)
    {
        $base = DB::table('jadwal_servis')->whereDate('tanggal_masuk', $tanggal);

        $total      = (clone $base)->count();
        $menunggu   = (clone $base)->where('status', 'menunggu')->count();
        $onProgress = (clone $base)->where('status', 'on_progress')->count();
        $selesai    = (clone $base)->where('status', 'selesai')->count();
        $batal      = (clone $base)->where('status', 'batal')->count();

        $pendapatan    = (clone $base)->where('sudah_bayar', true)->sum('total_biaya');
        $belumBayar    = (clone $base)->where('status', 'selesai')->where('sudah_bayar', false)->count();
        $totalEstimasi = (clone $base)->sum('total_biaya');

        $pctSelesai = $total > 0 ? round(($selesai / $total) * 100) : 0;

        return compact(
            'total', 'menunggu', 'onProgress', 'selesai', 'batal',
            'pendapatan', 'belumBayar', 'totalEstimasi', 'pctSelesai'
        );
    }
}
