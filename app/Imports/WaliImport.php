<?php

namespace App\Imports;

use App\Models\Wali;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;

class WaliImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
  public function model(array $row)
{
    // Lewati baris header
    if ($row[0] === 'santri_id' || $row[0] === null) return null;

    return new Wali([
        'id' => Str::uuid(),
        'santri_id' => $row[0],      
        'nama' => $row[2],         
        'hubungan' => $row[3],         
        'nomor_tlp' => $row[4],     
        'qr_token' => Str::random(12),
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ]);
}
}
