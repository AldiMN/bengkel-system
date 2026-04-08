<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    // ══════════════════════════════════════════════════
    //  INDEX – Daftar semua invoice
    // ══════════════════════════════════════════════════
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $bulan  = $request->get('bulan', Carbon::now()->format('Y-m'));

        $query = DB::table('invoices')
            ->join('jadwal_servis', 'invoices.jadwal_servis_id', '=', 'jadwal_servis.id')
            ->join('kendaraan',     'invoices.kendaraan_id',     '=', 'kendaraan.id')
            ->join('users',         'invoices.dibuat_oleh',      '=', 'users.id')
            ->select(
                'invoices.*',
                'kendaraan.no_polisi',
                'kendaraan.nama_pemilik',
                'kendaraan.jenis_motor',
                'kendaraan.merek',
                'users.name as nama_admin',
                'jadwal_servis.kode_servis',
                'jadwal_servis.jenis_servis'
            )
            ->orderByDesc('invoices.created_at');

        if ($bulan) {
            $query->whereRaw("DATE_FORMAT(invoices.tanggal_invoice, '%Y-%m') = ?", [$bulan]);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('invoices.nomor_invoice', 'like', "%$search%")
                  ->orWhere('kendaraan.no_polisi',  'like', "%$search%")
                  ->orWhere('kendaraan.nama_pemilik','like', "%$search%");
            });
        }

        $invoices = $query->paginate(15)->withQueryString();

        // KPI ringkas
        $totalInvoice   = DB::table('invoices')->whereRaw("DATE_FORMAT(tanggal_invoice,'%Y-%m')=?",[$bulan])->count();
        $totalNilai     = DB::table('invoices')->whereRaw("DATE_FORMAT(tanggal_invoice,'%Y-%m')=?",[$bulan])->sum('total');
        $totalLunas     = DB::table('invoices')->whereRaw("DATE_FORMAT(tanggal_invoice,'%Y-%m')=?",[$bulan])->where('sudah_bayar',true)->count();
        $totalBelum     = $totalInvoice - $totalLunas;

        return view('invoice.index', compact(
            'invoices','search','bulan',
            'totalInvoice','totalNilai','totalLunas','totalBelum'
        ));
    }

    // ══════════════════════════════════════════════════
    //  CREATE – Form buat invoice dari jadwal selesai
    // ══════════════════════════════════════════════════
    public function create(Request $request)
    {
        $jadwalId = $request->get('jadwal_id');
        abort_if(!$jadwalId, 400, 'Jadwal ID diperlukan.');

        $jadwal = DB::table('jadwal_servis')
            ->join('kendaraan', 'jadwal_servis.kendaraan_id', '=', 'kendaraan.id')
            ->leftJoin('users', 'jadwal_servis.mekanik_id', '=', 'users.id')
            ->where('jadwal_servis.id', $jadwalId)
            ->select(
                'jadwal_servis.*',
                'kendaraan.no_polisi','kendaraan.jenis_motor','kendaraan.merek',
                'kendaraan.nama_pemilik','kendaraan.no_hp_pemilik',
                'kendaraan.tahun','kendaraan.warna',
                'users.name as nama_mekanik'
            )
            ->first();

        abort_if(!$jadwal, 404, 'Jadwal tidak ditemukan.');

        // Cek apakah sudah ada invoice untuk jadwal ini
        $existingInvoice = DB::table('invoices')
            ->where('jadwal_servis_id', $jadwalId)
            ->first();

        if ($existingInvoice) {
            return redirect()
                ->route('invoice.show', $existingInvoice->id)
                ->with('info', 'Invoice untuk jadwal ini sudah ada.');
        }

        // Nomor invoice otomatis: INV-YYYYMMDD-XXX
        $prefix   = 'INV-' . now()->format('Ymd') . '-';
        $last     = DB::table('invoices')->where('nomor_invoice','like',$prefix.'%')->orderByDesc('nomor_invoice')->value('nomor_invoice');
        $seq      = $last ? (intval(substr($last,-3))+1) : 1;
        $noInvoice= $prefix . str_pad($seq, 3, '0', STR_PAD_LEFT);

        $namaBengkel = DB::table('settings')->where('key','nama_bengkel')->value('value') ?? 'BengkelPro';
        $alamat      = DB::table('settings')->where('key','alamat')->value('value') ?? '-';
        $noTelp      = DB::table('settings')->where('key','no_telp')->value('value') ?? '-';

        return view('invoice.create', compact(
            'jadwal','noInvoice','namaBengkel','alamat','noTelp'
        ));
    }

    // ══════════════════════════════════════════════════
    //  STORE – Simpan invoice baru
    // ══════════════════════════════════════════════════
    public function store(Request $request)
    {
        $request->validate([
            'jadwal_servis_id' => 'required|exists:jadwal_servis,id',
            'nomor_invoice'    => 'required|string|unique:invoices,nomor_invoice',
            'tanggal_invoice'  => 'required|date',
            'layanan'          => 'required|array|min:1',
            'layanan.*.nama'   => 'required|string',
            'layanan.*.qty'    => 'required|integer|min:1',
            'layanan.*.harga'  => 'required|numeric|min:0',
            'diskon'           => 'nullable|numeric|min:0',
        ]);

        // Bangun detail layanan
        $detailLayanan = [];
        $subtotal      = 0;
        foreach ($request->layanan as $row) {
            if (empty($row['nama'])) continue;
            $jumlah         = ($row['qty'] ?? 1) * ($row['harga'] ?? 0);
            $subtotal      += $jumlah;
            $detailLayanan[] = [
                'layanan'    => $row['nama'],
                'qty'        => (int)($row['qty'] ?? 1),
                'harga'      => (float)($row['harga'] ?? 0),
                'keterangan' => $row['keterangan'] ?? '',
                'jumlah'     => $jumlah,
            ];
        }

        $diskon = $request->diskon ?? 0;
        $total  = $subtotal - $diskon;

        $invoiceId = DB::table('invoices')->insertGetId([
            'nomor_invoice'   => $request->nomor_invoice,
            'jadwal_servis_id'=> $request->jadwal_servis_id,
            'kendaraan_id'    => $request->kendaraan_id,
            'dibuat_oleh'     => Auth::id(),
            'tanggal_invoice' => $request->tanggal_invoice,
            'detail_layanan'  => json_encode($detailLayanan),
            'subtotal'        => $subtotal,
            'diskon'          => $diskon,
            'total'           => $total,
            'sudah_bayar'     => $request->boolean('sudah_bayar'),
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        // Update jadwal → link invoice + tandai bayar jika dipilih
        DB::table('jadwal_servis')->where('id', $request->jadwal_servis_id)->update([
            'invoice_id'  => $invoiceId,
            'total_biaya' => $total,
            'sudah_bayar' => $request->boolean('sudah_bayar'),
            'updated_at'  => now(),
        ]);

        return redirect()
            ->route('invoice.show', $invoiceId)
            ->with('success', "Invoice {$request->nomor_invoice} berhasil dibuat.");
    }

    // ══════════════════════════════════════════════════
    //  SHOW – Preview invoice di browser
    // ══════════════════════════════════════════════════
    public function show($id)
    {
        $invoice = $this->getInvoiceData($id);
        abort_if(!$invoice['invoice'], 404);

        $namaBengkel = DB::table('settings')->where('key','nama_bengkel')->value('value') ?? 'BengkelPro';
        $alamat      = DB::table('settings')->where('key','alamat')->value('value') ?? '-';
        $noTelp      = DB::table('settings')->where('key','no_telp')->value('value') ?? '-';

        return view('invoice.show', array_merge($invoice, compact('namaBengkel','alamat','noTelp')));
    }

    // ══════════════════════════════════════════════════
    //  DOWNLOAD PDF
    // ══════════════════════════════════════════════════
    public function download($id)
    {
        $data = $this->getInvoiceData($id);
        abort_if(!$data['invoice'], 404);

        $data['namaBengkel'] = DB::table('settings')->where('key','nama_bengkel')->value('value') ?? 'BengkelPro';
        $data['alamat']      = DB::table('settings')->where('key','alamat')->value('value') ?? '-';
        $data['noTelp']      = DB::table('settings')->where('key','no_telp')->value('value') ?? '-';
        $data['isPdf']       = true;

        $pdf = Pdf::loadView('invoice.pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'defaultFont'  => 'sans-serif',
                'isRemoteEnabled' => false,
                'isHtml5ParserEnabled' => true,
            ]);

        $filename = $data['invoice']->nomor_invoice . '.pdf';
        return $pdf->download($filename);
    }

    // ══════════════════════════════════════════════════
    //  STREAM (untuk di-print langsung di browser)
    // ══════════════════════════════════════════════════
    public function print($id)
    {
        $data = $this->getInvoiceData($id);
        abort_if(!$data['invoice'], 404);

        $data['namaBengkel'] = DB::table('settings')->where('key','nama_bengkel')->value('value') ?? 'BengkelPro';
        $data['alamat']      = DB::table('settings')->where('key','alamat')->value('value') ?? '-';
        $data['noTelp']      = DB::table('settings')->where('key','no_telp')->value('value') ?? '-';
        $data['isPdf']       = true;

        $pdf = Pdf::loadView('invoice.pdf', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->stream($data['invoice']->nomor_invoice . '.pdf');
    }

    // ══════════════════════════════════════════════════
    //  TANDAI LUNAS
    // ══════════════════════════════════════════════════
    public function tandaiLunas(Request $request, $id)
    {
        $invoice = DB::table('invoices')->find($id);
        abort_if(!$invoice, 404);

        $newStatus = !$invoice->sudah_bayar;

        DB::table('invoices')->where('id',$id)->update([
            'sudah_bayar' => $newStatus,
            'updated_at'  => now(),
        ]);
        DB::table('jadwal_servis')->where('id',$invoice->jadwal_servis_id)->update([
            'sudah_bayar' => $newStatus,
            'updated_at'  => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success'=>true,'sudah_bayar'=>$newStatus]);
        }
        return back()->with('success', $newStatus ? 'Invoice ditandai lunas.' : 'Invoice ditandai belum bayar.');
    }

    // ══════════════════════════════════════════════════
    //  PRIVATE: ambil data lengkap invoice
    // ══════════════════════════════════════════════════
    private function getInvoiceData($id): array
    {
        $invoice = DB::table('invoices')
            ->join('jadwal_servis','invoices.jadwal_servis_id','=','jadwal_servis.id')
            ->join('kendaraan',    'invoices.kendaraan_id',    '=','kendaraan.id')
            ->join('users',        'invoices.dibuat_oleh',     '=','users.id')
            ->leftJoin('users as mekanik','jadwal_servis.mekanik_id','=','mekanik.id')
            ->where('invoices.id', $id)
            ->select(
                'invoices.*',
                'kendaraan.no_polisi','kendaraan.jenis_motor','kendaraan.merek',
                'kendaraan.nama_pemilik','kendaraan.no_hp_pemilik',
                'kendaraan.tahun','kendaraan.warna',
                'users.name as nama_admin',
                'mekanik.name as nama_mekanik',
                'jadwal_servis.kode_servis','jadwal_servis.keluhan',
                'jadwal_servis.jenis_servis','jadwal_servis.tanggal_masuk'
            )
            ->first();

        if (!$invoice) return ['invoice' => null, 'detailLayanan' => []];

        $detailLayanan = json_decode($invoice->detail_layanan, true) ?? [];

        return compact('invoice','detailLayanan');
    }
}
