<?php

namespace App\Models;

use App\Http\Controllers\Api\PurchaseOrderController;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'category_id',
        'buying_price',
        'selling_price',
        'quantity',
        'threshold',
        'expiry_date',
        'supplier_id',
        'status',
    ];

    public function category(){
        return $this->belongsTo(Category::class);
    }
    public function supplier(){
        return $this->belongsTo(Supplier::class);
    }

    public function PurchaseOrder(){
        return $this->hasMany(PurchaseOrder::class);
    }

    public function store(){
        return $this->belongsTo(Store::class);
    }
}
