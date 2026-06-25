<?php

namespace App\Http\Controllers;

use App\Models\admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // UBAH INI - untuk tampilan dashboard web
    public function index()
    {
        // Ambil data admin kalau mau ditampilkan di dashboard
        $admins = Admin::latest()->paginate(10);
        
        // Return view blade, BUKAN JSON
        return view('dashboard', compact('admins'));
        
        // Atau kalau dashboard tidak butuh data admin:
        // return view('dashboard');
    }

    public function show($id)
    {
        $admin = Admin::findOrFail($id);
        return response()->json($admin);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_admin' => 'required|string|max:255',
            'email_admin' => 'required|email|unique:admin,email_admin',
            'password' => 'required|min:8',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $admin = Admin::create($validated);
        
        return response()->json([
            'message' => 'Admin berhasil dibuat',
            'data' => $admin
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $validated = $request->validate([
            'nama_admin' => 'sometimes|string|max:255',
            'email_admin' => 'sometimes|email|unique:admin,email_admin,' . $id . ',id_admin',
            'password' => 'sometimes|min:8',
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $admin->update($validated);

        return response()->json([
            'message' => 'Admin berhasil diupdate',
            'data' => $admin
        ]);
    }

    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);
        $admin->delete();

        return response()->json([
            'message' => 'Admin berhasil dihapus'
        ]);
    }
}
