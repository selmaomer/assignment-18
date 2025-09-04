<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('products',[ProductController::class,'index']);
Route::get('products/{id}',[ProductController::class,'show']);
Route::delete('products/{id}', [ProductController::class, 'destroy']);
Route::post('products', [ProductController::class, 'store']);
Route::put('products/{id}',[ProductController::class,'update']);

Route::post('/cart/add', [CartController::class, 'add']);
Route::delete('cart/remove',[CartController::class,'remove']);
Route::put('cart/update/{rowId}',[CartController::class,'update']);
Route::get('cart/get',[CartController::class,'index']);
