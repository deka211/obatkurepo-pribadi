<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\DetailDelivery; // Pastikan nama model ini benar (PascalCase)
use App\Models\Obat;
use App\Models\Admin;    // ← Sesuaikan jika nama model admin kamu berbeda
use App\Models\Pasien;  // ← Sesuaikan jika nama model pasien kamu berbeda
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeliveryController extends Controller
{
    // ===============================
    // HALAMAN VALIDASI PENGIRIMAN
    // ===============================
    public function index()
    {
        $deliveries = Delivery::with([
            'admin',
            'pasien',
            'detailDelivery.obat'
        ])
        ->latest()
        ->paginate(10);

        // Data untuk dropdown di modal
        $obats   = Obat::orderBy('nama_obat')->get();
        $admins  = Admin::orderBy('nama_admin')->get();   // Sesuaikan kolom nama jika perlu
        $pasiens = Pasien::orderBy('nama_pasien')->get();

        return view('validasipengiriman', compact('deliveries', 'obats', 'admins', 'pasiens'));
    }

    // ===============================
    // SIMPAN PESANAN (support AJAX)
    // ===============================
    public function store(Request $request)
    {
       $validated = $request->validate([
    'id_admin' => 'required|string|max:255',     // ← Bebas string, tidak dicek exists
    'id_pasien' => 'required|string|max:255',    // ← Bebas string, tidak dicek exists
    'tanggal_pengiriman' => 'required|date',
    'status_pengiriman' => 'required|in:dikemas,dikirim,selesai',

    'details' => 'required|array|min:1',
    'details.*.id_obat' => 'required|exists:obat,id_obat',
    'details.*.jumlah' => 'required|integer|min:1',
]);

        DB::beginTransaction();

        try {
            $delivery = Delivery::create([
                'id_admin' => $validated['id_admin'],
                'id_pasien' => $validated['id_pasien'],
                'tanggal_pengiriman' => $validated['tanggal_pengiriman'],
                'status_pengiriman' => $validated['status_pengiriman'],
            ]);

            foreach ($validated['details'] as $detail) {
                $obat = Obat::findOrFail($detail['id_obat']);

                if ($obat->stok < $detail['jumlah']) {
                    throw new \Exception("Stok obat {$obat->nama_obat} tidak mencukupi.");
                }

                DetailDelivery::create([
                    'id_delivery' => $delivery->id_delivery,
                    'id_obat' => $detail['id_obat'],
                    'jumlah' => $detail['jumlah'],
                ]);

                $obat->decrement('stok', $detail['jumlah']);
            }

            DB::commit();

            // Return JSON untuk AJAX dari modal
            if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pesanan berhasil ditambahkan!'
                ]);
            }

            return redirect('/validasipengiriman')
                ->with('success', 'Pesanan berhasil ditambahkan');

        } catch (\Exception $e) {
            DB::rollBack();

            $errorMessage = $e->getMessage();

            if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => ['general' => [$errorMessage]]
                ], 422);
            }

            return back()->withErrors($errorMessage);
        }
    }

    // ===============================
    // DETAIL PESANAN (AJAX) - opsional
    // ===============================
    public function show($id)
    {
        $delivery = Delivery::with([
            'admin',
            'pasien',
            'detailDelivery.obat'
        ])->findOrFail($id);

        return response()->json($delivery);
    }

    // ===============================
    // UPDATE STATUS (AJAX)
    // ===============================
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_pengiriman' => 'required|in:dikemas,dikirim,selesai'
        ]);

        $delivery = Delivery::findOrFail($id);
        $delivery->update([
            'status_pengiriman' => $request->status_pengiriman
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil diperbarui'
        ]);
    }

    // ===============================
    // HAPUS PESANAN
    // ===============================
    public function destroy($id)
    {
        $delivery = Delivery::with('detailDelivery')->findOrFail($id);

        DB::beginTransaction();

        try {
            if ($delivery->status_pengiriman !== 'selesai') {
                foreach ($delivery->detailDelivery as $detail) {
                    $obat = Obat::find($detail->id_obat);
                    if ($obat) {
                        $obat->increment('stok', $detail->jumlah);
                    }
                }
            }

            $delivery->delete();
            DB::commit();

            return redirect('/validasipengiriman')
                ->with('success', 'Pesanan berhasil dihapus');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors($e->getMessage());
        }
    }
}