<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SellerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


Route::post('admin/login',[AuthController::class,'adminLogin']);
Route::post('seller/login',[AuthController::class,'sellerLogin']);

Route::middleware(['auth:sanctum','seller'])->group(function(){
    Route::post('add-product',[SellerController::class,'addProduct']);
    Route::get('product-list',[SellerController::class,'productList']);
    Route::delete('delete-product/{id}',[SellerController::class,'deleteProduct']);
    Route::get('product-pdf/{id}',[SellerController::class,'viewPdf']);
});

Route::middleware(['auth:sanctum','admin'])->group(function(){
    Route::post('create-seller',[AdminController::class,'createSeller']);
    Route::get('seller-list',[AdminController::class,'sellerList']);
});
