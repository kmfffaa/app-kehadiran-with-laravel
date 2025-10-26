<?php

namespace App\Imports;

use App\Models\Santri;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SantriImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {

        return new Santri([
            'id'             => $row['id'] ?? Str::uuid(),
            'nama'           => $row['nama'],
            'kategori'       => $row['kategori'],
            'jenis_kelamin'  => $row['jenis_kelamin'],
            'tempat_lahir'   => $row['tempat_lahir'],
            'tanggal_lahir'  => $row['tanggal_lahir'],
            'asal'           => $row['asal'],
        ]);
    }
}


//rubah unduk templatenya 
