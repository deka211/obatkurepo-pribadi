<?php

namespace App\Http\Controllers;

use App\Models\keluhan;
use Illuminate\Http\Request;

class KeluhanController extends Controller
{
    // UBAH INI - untuk tampilan keluhan web
    public function index()
    {
        $keluhans = Keluhan::with('pasien')->latest()->paginate(10);
        
        // Return view blade, BUKAN JSON
        return view('keluhan', compact('keluhans'));
    }

    // ADMIN: Keluhan yang belum ditanggapi
    public function pending()
    {
        $keluhans = Keluhan::with('pasien')
                           ->where('status_tanggapan', 'belum_ditanggapi')
                           ->latest()
                           ->get();
        
        return response()->json([
            'message' => 'Daftar keluhan belum ditanggapi',
            'count' => $keluhans->count(),
            'data' => $keluhans
        ]);
    }

    // PASIEN: Lihat keluhan sendiri
    public function myKeluhan($id_pasien)
    {
        $keluhans = Keluhan::where('id_pasien', $id_pasien)
                           ->latest()
                           ->get();
        
        return response()->json($keluhans);
    }

    // ADMIN & PASIEN: Detail keluhan
    public function show($id)
    {
        $keluhan = Keluhan::with('pasien')->findOrFail($id);
        return response()->json($keluhan);
    }

    // PASIEN: Buat keluhan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pasien' => 'required|exists:pasien,id_pasien',
            'isi_keluhan' => 'required|string',
            'tanggal_keluhan' => 'required|date',
        ]);

        // Default status
        $validated['status_tanggapan'] = 'belum_ditanggapi';

        $keluhan = Keluhan::create($validated);

        return response()->json([
            'message' => 'Keluhan berhasil diajukan',
            'data' => $keluhan
        ], 201);
    }

    // ADMIN: Update status tanggapan
    public function updateStatus(Request $request, $id)
    {
        $keluhan = Keluhan::findOrFail($id);

        $validated = $request->validate([
            'status_tanggapan' => 'required|in:belum_ditanggapi,sedang_diproses,selesai',
        ]);

        $keluhan->update($validated);

        return response()->json([
            'message' => 'Status keluhan berhasil diupdate',
            'data' => $keluhan
        ]);
    }

    // ADMIN: Hapus keluhan
    public function destroy($id)
    {
        $keluhan = Keluhan::findOrFail($id);
        $keluhan->delete();

        return response()->json([
            'message' => 'Keluhan berhasil dihapus'
        ]);
    }
}