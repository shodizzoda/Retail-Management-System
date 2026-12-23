<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'user_id',
        'total_amount',
        'payment_method',
        'status',
    ];

    public function sale(){return $this->belongsTo(Sale::class);}
    public function user(){return $this->belongsTo(User::class);}
    public function saleItems(){return $this->hasMany(SaleItem::class);}

}
