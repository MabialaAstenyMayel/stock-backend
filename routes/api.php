<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\PurchaseOrderController;
use App\Http\Controllers\Api\SupplierController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register',[AuthController::class,'register']);

Route::post('/login',[AuthController::class,'login']);

Route::post('/logout',[AuthController::class,'logout']);

Route::middleware('auth_sanctum')->group(function(){

    //Products  routes CRUD
    Route::get('/products',[ProductController::class,'index']);
    Route::get('/products/{id}',[ProductController::class,'show']);
    Route::post('/products',[ProductController::class,'store']);
    Route::put('/products/{id}',[ProductController::class,'update']);
    Route::delete('/products/{id}',[ProductController::class,'destroy']);
    
    //Suppliers routes CRUD
    Route::get('/suppliers',[SupplierController::class,'index']);
    Route::get('/suppliers/{id}',[SupplierController::class,'show']);
    Route::post('/suppliers',[SupplierController::class,'store']);
    Route::put('/suppliers/{id}',[SupplierController::class,'update']);
    Route::delete('/suppliers/{id}',[SupplierController::class,'destroy']);  

    //PurchaseOrders CRUD
    Route::get('/orders',[PurchaseOrderController::class,'index']);
    Route::get('/orders/{id}',[PurchaseOrderController::class,'show']);
    Route::post('/orders',[PurchaseOrderController::class,'store']);
    Route::put('/orders/{id}',[PurchaseOrderController::class,'update']);
    Route::delete('/orders/{id}',[PurchaseOrderController::class,'destroy']); 
}); 
    