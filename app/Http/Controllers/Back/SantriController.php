<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\Santri;
use App\Models\Wali;
use Illuminate\Http\Request;
use App\Imports\SantriImport;
use App\Exports\SantriTemplateExport;
use Maatwebsite\Excel\Facades\Excel;

class SantriController extends Controller
{
    public function index()
    {
        $santris = Santri::all();
        return view('back.santri.index', compact('santris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'asal' => 'required',
        ]);

        Santri::create([
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'asal' => $request->asal,
        ]);

        return back()->with('success', 'Santri berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'asal' => 'required',
        ]);

        $santri = Santri::findOrFail($id);
        $santri->update($request->only(['nama', 'kategori', 'tempat_lahir', 'tanggal_lahir', 'asal']));

        return back()->with('success', 'Santri berhasil diperbarui');
    }

    public function destroy($id)
    {
        Santri::destroy($id);
        return back()->with('success', 'Santri berhasil dihapus');
    }

    public function template()
    {
        return Excel::download(new SantriTemplateExport, 'template_santri.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        try {
            Excel::import(new SantriImport, $request->file('file'));
            return back()->with('success', 'Import berhasil!');
        } catch (\Exception $e) {
            return back()->withErrors(['file' => 'Terjadi kesalahan saat import: ' . $e->getMessage()]);
        }
    }
}
