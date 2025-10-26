<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\ScanLog;
use App\Models\Santri;
use App\Models\Wali;


class LogController extends Controller
{
    public function index()
    {
        return view('back.log.index');
    }

    public function fetchLogs()
    {
        $logs = ScanLog::with(['santri', 'wali'])->latest()->limit(50)->get();
        return response()->json($logs);
    }

    public function fetchSummary()
    {
        $totalSantri = Santri::count();
        $totalWali = Wali::count();
        $totalHadir = ScanLog::count();
        $totalUndangan = Wali::whereNotNull('qr_token')->count();

        return response()->json([
            'total_santri' => $totalSantri,
            'total_wali' => $totalWali,
            'total_undangan' => $totalUndangan,
            'total_hadir' => $totalHadir,
        ]);
    }
}
