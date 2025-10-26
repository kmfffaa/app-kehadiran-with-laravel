<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;


class Santri extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    protected $fillable = [
        'id',
        'nama',
        'kategori',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'asal'
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (!$model->id) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    public function wali()
    {
        return $this->hasMany(Wali::class);
    }
}
