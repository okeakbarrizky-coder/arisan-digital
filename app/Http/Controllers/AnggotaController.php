<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggota = Anggota::all();
        return view('anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:anggota',
            'password' => 'required|min:5',
            'nama_lengkap' => 'required',
            'gender' => 'required',
            'role' => 'required'
        ]);

        Anggota::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'is_active' => $request->is_active ?? '1',
            'nama_lengkap' => $request->nama_lengkap,
            'gender' => $request->gender,
            'role' => $request->role,
            'created_at' => now()
        ]);

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan');
    }

    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $anggota->update([
            'username' => $request->username,
            'password' => $request->password ? Hash::make($request->password) : $anggota->password,
            'is_active' => $request->is_active,
            'nama_lengkap' => $request->nama_lengkap,
            'gender' => $request->gender,
            'role' => $request->role
        ]);

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil diupdate');
    }

    public function destroy($id)
    {
        Anggota::destroy($id);
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil dihapus');
    }
}
