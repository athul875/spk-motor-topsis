<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Motor;
use App\Services\TopsisService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(TopsisService $topsis)
    {
        $kal = $topsis->calculate();

        return view('spk.dashboard', [
            'totalMotor' => Motor::count(),
            'totalKriteria' => Kriteria::count(),
            'best' => $kal['results'][0] ?? null,
        ]);
    }
}
