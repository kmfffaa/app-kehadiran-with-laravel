<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\ScanLog;
use App\Models\Wali;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function index()
    {
        return view('back.scan.index');
    }

    public function log(Request $request)
    {
        $request->validate([
            'qr_token' => 'required|exists:walis,qr_token',
        ]);

        try {
            $wali = Wali::with('santri')->where('qr_token', $request->qr_token)->firstOrFail();
            $santri = $wali->santri;

            $existingScanLog = ScanLog::where('santri_id', $santri->id)
                ->where('wali_id', $wali->id)
                ->whereDate('scan_time', today())
                ->where('status', 'Sudah')
                ->first();

            if ($existingScanLog) {
                return $this->buildScanResponse(
                    false,
                    'QR code sudah discan hari ini pada ' . $existingScanLog->scan_time->format('H:i'),
                    $wali,
                    $santri,
                    $existingScanLog->scan_time,
                    400
                );
            }

            // Create new scan log
            $scanLog = $this->createScanLog($wali, $santri);

            return $this->buildScanResponse(
                true,
                'Scan berhasil dicatat!',
                $wali,
                $santri,
                $scanLog->scan_time
            );

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }
    }

    public function manualScan(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|exists:walis,qr_token',
        ]);

        return $this->log($request);
    }

    public function fetchRecentLogs()
    {
        $logs = ScanLog::with(['wali', 'santri'])
            ->latest()
            ->take(5)
            ->get();

        return response()->json($logs);
    }

    protected function createScanLog($wali, $santri)
    {
        return ScanLog::create([
            'santri_id' => $santri->id,
            'wali_id' => $wali->id,
            'qr_code_type' => $wali->hubungan,
            'status' => 'Sudah',
            'scan_time' => now()
        ]);
    }

    protected function buildScanResponse($success, $message, $wali, $santri, $scanTime, $status = 200)
    {
        return response()->json([
            'success' => $success,
            'message' => $message,
            'scan_time' => $scanTime->format('d-m-Y H:i:s'),
            'wali' => [
                'nama' => $wali->nama,
                'hubungan' => $wali->hubungan
            ],
            'santri' => [
                'nama' => $santri->nama ?? '-',
                'kelas' => $santri->kelas ?? '-'
            ]
        ], $status);
    }
}