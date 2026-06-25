<?php

namespace App\Http\Controllers;

use App\Models\Keluhan;
use Illuminate\Http\Request;

class KeluhanController extends Controller
{
    //  Ambil semua keluhan (ADMIN)
    public function index()
    {
        $keluhans = Keluhan::with('pasien')->latest()->paginate(10);

        return response()->json([
            'status' => true,
            'message' => 'Daftar semua keluhan',
            'data' => $keluhans
        ]);
    }

    //  ADMIN: Keluhan yang belum ditanggapi
    public function pending()
    {
        $keluhans = Keluhan::with('pasien')
            ->where('status_tanggapan', 'belum_ditanggapi')
            ->latest()
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Daftar keluhan belum ditanggapi',
            'count' => $keluhans->count(),
            'data' => $keluhans
        ]);
    }

    //  PASIEN: Lihat keluhan sendiri
    public function myKeluhan($id_pasien)
    {
        $keluhans = Keluhan::where('id_pasien', $id_pasien)
            ->latest()
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Daftar keluhan pasien',
            'data' => $keluhans
        ]);
    }

    //  Detail keluhan
    public function show($id)
    {
        $keluhan = Keluhan::with('pasien')->find($id);

        if (!$keluhan) {
            return response()->json([
                'status' => false,
                'message' => 'Data keluhan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail keluhan',
            'data' => $keluhan
        ]);
    }

    // Tambah keluhan (PASIEN)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pasien' => 'required|exists:pasien,id_pasien',
            'isi_keluhan' => 'required|string',
            'tanggal_keluhan' => 'required|date',
        ]);

        $validated['status_tanggapan'] = 'belum_ditanggapi';

        $keluhan = Keluhan::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Keluhan berhasil diajukan',
            'data' => $keluhan
        ], 201);
    }

    // Update status (ADMIN)
    public function updateStatus(Request $request, $id)
    {
        $keluhan = Keluhan::find($id);

        if (!$keluhan) {
            return response()->json([
                'status' => false,
                'message' => 'Data keluhan tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'status_tanggapan' => 'required|in:belum_ditanggapi,sedang_diproses,selesai',
        ]);

        $keluhan->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Status keluhan berhasil diupdate',
            'data' => $keluhan
        ]);
    }

    //  Hapus keluhan (ADMIN)
    public function destroy($id)
    {
        $keluhan = Keluhan::find($id);

        if (!$keluhan) {
            return response()->json([
                'status' => false,
                'message' => 'Data keluhan tidak ditemukan'
            ], 404);
        }

        $keluhan->delete();

        return response()->json([
            'status' => true,
            'message' => 'Keluhan berhasil dihapus'
        ]);
    }
}