<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable=[

        'name',
        'qty',
        'regulary_price',
        'sale_price',
        'category',
        'size',
        'color',
        'image',
        'description'
    ];
}
