<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class pengaturanakunController extends Controller
{
    public function index()
    {
        $admins = admin::all();
        return view('pengaturanakun', compact('admins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_admin' => 'required',
            'email_admin' => 'required|email|unique:admin,email_admin',
            'password_admin' => 'required|min:6',
        ]);

        admin::create([
            'nama_admin' => $request->nama_admin,
            'email_admin' => $request->email_admin,
            'password_admin' => Hash::make($request->password_admin),
        ]);

        return back()->with('success', 'Admin berhasil ditambahkan');
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'nama_admin' => 'required',
        'email_admin' => 'required|email|unique:admin,email_admin,' . $id . ',id_admin',
    ]);

    $admin = admin::findOrFail($id);

    $admin->update([
        'nama_admin' => $request->nama_admin,
        'email_admin' => $request->email_admin,
    ]);

    return back()->with('success', 'Admin berhasil diperbarui');
}

    public function destroy($id)
    {
        admin::findOrFail($id)->delete();
        return back()->with('success', 'Admin berhasil dihapus');
    }
}