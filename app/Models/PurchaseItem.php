<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    protected $fillable = [
        'product_id',
        'purchase_id',
        'quantity',
        'purchase_price',
    ];
}
