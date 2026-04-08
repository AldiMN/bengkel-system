<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KendaraanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama_pemilik'  => 'required|string|max:100',
            'no_hp_pemilik' => 'required|string|max:20',
            'no_polisi'     => 'required|string|max:15|unique:kendaraan,no_polisi',
            'jenis_motor'   => 'required|string|max:50',
            'merek'         => 'required|string|max:50',
            'tahun'         => 'nullable|integer|min:1990|max:' . date('Y'),
            'warna'         => 'nullable|string|max:30',
        ], [
            'no_polisi.unique' => 'Nomor polisi sudah terdaftar di sistem.',
        ]);

        $id = DB::table('kendaraan')->insertGetId([
            'nama_pemilik'  => $request->nama_pemilik,
            'no_hp_pemilik' => $request->no_hp_pemilik,
            'no_polisi'     => strtoupper(trim($request->no_polisi)),
            'jenis_motor'   => $request->jenis_motor,
            'merek'         => $request->merek,
            'tahun'         => $request->tahun,
            'warna'         => $request->warna,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        if ($request->wantsJson()) {
            $kendaraan = DB::table('kendaraan')->find($id);
            return response()->json(['success' => true, 'kendaraan' => $kendaraan]);
        }

        return back()->with('success', 'Kendaraan baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pemilik'  => 'required|string|max:100',
            'no_hp_pemilik' => 'required|string|max:20',
            'no_polisi'     => 'required|string|max:15|unique:kendaraan,no_polisi,' . $id,
            'jenis_motor'   => 'required|string|max:50',
            'merek'         => 'required|string|max:50',
            'tahun'         => 'nullable|integer|min:1990|max:' . date('Y'),
            'warna'         => 'nullable|string|max:30',
        ]);

        DB::table('kendaraan')->where('id', $id)->update([
            'nama_pemilik'  => $request->nama_pemilik,
            'no_hp_pemilik' => $request->no_hp_pemilik,
            'no_polisi'     => strtoupper(trim($request->no_polisi)),
            'jenis_motor'   => $request->jenis_motor,
            'merek'         => $request->merek,
            'tahun'         => $request->tahun,
            'warna'         => $request->warna,
            'updated_at'    => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    // Search kendaraan untuk autocomplete
    public function search(Request $request)
    {
        $q = $request->get('q', '');
        $kendaraans = DB::table('kendaraan')
            ->where('no_polisi', 'like', "%$q%")
            ->orWhere('nama_pemilik', 'like', "%$q%")
            ->limit(10)
            ->get();
        return response()->json($kendaraans);
    }
}
