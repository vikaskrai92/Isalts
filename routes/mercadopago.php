
<?php

use App\Http\Controllers\addons\MercadoPagoController;
use Illuminate\Support\Facades\Route;

Route::group(['namespace' => 'front', 'middleware' => 'MaintenanceMiddleware'], function () {
    Route::post('mercadorequest', [MercadoPagoController::class,'index']);
});