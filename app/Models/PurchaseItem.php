<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    protected $fillable = [
        'product_id',
        'purchase_id',
        'quantity',
        'unit_cost',
    ];

    public function product(){return $this->belongsTo(Product::class);}
    public function purchase(){return $this->belongsTo(Purchase::class);}
    public function stockMovements(){return $this->hasMany(StockMovement::class);}

}
