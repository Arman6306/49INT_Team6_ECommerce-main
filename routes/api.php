<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Customer;
use App\Models\Shipment;
use App\Models\Voucher;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Individual A (Arman) - Product Catalog Module
Route::get('/products', function () {
    return response()->json([
        'status' => 'success',
        'data' => [
            ['id' => 1, 'name' => 'Nike Air Max', 'brand' => 'Nike'],
            ['id' => 2, 'name' => 'Adidas Ultraboost', 'brand' => 'Adidas'],
        ]
    ], 200);
});

// Individual B (Shaby) - Customer & Address Module
Route::get('/customers', function () {
    return response()->json(['status' => 'success', 'data' => Customer::all()], 200);
});

// Individual C (Intan) - Shipping Expedition Module
Route::get('/shipments', function () {
    return response()->json(['status' => 'success', 'data' => Shipment::all()], 200);
});

// Individual D (Radit) - Voucher & Promo Module
Route::get('/vouchers', function () {
    return response()->json(['status' => 'success', 'data' => Voucher::all()], 200);
});