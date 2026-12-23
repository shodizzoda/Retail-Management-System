<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'categories', 
        'name',
        'stock_quantity',
        'min_stock_quantity',
        'sale_price',
        'unit',
        'is_active',
        'barcode',
        ];
}