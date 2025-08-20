<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;
use App\Models\Arisan;
use App\Models\BayarArisan;
use App\Models\PemenangArisan;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung statistik untuk dashboard
        $totalAnggota = Anggota::count();
        $totalArisan = Arisan::count();
        
        // Hitung persentase pembayaran arisan
        $totalBayar = BayarArisan::count();
        $totalSeharusnyaBayar = Anggota::count() * Arisan::count();
        $persentaseBayar = $totalSeharusnyaBayar > 0 
            ? round(($totalBayar / $totalSeharusnyaBayar) * 100) 
            : 0;
        
        $totalPemenang = PemenangArisan::count();

        return view('dashboard', [
            'totalAnggota' => $totalAnggota,
            'totalArisan' => $totalArisan,
            'persentaseBayar' => $persentaseBayar,
            'totalPemenang' => $totalPemenang,
        ]);
    }
}