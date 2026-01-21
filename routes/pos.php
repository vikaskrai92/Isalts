<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\addons\PosController;

Route::get('/items', [PosController::class, 'index']);
Route::post('/addtocart', [PosController::class, 'addtocart']);
Route::get('/show-item', [PosController::class, 'show']);
Route::post('/changeqty', [PosController::class, 'changeqty']);
Route::get('/items/checkout', [PosController::class, 'checkout']);
Route::post('/deleteitem', [PosController::class, 'deleteitem']);
Route::post('/apply-discount', [PosController::class, 'applydiscount']);
Route::post('/remove-discount', [PosController::class, 'removediscount']);
Route::post('/qtyupdate', [PosController::class, 'qtyupdate']);
Route::post('/ordernow', [POSController::class, 'ordernow']);
Route::post('/createorder', [PosController::class, 'createorder']);
Route::get('/orders', [PosController::class, 'orders']);
Route::get('/get-products-variant-quantity', [PosController::class, 'getProductsVariantQuantity']);
