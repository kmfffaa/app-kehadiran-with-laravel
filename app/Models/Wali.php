<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Wali extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 
        'santri_id', 
        'nama', 
        'hubungan', 
        'nomor_tlp', 
        'qr_token'
    ];
    protected $keyType = 'string';

    public function santri()
    {
        return $this->belongsTo(Santri::class);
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
