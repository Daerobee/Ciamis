<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    protected $fillable = [
        'tanggal',
        'kandang',
        'grade',
        'jumlah_butir',
        'berat_total',
        'telur_retak',
    ];
}