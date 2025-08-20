<?php

namespace App\Http\Controllers;

use App\Models\BayarArisan;
use App\Models\Arisan;
use Illuminate\Http\Request;

class BayarArisanController extends Controller
{
    public function index()
    {
        $bayar_arisan = BayarArisan::with('arisan') // Hanya muat relasi arisan
            ->orderByDesc('id_bayar')
            ->paginate(10); // Tambahkan pagination

        return view('bayar_arisan.index', compact('bayar_arisan'));
    }

    public function create()
    {
        $arisan = Arisan::where('status', 'aktif')->get();
        return view('bayar_arisan.create', compact('arisan'));
    }

    public function edit($id)
    {
        $bayar_arisan = BayarArisan::findOrFail($id);
        $arisan = Arisan::all();
        return view('bayar_arisan.edit', compact('bayar_arisan', 'arisan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'arisan_id' => 'required|exists:arisan,id_arisan',
            'nama_lengkap' => 'required|string|max:100',
            'nominal_bayar' => 'required|numeric|min:1000',
        ]);

        BayarArisan::create([
            'arisan_id' => $request->arisan_id,
            'nama_lengkap' => $request->nama_lengkap,
            'nominal_bayar' => $request->nominal_bayar,
            'created_at' => now()
        ]);

        return redirect()->route('bayar_arisan.index')->with('success', 'Pembayaran berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'arisan_id' => 'required|exists:arisan,id_arisan',
            'nama_lengkap' => 'required|string|max:100',
            'nominal_bayar' => 'required|numeric|min:1000',
        ]);

        $bayar = BayarArisan::findOrFail($id);
        $bayar->update($request->only(['arisan_id', 'nama_lengkap', 'nominal_bayar']));

        return redirect()->route('bayar_arisan.index')->with('success', 'Pembayaran berhasil diupdate');
    }

    public function destroy($id)
    {
        BayarArisan::destroy($id);
        return redirect()->route('bayar_arisan.index')->with('success', 'Pembayaran dihapus');
    }
}