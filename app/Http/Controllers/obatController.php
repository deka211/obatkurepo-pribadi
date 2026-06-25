<?php

namespace App\Http\Controllers;

use App\Models\obat;
use App\Models\detailpengadaan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ObatController extends Controller
{
    // UBAH INI - untuk tampilan monitoring stok web
    public function index()
{
    $obats = Obat::all();
    
    // Tambahkan logic status stok untuk setiap obat
    foreach($obats as $obat) {
        // Pakai threshold tetap dulu (stok <= 10 = menipis)
        if($obat->stok_tersedia == 0) {
            $obat->status_stok = 'Habis';
        } elseif($obat->stok_tersedia <= 10) {
            $obat->status_stok = 'Menipis';
        } else {
            $obat->status_stok = 'Aman';
        }
    }
    
    return view('monitoringstok', compact('obats'));
}

    // ADMIN: Monitoring obat dengan stok rendah
    public function lowStock()
    {
        $obats = Obat::where('stok', '<', 10)->get();
        return response()->json([
            'message' => 'Daftar obat dengan stok rendah',
            'count' => $obats->count(),
            'data' => $obats
        ]);
    }

    // ADMIN: Monitoring obat hampir/sudah kadaluarsa
    public function expiring()
    {
        $obats = Obat::whereIn('status_kedaluarsa', ['hampir_kadaluarsa', 'kadaluarsa'])
                     ->get();
        
        return response()->json([
            'message' => 'Daftar obat hampir/sudah kadaluarsa',
            'count' => $obats->count(),
            'data' => $obats
        ]);
    }

    // ADMIN: Detail obat
    public function show($id)
    {
        $obat = Obat::findOrFail($id);
        return response()->json($obat);
    }

    // ADMIN: Tambah obat baru
  public function store(Request $request)
{
    try {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:255',
            'stok_tersedia' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'jenis_obat' => 'required|string',
            'tanggal_kedaluarsa' => 'required|date',
        ]);
        
        $obat = Obat::create($validated);
        
        if($obat) {
            return redirect()->route('monitoringstok')
                             ->with('success', 'Obat berhasil ditambahkan!');
        } else {
            return redirect()->back()->with('error', 'Gagal menyimpan data');
        }
                         
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
    }
}

   public function edit($id)
{
    $obat = Obat::findOrFail($id);
    
    return view('monitoringstok', compact('obat'));
}

    // ADMIN: Update data obat
    public function update(Request $request, $id)
{
    $obat = Obat::findOrFail($id);

    $validated = $request->validate([
        'nama_obat' => 'required|string|max:255',
        'stok_tersedia' => 'required|integer|min:0',
        'stok_minimum' => 'required|integer|min:0',
        'jenis_obat' => 'required|string',
        'tanggal_kedaluarsa' => 'required|date',
    ]);

    if (isset($validated['tanggal_kedaluarsa'])) {
        $validated['status_kedaluarsa'] = $this->calculateStatus($validated['tanggal_kedaluarsa']);
    }

    $obat->update($validated);

    return redirect()->route('monitoringstok')
                     ->with('success', 'Data obat berhasil diupdate!');
}

    // ADMIN: Hapus obat
    public function destroy($id)
    {
        $obat = Obat::findOrFail($id);
        $obat->delete();

        return redirect()->route('monitoringstok')
                     ->with('success', 'Data obat berhasil dihapus!');
    }

    // Helper: Hitung status kedaluarsa otomatis
    private function calculateStatus($tanggalKedaluarsa)
    {
        $today = Carbon::now();
        $expiry = Carbon::parse($tanggalKedaluarsa);
        $diffInDays = $today->diffInDays($expiry, false);

        if ($diffInDays < 0) {
            return 'kadaluarsa';
        } elseif ($diffInDays <= 30) {
            return 'hampir_kadaluarsa';
        } else {
            return 'aktif';
        }
    }
}