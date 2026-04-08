<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    // ══════════════════════════════════════════════════════════════
    //  LAPORAN HARIAN
    // ══════════════════════════════════════════════════════════════
    public function harian(Request $request)
    {
        // Tanggal yang dipilih (default: hari ini)
        $tanggal = $request->get('tanggal', Carbon::today()->toDateString());
        $tgl     = Carbon::parse($tanggal);
        $tglKemarin = $tgl->copy()->subDay();

        // ── KPI Harian ─────────────────────────────────────────────
        $totalServis = DB::table('jadwal_servis')
            ->whereDate('tanggal_masuk', $tanggal)
            ->count();

        $totalSelesai = DB::table('jadwal_servis')
            ->whereDate('tanggal_masuk', $tanggal)
            ->where('status', 'selesai')
            ->count();

        $totalOnProgress = DB::table('jadwal_servis')
            ->whereDate('tanggal_masuk', $tanggal)
            ->where('status', 'on_progress')
            ->count();

        $totalMenunggu = DB::table('jadwal_servis')
            ->whereDate('tanggal_masuk', $tanggal)
            ->where('status', 'menunggu')
            ->count();

        $pendapatanHarian = DB::table('jadwal_servis')
            ->whereDate('tanggal_masuk', $tanggal)
            ->where('sudah_bayar', true)
            ->sum('total_biaya');

        $pendapatanKemarin = DB::table('jadwal_servis')
            ->whereDate('tanggal_masuk', $tglKemarin)
            ->where('sudah_bayar', true)
            ->sum('total_biaya');

        $growthHarian = $pendapatanKemarin > 0
            ? round((($pendapatanHarian - $pendapatanKemarin) / $pendapatanKemarin) * 100, 1)
            : 0;

        $totalBiayaJasa  = DB::table('jadwal_servis')
            ->whereDate('tanggal_masuk', $tanggal)
            ->where('sudah_bayar', true)
            ->sum('biaya_jasa');

        $totalBiayaPart  = DB::table('jadwal_servis')
            ->whereDate('tanggal_masuk', $tanggal)
            ->where('sudah_bayar', true)
            ->sum('biaya_part');

        // ── Detail motor per jam (timeline) ────────────────────────
        $perJam = DB::table('jadwal_servis')
            ->whereDate('tanggal_masuk', $tanggal)
            ->select(
                DB::raw('HOUR(jam_masuk) as jam'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN sudah_bayar=1 THEN total_biaya ELSE 0 END) as pendapatan')
            )
            ->groupBy(DB::raw('HOUR(jam_masuk)'))
            ->orderBy('jam')
            ->get()
            ->keyBy('jam');

        // Buat array jam 07-17
        $timelineJam = [];
        for ($h = 7; $h <= 17; $h++) {
            $timelineJam[$h] = [
                'jam'         => sprintf('%02d:00', $h),
                'total'       => $perJam[$h]->total ?? 0,
                'pendapatan'  => $perJam[$h]->pendapatan ?? 0,
            ];
        }

        // ── Distribusi jenis servis ─────────────────────────────────
        $distribusiServis = DB::table('jadwal_servis')
            ->whereDate('tanggal_masuk', $tanggal)
            ->select('jenis_servis', DB::raw('count(*) as total'), DB::raw('SUM(total_biaya) as nilai'))
            ->groupBy('jenis_servis')
            ->get();

        // ── Kinerja mekanik hari ini ────────────────────────────────
        $kinerja = DB::table('jadwal_servis')
            ->join('users', 'jadwal_servis.mekanik_id', '=', 'users.id')
            ->whereDate('jadwal_servis.tanggal_masuk', $tanggal)
            ->select(
                'users.id',
                'users.name',
                DB::raw('COUNT(*) as total_motor'),
                DB::raw('SUM(CASE WHEN jadwal_servis.status="selesai" THEN 1 ELSE 0 END) as selesai'),
                DB::raw('SUM(CASE WHEN jadwal_servis.sudah_bayar=1 THEN jadwal_servis.biaya_jasa ELSE 0 END) as total_jasa')
            )
            ->groupBy('users.id', 'users.name')
            ->get();

        // Hitung komisi per mekanik
        $persenKomisi = DB::table('settings')->where('key', 'persen_komisi')->value('value') ?? 15;
        $kinerja = $kinerja->map(function ($m) use ($persenKomisi) {
            $m->komisi = round($m->total_jasa * ($persenKomisi / 100));
            return $m;
        });

        // ── Detail semua servis hari ini ────────────────────────────
        $detailServis = DB::table('jadwal_servis')
            ->join('kendaraan', 'jadwal_servis.kendaraan_id', '=', 'kendaraan.id')
            ->leftJoin('users', 'jadwal_servis.mekanik_id', '=', 'users.id')
            ->whereDate('jadwal_servis.tanggal_masuk', $tanggal)
            ->select(
                'jadwal_servis.*',
                'kendaraan.no_polisi',
                'kendaraan.jenis_motor',
                'kendaraan.merek',
                'kendaraan.nama_pemilik',
                'kendaraan.no_hp_pemilik',
                'users.name as nama_mekanik'
            )
            ->orderBy('jadwal_servis.jam_masuk')
            ->get();

        return view('laporan.harian', compact(
            'tanggal', 'tgl',
            'totalServis', 'totalSelesai', 'totalOnProgress', 'totalMenunggu',
            'pendapatanHarian', 'pendapatanKemarin', 'growthHarian',
            'totalBiayaJasa', 'totalBiayaPart',
            'timelineJam',
            'distribusiServis',
            'kinerja',
            'detailServis',
            'persenKomisi'
        ));
    }

    // ══════════════════════════════════════════════════════════════
    //  LAPORAN BULANAN
    // ══════════════════════════════════════════════════════════════
    public function bulanan(Request $request)
    {
        $bulan = $request->get('bulan', Carbon::now()->format('Y-m'));
        $awal  = Carbon::parse($bulan . '-01')->startOfMonth();
        $akhir = $awal->copy()->endOfMonth();
        $bulanLalu    = $awal->copy()->subMonth();
        $awalBulanLalu = $bulanLalu->copy()->startOfMonth();
        $akhirBulanLalu= $bulanLalu->copy()->endOfMonth();

        // ── KPI Bulanan ─────────────────────────────────────────────
        $totalServisBulan = DB::table('jadwal_servis')
            ->whereBetween('tanggal_masuk', [$awal, $akhir])
            ->count();

        $totalSelesaiBulan = DB::table('jadwal_servis')
            ->whereBetween('tanggal_masuk', [$awal, $akhir])
            ->where('status', 'selesai')
            ->count();

        $pendapatanBulan = DB::table('jadwal_servis')
            ->whereBetween('tanggal_masuk', [$awal, $akhir])
            ->where('sudah_bayar', true)
            ->sum('total_biaya');

        $pendapatanBulanLalu = DB::table('jadwal_servis')
            ->whereBetween('tanggal_masuk', [$awalBulanLalu, $akhirBulanLalu])
            ->where('sudah_bayar', true)
            ->sum('total_biaya');

        $growthBulanan = $pendapatanBulanLalu > 0
            ? round((($pendapatanBulan - $pendapatanBulanLalu) / $pendapatanBulanLalu) * 100, 1)
            : 0;

        $totalBiayaJasa  = DB::table('jadwal_servis')
            ->whereBetween('tanggal_masuk', [$awal, $akhir])
            ->where('sudah_bayar', true)
            ->sum('biaya_jasa');

        $totalBiayaPart  = DB::table('jadwal_servis')
            ->whereBetween('tanggal_masuk', [$awal, $akhir])
            ->where('sudah_bayar', true)
            ->sum('biaya_part');

        // Rata-rata per hari
        $hariAktif = DB::table('jadwal_servis')
            ->whereBetween('tanggal_masuk', [$awal, $akhir])
            ->select(DB::raw('COUNT(DISTINCT tanggal_masuk) as hari'))
            ->value('hari') ?: 1;

        $rataPerHari = round($pendapatanBulan / $hariAktif);

        // ── Chart harian dalam bulan (per tanggal) ──────────────────
        $perHari = DB::table('jadwal_servis')
            ->whereBetween('tanggal_masuk', [$awal, $akhir])
            ->select(
                DB::raw('DATE(tanggal_masuk) as tgl'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN sudah_bayar=1 THEN total_biaya ELSE 0 END) as pendapatan')
            )
            ->groupBy(DB::raw('DATE(tanggal_masuk)'))
            ->orderBy('tgl')
            ->get()
            ->keyBy('tgl');

        $chartHarian = [];
        $totalHari   = $awal->copy()->daysInMonth;
        for ($d = 1; $d <= $totalHari; $d++) {
            $key = $awal->copy()->day($d)->toDateString();
            $chartHarian[] = [
                'tgl'         => $d,
                'total'       => $perHari[$key]->total ?? 0,
                'pendapatan'  => $perHari[$key]->pendapatan ?? 0,
            ];
        }

        // ── Distribusi jenis servis ─────────────────────────────────
        $distribusiServis = DB::table('jadwal_servis')
            ->whereBetween('tanggal_masuk', [$awal, $akhir])
            ->select('jenis_servis', DB::raw('count(*) as total'), DB::raw('SUM(total_biaya) as nilai'))
            ->groupBy('jenis_servis')
            ->get();

        // ── Kinerja mekanik bulan ini ───────────────────────────────
        $persenKomisi = DB::table('settings')->where('key', 'persen_komisi')->value('value') ?? 15;

        $kinerja = DB::table('jadwal_servis')
            ->join('users', 'jadwal_servis.mekanik_id', '=', 'users.id')
            ->whereBetween('jadwal_servis.tanggal_masuk', [$awal, $akhir])
            ->select(
                'users.id',
                'users.name',
                DB::raw('COUNT(*) as total_motor'),
                DB::raw('SUM(CASE WHEN jadwal_servis.status="selesai" THEN 1 ELSE 0 END) as selesai'),
                DB::raw('SUM(CASE WHEN jadwal_servis.sudah_bayar=1 THEN jadwal_servis.biaya_jasa ELSE 0 END) as total_jasa')
            )
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total_motor')
            ->get()
            ->map(function ($m) use ($persenKomisi) {
                $m->komisi = round($m->total_jasa * ($persenKomisi / 100));
                return $m;
            });

        // ── Motor tersering masuk (top 5 jenis) ────────────────────
        $topMotor = DB::table('jadwal_servis')
            ->join('kendaraan', 'jadwal_servis.kendaraan_id', '=', 'kendaraan.id')
            ->whereBetween('jadwal_servis.tanggal_masuk', [$awal, $akhir])
            ->select(
                DB::raw("CONCAT(kendaraan.merek, ' ', kendaraan.jenis_motor) as motor"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('motor')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // ── Perbandingan bulan ini vs bulan lalu ────────────────────
        $perbandingan = [
            'servis_ini'  => $totalServisBulan,
            'servis_lalu' => DB::table('jadwal_servis')
                ->whereBetween('tanggal_masuk', [$awalBulanLalu, $akhirBulanLalu])
                ->count(),
            'pendapatan_ini'  => $pendapatanBulan,
            'pendapatan_lalu' => $pendapatanBulanLalu,
            'selesai_ini'  => $totalSelesaiBulan,
            'selesai_lalu' => DB::table('jadwal_servis')
                ->whereBetween('tanggal_masuk', [$awalBulanLalu, $akhirBulanLalu])
                ->where('status', 'selesai')
                ->count(),
        ];

        // ── Rekap per minggu ────────────────────────────────────────
        $perMinggu = DB::table('jadwal_servis')
            ->whereBetween('tanggal_masuk', [$awal, $akhir])
            ->select(
                DB::raw('WEEK(tanggal_masuk, 1) - WEEK(DATE_FORMAT(tanggal_masuk, "%Y-%m-01"), 1) + 1 as minggu'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN sudah_bayar=1 THEN total_biaya ELSE 0 END) as pendapatan')
            )
            ->groupBy('minggu')
            ->orderBy('minggu')
            ->get();

        return view('laporan.bulanan', compact(
            'bulan', 'awal', 'akhir',
            'totalServisBulan', 'totalSelesaiBulan', 'pendapatanBulan',
            'pendapatanBulanLalu', 'growthBulanan',
            'totalBiayaJasa', 'totalBiayaPart', 'rataPerHari',
            'chartHarian',
            'distribusiServis',
            'kinerja',
            'topMotor',
            'perbandingan',
            'perMinggu',
            'persenKomisi'
        ));
    }

    // ══════════════════════════════════════════════════════════════
    //  API: Data KPI untuk Dashboard (AJAX refresh)
    // ══════════════════════════════════════════════════════════════
    public function kpiHarian(Request $request)
    {
        $tanggal = $request->get('tanggal', Carbon::today()->toDateString());

        return response()->json([
            'total_servis'    => DB::table('jadwal_servis')->whereDate('tanggal_masuk', $tanggal)->count(),
            'total_selesai'   => DB::table('jadwal_servis')->whereDate('tanggal_masuk', $tanggal)->where('status', 'selesai')->count(),
            'on_progress'     => DB::table('jadwal_servis')->whereDate('tanggal_masuk', $tanggal)->where('status', 'on_progress')->count(),
            'menunggu'        => DB::table('jadwal_servis')->whereDate('tanggal_masuk', $tanggal)->where('status', 'menunggu')->count(),
            'pendapatan'      => DB::table('jadwal_servis')->whereDate('tanggal_masuk', $tanggal)->where('sudah_bayar', true)->sum('total_biaya'),
            'tanggal_label'   => Carbon::parse($tanggal)->translatedFormat('d F Y'),
        ]);
    }
}
