<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ScanLog extends Model
{
    use HasFactory;
    protected $keyType = 'string'; 
    protected $fillable = [
        'id', 
        'santri_id', 
        'wali_id', 
        'qr_code_type', 
        'status', 
        'scan_time'
    ];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function wali()
    {
        return $this->belongsTo(Wali::class);
    }

      protected static function booted()
    {
        static::creating(function ($model) {
            if (!$model->id) {
                $model->id = (string) Str::uuid();
            }
        });
    }
}
