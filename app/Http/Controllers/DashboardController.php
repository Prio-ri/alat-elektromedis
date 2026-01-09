<?php

namespace App\Http\Controllers;

use App\Models\AlatElektromedis;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard dengan data alat elektromedis
     */
    public function index(): View
    {
        $alatElektromedis = AlatElektromedis::all();
        $totalAlat = $alatElektromedis->count();
        $alatBaik = $alatElektromedis->where('kondisi', 'Baik')->count();
        $alatRusak = $alatElektromedis->where('kondisi', '!=', 'Baik')->count();

        return view('dashboard', [
            'alatElektromedis' => $alatElektromedis,
            'totalAlat' => $totalAlat,
            'alatBaik' => $alatBaik,
            'alatRusak' => $alatRusak,
        ]);
    }
}
