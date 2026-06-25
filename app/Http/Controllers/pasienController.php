<?php

namespace App\Http\Controllers;

use App\Models\pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index()
    {
        $pasiens = Pasien::latest()->paginate(10);
        return response()->json($pasiens);
    }

    public function show($id)
    {
        $pasien = Pasien::with(['delivery', 'keluhan'])->findOrFail($id);
        return response()->json($pasien);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:20',
        ]);

        $pasien = Pasien::create($validated);

        return response()->json([
            'message' => 'Pasien berhasil didaftarkan',
            'data' => $pasien
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $pasien = Pasien::findOrFail($id);

        $validated = $request->validate([
            'nama_pasien' => 'sometimes|string|max:255',
            'alamat' => 'sometimes|string',
            'no_hp' => 'sometimes|string|max:20',
        ]);

        $pasien->update($validated);

        return response()->json([
            'message' => 'Data pasien berhasil diupdate',
            'data' => $pasien
        ]);
    }

    public function destroy($id)
    {
        $pasien = Pasien::findOrFail($id);
        $pasien->delete();

        return response()->json([
            'message' => 'Data pasien berhasil dihapus'
        ]);
    }
}
