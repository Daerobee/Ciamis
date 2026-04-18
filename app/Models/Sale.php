<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'tanggal',
        'customer_name',
        'grade',
        'qty',
        'price_per_item',
        'total_price',
    ];
}