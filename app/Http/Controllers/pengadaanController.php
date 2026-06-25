<?php

namespace App\Http\Controllers;

use App\Models\Pengadaan;
use App\Models\DetailPengadaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    public function index()
    {
        $pengadaans = Pengadaan::with('detailPengadaan')->get();
        foreach ($pengadaans as $pengadaan) {
        $pengadaan->total_stok = $pengadaan->detailPengadaan->sum('stok');
    }
        return view('inputpengadaan', compact('pengadaans'));
    }

    public function edit($id)
    {
        $pengadaan = Pengadaan::with('detailPengadaan')->findOrFail($id);
        $detail = $pengadaan->detailPengadaan->first();

        return response()->json([
    'id' => $pengadaan->id_pengadaan,
    'id_admin' => $pengadaan->id_admin,
    'tanggal_pengadaan' => $pengadaan->tanggal_pengadaan->format('Y-m-d'),
    'distributor' => $pengadaan->distributor, // ✅ TAMBAH
    'detail' => [
    'nama_obat' => $detail->nama_obat ?? null,
    'stok' => $detail->stok ?? null,
    'jumlah_biaya' => $detail->jumlah_biaya ?? null,
    'tanggal_kedaluwarsa' => $detail->tanggal_kedaluwarsa ?? null,
]

]);

    }

    public function store(Request $request)
    {
        $validated = $request->validate([
        'id_admin' => 'required',
        'tanggal_pengadaan' => 'required|date',
        'details.*.nama_obat' => 'required|string|max:255',
        'details.*.stok' => 'required|integer|min:1',
        'details.*.jumlah_biaya' => 'required|numeric|min:0',
        'details.*.tanggal_kedaluwarsa' => 'required|date',
    ]);

        DB::beginTransaction();
        try {
            $totalBiaya = collect($validated['details'])->sum(fn ($d) =>
    $d['jumlah_biaya']
);


            $pengadaan = Pengadaan::create([
                'id_admin' => $validated['id_admin'],
                'tanggal_pengadaan' => $validated['tanggal_pengadaan'],
                'total_biaya' => $totalBiaya,
                'distributor' => $request->distributor,
            ]);

    foreach ($validated['details'] as $detail) {
    DetailPengadaan::create([
    'id_pengadaan' => $pengadaan->id_pengadaan,
    'nama_obat' => $detail['nama_obat'],
    'stok' => $detail['stok'],
    'jumlah_biaya' => $detail['jumlah_biaya'],
    'tanggal_masuk' => now(),
    'tanggal_kedaluwarsa' => $detail['tanggal_kedaluwarsa'],
]);
}
    DB::commit();
    return redirect()->route('pengadaan.index')
        ->with('success', 'Data pengadaan berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    public function update(Request $request, $id)
{
    $validated = $request->validate([
        'id_admin' => 'required',
        'tanggal_pengadaan' => 'required|date',
        'details.*.nama_obat' => 'required|string|max:255',
        'details.*.stok' => 'required|integer|min:1',
        'details.*.jumlah_biaya' => 'required|numeric|min:0',
        'details.*.tanggal_kedaluwarsa' => 'required|date',
    ]);

    DB::beginTransaction();
    try {
        $pengadaan = Pengadaan::findOrFail($id);

        DetailPengadaan::where('id_pengadaan', $pengadaan->id_pengadaan)->delete();

        $totalBiaya = collect($validated['details'])->sum(fn ($d) =>
            $d['jumlah_biaya']
        );

        $pengadaan->update([
            'id_admin' => $validated['id_admin'],
            'tanggal_pengadaan' => $validated['tanggal_pengadaan'],
            'total_biaya' => $totalBiaya,
            'distributor' => $request->distributor,
        ]);
        foreach ($validated['details'] as $detail) {
            DetailPengadaan::create([
                'id_pengadaan' => $pengadaan->id_pengadaan,
                'nama_obat' => $detail['nama_obat'],
                'stok' => $detail['stok'],
                'jumlah_biaya' => $detail['jumlah_biaya'],
                'tanggal_masuk' => $validated['tanggal_pengadaan'],
                'tanggal_kedaluwarsa' => $detail['tanggal_kedaluwarsa'],
            ]);
        }
        DB::commit();
        return redirect()->route('pengadaan.index')
            ->with('success', 'Data pengadaan berhasil diupdate');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', $e->getMessage());
    }
}


    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            Pengadaan::findOrFail($id)->delete();
            DB::commit();

            return redirect()->route('pengadaan.index')
                ->with('success', 'Data pengadaan berhasil dihapus');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }
}
