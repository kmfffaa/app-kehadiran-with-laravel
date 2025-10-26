<?php

namespace App\Exports;

use App\Models\Santri;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class WaliTemplateExport implements FromCollection, WithHeadings
{
   public function collection()
{
    // Ambil data santri
    return Santri::select('id as santri_id', 'nama')->get()
        ->flatMap(function ($item) {
            return [
                [
                    'santri_id' => $item->santri_id,
                    'nama_santri' => $item->nama,
                    'nama_wali' => 'Ayah',   
                    'hubungan' => 'Ayah',    
                    'nomor_tlp' => '',      
                ],
                [
                    'santri_id' => $item->santri_id,
                    'nama_santri' => $item->nama,
                    'nama_wali' => 'Ibu',    
                    'hubungan' => 'Ibu',     
                    'nomor_tlp' => '',       
                ]
            ];
        });
}


    public function headings(): array
{
    return [
        'santri_id',  
        'nama_santri', 
        'nama_wali',   
        'hubungan',   
        'nomor_tlp'    
    ];
}

}
