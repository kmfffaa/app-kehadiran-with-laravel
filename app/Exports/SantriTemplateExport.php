<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SantriTemplateExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        return [
            ['UUID-generate-di-excel', 'Ahmad Zaki', 'Juz 1', 'Madiun', '2005-03-21', 'Ponorogo']
        ];
    }

    public function headings(): array
    {
        return ['id', 'nama', 'kategori', 'tempat_lahir', 'tanggal_lahir', 'asal'];
    }
}

