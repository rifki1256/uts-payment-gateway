<?php
use App\Http\Controllers\Api\ProdukApiController;
use App\Http\Controllers\Api\CheckoutController;

Route::post('/checkout', [CheckoutController::class, 'checkout']);

Route::apiResource('produk', ProdukApiController::class);