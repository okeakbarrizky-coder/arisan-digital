<?php

namespace App\Http\Controllers;

use App\Models\BayarArisan;
use App\Models\PemenangArisan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatistikController extends Controller
{
    public function index()
    {
        // 1. Total iuran per bulan
        $statistik = BayarArisan::selectRaw('MONTH(created_at) as bulan, SUM(nominal_bayar) as total')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // Kirim data label (nama bulan) dan data total
        $bulanLabels = [];
        $totalIuran = [];

        foreach ($statistik as $data) {
            $bulanLabels[] = date("F", mktime(0, 0, 0, $data->bulan, 1));
            $totalIuran[] = $data->total;
        }

        // 2. Statistik pemenang terbanyak
        $pemenangTerbanyak = DB::table('pemenang_arisan')
            ->select(DB::raw('pemenang_1_id as anggota_id, COUNT(*) as jumlah'))
            ->groupBy('pemenang_1_id')
            ->orderByDesc('jumlah')
            ->limit(5)
            ->get();

        return view('statistik.index', compact('bulanLabels', 'totalIuran', 'pemenangTerbanyak'));
    }
}
