<?php

namespace App\Http\Controllers;

use App\Models\Arisan;
use Illuminate\Http\Request;

class ArisanController extends Controller
{
    public function index()
    {
        $arisans = Arisan::all();
        return view('arisan.index', compact('arisans'));
    }

    public function create()
    {
        return view('arisan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_agenda' => 'required',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
        ]);

        Arisan::create([
            'nama_agenda' => $request->nama_agenda,
            'tanggal' => $request->tanggal,
            'waktu_mulai' => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'deskripsi' => $request->deskripsi,
            'status' => 'aktif',
        ]);

        return redirect()->route('arisan.index')->with('success', 'Arisan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $arisan = Arisan::findOrFail($id);
        return view('arisan.edit', compact('arisan'));
    }

    public function update(Request $request, $id)
    {
        $arisan = Arisan::findOrFail($id);
        $request->validate([
            'nama_agenda' => 'required',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
        ]);

        $arisan->update([
            'nama_agenda' => $request->nama_agenda,
            'tanggal' => $request->tanggal,
            'waktu_mulai' => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('arisan.index')->with('success', 'Arisan berhasil diupdate');
    }
    public function destroy($id)
    {
        Arisan::destroy($id);
        return redirect()->route('arisan.index')->with('success', 'Arisan berhasil dihapus');
    }

    public function calendar()
    {
        $events = Arisan::select('nama_agenda as title', 'tanggal as start')->get();
        return view('arisan.calendar', compact('events'));
    }
}
