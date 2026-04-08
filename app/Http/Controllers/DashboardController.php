<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today     = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();
        $thisYear  = Carbon::now()->startOfYear();

        // ── KPI 1: Servis hari ini ──────────────────────────────────────────
        $servisHariIni    = DB::table('jadwal_servis')->whereDate('tanggal_masuk', $today)->count();
        $servisKemarin    = DB::table('jadwal_servis')->whereDate('tanggal_masuk', $today->copy()->subDay())->count();
        $selisihServis    = $servisHariIni - $servisKemarin;

        // ── KPI 2: Pendapatan hari ini ──────────────────────────────────────
        $pendapatanHariIni = DB::table('jadwal_servis')
            ->whereDate('tanggal_masuk', $today)
            ->where('sudah_bayar', true)
            ->sum('total_biaya');

        $pendapatanBulanIni = DB::table('jadwal_servis')
            ->where('tanggal_masuk', '>=', $thisMonth)
            ->where('sudah_bayar', true)
            ->sum('total_biaya');

        $pendapatanBulanLalu = DB::table('jadwal_servis')
            ->whereBetween('tanggal_masuk', [$lastMonth, $thisMonth])
            ->where('sudah_bayar', true)
            ->sum('total_biaya');

        $growthPendapatan = $pendapatanBulanLalu > 0
            ? round((($pendapatanBulanIni - $pendapatanBulanLalu) / $pendapatanBulanLalu) * 100, 1)
            : 0;

        // ── KPI 3: Motor on progress ────────────────────────────────────────
        $motorOnProgress = DB::table('jadwal_servis')
            ->where('status', 'on_progress')
            ->count();

        $totalAntrian = DB::table('jadwal_servis')
            ->whereDate('tanggal_masuk', $today)
            ->count();

        // ── KPI 4: Mekanik aktif ────────────────────────────────────────────
        $mekanikAktif  = DB::table('users')->where('role', 'mekanik')->where('is_active', true)->count();
        $mekanikTotal  = DB::table('users')->where('role', 'mekanik')->count();

        // ── Chart: servis per bulan (tahun berjalan) ────────────────────────
        $chartData = [];
        for ($m = 1; $m <= 12; $m++) {
            $count = DB::table('jadwal_servis')
                ->whereYear('tanggal_masuk', $today->year)
                ->whereMonth('tanggal_masuk', $m)
                ->count();
            $chartData[] = $count;
        }

        // ── Ringkasan keuangan bulan ini ────────────────────────────────────
        $biayaOperasional = 4200000; // nanti bisa dari tabel pengeluaran
        $persenKomisi     = DB::table('settings')->where('key', 'persen_komisi')->value('value') ?? 15;
        $komisiMekanik    = round($pendapatanBulanIni * ($persenKomisi / 100));
        $labaBersih       = $pendapatanBulanIni - $biayaOperasional - $komisiMekanik;

        // Distribusi jenis servis bulan ini
        $distribusi = DB::table('jadwal_servis')
            ->where('tanggal_masuk', '>=', $thisMonth)
            ->select('jenis_servis', DB::raw('count(*) as total'))
            ->groupBy('jenis_servis')
            ->get()
            ->pluck('total', 'jenis_servis')
            ->toArray();

        // ── Jadwal hari ini (5 terbaru di dashboard) ─────────────────────────
        $jadwalHariIni = DB::table('jadwal_servis')
            ->join('kendaraan', 'jadwal_servis.kendaraan_id', '=', 'kendaraan.id')
            ->leftJoin('users', 'jadwal_servis.mekanik_id', '=', 'users.id')
            ->whereDate('jadwal_servis.tanggal_masuk', $today)
            ->select(
                'jadwal_servis.*',
                'kendaraan.no_polisi',
                'kendaraan.jenis_motor',
                'kendaraan.merek',
                'kendaraan.nama_pemilik',
                'users.name as nama_mekanik'
            )
            ->orderBy('jadwal_servis.jam_masuk')
            ->limit(5)
            ->get();

        // ── Nama bengkel ────────────────────────────────────────────────────
        $namaBengkel = DB::table('settings')->where('key', 'nama_bengkel')->value('value');

        // ✅ STEP 3: KPI LINK (SUDAH DITAMBAHKAN)
        $kpiLinks = [
            'servis'     => route('laporan.harian', ['tanggal' => $today->toDateString()]),
            'pendapatan' => route('laporan.harian', ['tanggal' => $today->toDateString()]),
            'progress'   => route('laporan.harian', ['tanggal' => $today->toDateString()]),
            'bulanan'    => route('laporan.bulanan', ['bulan' => $today->format('Y-m')]),
        ];

        return view('dashboard.index', compact(
            'servisHariIni', 'servisKemarin', 'selisihServis',
            'pendapatanHariIni', 'pendapatanBulanIni', 'growthPendapatan',
            'motorOnProgress', 'totalAntrian',
            'mekanikAktif', 'mekanikTotal',
            'chartData',
            'pendapatanBulanIni', 'biayaOperasional', 'komisiMekanik', 'labaBersih',
            'distribusi',
            'jadwalHariIni',
            'namaBengkel',
            'kpiLinks'
        ));
    }
}