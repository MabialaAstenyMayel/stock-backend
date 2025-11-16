<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    public function index(){
        return PurchaseOrder::with('product.category','supplier');
    }

    public function show(){

    }

    public function store(){

    }

    public function update(){
        
    }

    public function destroy(){

    }
}
