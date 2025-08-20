<?php

namespace App\Http\Controllers;

use App\Models\PemenangArisan;
use App\Models\Arisan;
use Illuminate\Http\Request;

class PemenangArisanController extends Controller
{
    public function index()
    {
        // PERBAIKAN: Hapus relasi yang tidak ada
        $pemenang_arisan = PemenangArisan::with('arisan')
            ->orderByDesc('id_pemenang')
            ->get();

        return view('pemenang_arisan.index', compact('pemenang_arisan'));
    }

    public function create()
    {
        // PERBAIKAN: Hapus query anggota yang tidak digunakan
        $arisan = Arisan::select('id_arisan','nama_agenda')->orderBy('nama_agenda')->get();
        return view('pemenang_arisan.create', compact('arisan'));
    }

        public function store(Request $request)
        {
            $request->validate([
                'arisan_id' => 'required|exists:arisan,id_arisan',
                'pemenang_1_nama' => 'nullable|string|max:100',
                'pemenang_1_nominal' => 'nullable|numeric|min:0',
                'pemenang_2_nama' => 'nullable|string|max:100',
                'pemenang_2_nominal' => 'nullable|numeric|min:0',
                'pemenang_3_nama' => 'nullable|string|max:100',
                'pemenang_3_nominal' => 'nullable|numeric|min:0',
            ]);

            // Validasi minimal 1 pemenang
            if (empty($request->pemenang_1_nama) && 
                empty($request->pemenang_2_nama) && 
                empty($request->pemenang_3_nama)) {
                return back()->withErrors(['msg' => 'Minimal harus ada satu pemenang'])->withInput();
            }

            PemenangArisan::create($request->only([
                'arisan_id',
                'pemenang_1_nama','pemenang_1_nominal',
                'pemenang_2_nama','pemenang_2_nominal',
                'pemenang_3_nama','pemenang_3_nominal'
            ]) + ['created_at' => now()]);

            return redirect()->route('pemenang_arisan.index')->with('success', 'Data pemenang berhasil ditambahkan');
        }

        public function update(Request $request, $id)
        {
            $request->validate([
                'arisan_id' => 'required|exists:arisan,id_arisan',
                'pemenang_1_nama' => 'nullable|string|max:100',
                'pemenang_1_nominal' => 'nullable|numeric|min:0',
                'pemenang_2_nama' => 'nullable|string|max:100',
                'pemenang_2_nominal' => 'nullable|numeric|min:0',
                'pemenang_3_nama' => 'nullable|string|max:100',
                'pemenang_3_nominal' => 'nullable|numeric|min:0',
            ]);

            // Validasi minimal 1 pemenang
            if (empty($request->pemenang_1_nama) && 
                empty($request->pemenang_2_nama) && 
                empty($request->pemenang_3_nama)) {
                return back()->withErrors(['msg' => 'Minimal harus ada satu pemenang'])->withInput();
            }

            $p = PemenangArisan::findOrFail($id);
            $p->update($request->only([
                'arisan_id',
                'pemenang_1_nama','pemenang_1_nominal',
                'pemenang_2_nama','pemenang_2_nominal',
                'pemenang_3_nama','pemenang_3_nominal'
            ]));

            return redirect()->route('pemenang_arisan.index')->with('success', 'Data pemenang diupdate');
        }

    public function destroy($id)
    {
        PemenangArisan::destroy($id);
        return redirect()->route('pemenang_arisan.index')->with('success', 'Data pemenang dihapus');
    }

    public function riwayat()
    {
        $data = PemenangArisan::with('arisan', 'anggota')->latest()->get();
        return view('pemenang_arisan.riwayat', compact('data'));
    }
}
