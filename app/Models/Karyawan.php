<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawan';

    protected $fillable = [
        'Nama',
        'Tgl_Lahir',
        'Gaji',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'Tgl_Lahir' => 'date',
            'Gaji' => 'decimal:2',
        ];
    }
}
