<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\Santri;
use App\Models\Wali;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Imports\WaliImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\WaliTemplateExport;


class WaliController extends Controller
{
    public function index()
    {
        $waliSantris = Wali::with('santri')->get();
        $santris = Santri::all();
        return view('back.wali.index', compact('waliSantris', 'santris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'nama' => 'required',
            'hubungan' => 'required',
            'nomor_tlp' => 'required',
        ]);

        Wali::create([
            'santri_id' => $request->santri_id,
            'nama' => $request->nama,
            'hubungan' => $request->hubungan,
            'nomor_tlp' => $request->nomor_tlp,
            'qr_token' => Str::random(12),
        ]);

        return back()->with('success', 'Data wali berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'hubungan' => 'required',
            'nomor_tlp' => 'required',
        ]);

        $wali = Wali::findOrFail($id);
        $wali->update($request->only('nama', 'hubungan', 'nomor_tlp'));

        return back()->with('success', 'Data wali berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Wali::findOrFail($id)->delete();
        return back()->with('success', 'Data wali berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        try {
            Excel::import(new WaliImport, $request->file('file'));
            return back()->with('success', 'Data wali berhasil diimpor.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal impor: ' . $e->getMessage());
        }
    }

    public function exportTemplate()
    {
        return Excel::download(new WaliTemplateExport, 'template_wali_santri.xlsx');
    }

    public function showByQr($token)
    {
        $wali = Wali::where('qr_token', $token)->firstOrFail();
        return view('wali.qr_detail', compact('wali'));
    }

    public function showBySantri($id)
    {
        $santri = Santri::with('walis')->findOrFail($id);
        return response()->json([
            'santri' => $santri->nama,
            'walis' => $santri->wali->map(function ($wali) {
                return [
                    'nama' => $wali->nama,
                    'hubungan' => $wali->hubungan,
                    'nomor_tlp' => $wali->nomor_tlp,
                ];
            })
        ]);
    }
    
}
