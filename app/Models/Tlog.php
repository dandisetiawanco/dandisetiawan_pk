<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tlog extends Model
{
    protected $table = 'tlog';

    protected $fillable = [
        'Tanggal',
        'Jam',
        'Keterangan',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'Tanggal' => 'date',
        ];
    }
}
