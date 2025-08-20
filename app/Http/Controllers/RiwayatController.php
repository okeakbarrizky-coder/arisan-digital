<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PemenangArisan;
use App\Models\BayarArisan;

class RiwayatController extends Controller
{
    public function index()
    {
        // Hanya load relasi 'arisan' karena tidak ada relasi ke anggota
        $pemenang = PemenangArisan::with('arisan')
            ->latest()
            ->take(5)
            ->get();

        $pembayaran = BayarArisan::with(['arisan'])
            ->latest()
            ->take(5)
            ->get();

        return view('riwayat.index', compact('pemenang', 'pembayaran'));
    }
}