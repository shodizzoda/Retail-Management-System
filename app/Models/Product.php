<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 
        'name',
        'stock_quantity',
        'min_stock_quantity',
        'sale_price',
        'unit',
        'is_active',
        'barcode',
        ];

    public function category(){return $this->belongsTo(Category::class);}
    public function purchaseItems(){return $this->hasMany(PurchaseItem::class);}
    public function saleItems(){return $this->hasMany(SaleItem::class);}
    public function stockMovements(){return $this->hasMany(StockMovement::class);}
}