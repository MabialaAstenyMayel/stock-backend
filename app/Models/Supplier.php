<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable=[
        'name',
        'email',
        'phone',
        'takes-back-returns',
        'adress',
        'logo',
    ];


    public function Products(){
        return $this->hasMany(Product::class);
    }

    public function PurchaseOrder(){
        return $this->hasMany(PurchaseOrder::class);
    }
}
