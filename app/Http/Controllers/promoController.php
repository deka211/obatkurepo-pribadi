<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::latest()->paginate(10);
        return view('halamanpromo', compact('promos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_promo' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        // upload gambar (kalau ada)
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('promo', 'public');
        }

        Promo::create([
            'judul_promo' => $request->judul_promo,
            'deskripsi' => $request->deskripsi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'status' => $request->status ?? 'draft',
            'gambar' => $gambarPath,
        ]);

        // ⬅️ PENTING: redirect, bukan JSON
        return redirect()->route('halamanpromo')
            ->with('success', 'Promo berhasil disimpan');
    }
}
