<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'purchase_item_id',
        'sale_item_id',
        'reversal_of_id',
        'movement_type',
        'quantity_before',
        'quantity_change',
        'quantity_after',
        'reason',
    ];

    public function user(){return $this->belongsTo(User::class);}
    public function product(){return $this->belongsTo(Product::class);}
    public function purchaseItem(){return $this->belongsTo(PurchaseItem::class);}
    public function saleItem(){return $this->belongsTo(SaleItem::class);}
    public function originalMovement(){return $this->belongsTo(self::class, 'reversal_of_id');}
}
