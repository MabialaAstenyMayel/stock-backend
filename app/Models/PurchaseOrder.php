<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable=[
        'product_id',
        'supplier_id',
        'quantity',
        'order_date',
        'excepted_date',
        'status',
        'order_value',
        'received',
        'user_id',
        'store_id',
    ];

    public function product(){
       return  $this->belongsTo(Product::class);
    }

    public function supplier(){
        return $this->belongsTo(Supplier::class);
    }
}
