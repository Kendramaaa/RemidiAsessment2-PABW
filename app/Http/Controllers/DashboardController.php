<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Modules\Laporan\Models\Laporan;
use Modules\Sensor\Models\Sensor;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $totalSensor = Sensor::count();
            $totalLaporan = Laporan::count();
            $laporanTerbaru = Laporan::with(['user', 'sensor'])
                ->latest()
                ->take(5)
                ->get();

            return view('dashboard', compact('totalSensor', 'totalLaporan', 'laporanTerbaru'));
        }

        $laporanSaya = Laporan::with('sensor')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('dashboard', compact('laporanSaya'));
    }
}
