<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\addons\included\PromocodeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



//  ------------------------------- ----------- -----------------------------------------   //
//  -------------------------------  FOR ADMIN  -----------------------------------------   //
//  ------------------------------- ----------- -----------------------------------------   //	

Route::group(['namespace' => 'admin', 'prefix' => 'admin'], function () {

	Route::group(
		['middleware' => 'AdminAuth'],
		function () {
			// promocode
			Route::get('promocode', [PromocodeController::class, 'index']);
			Route::get('promocode/add', [PromocodeController::class, 'add']);
			Route::post('promocode/store', [PromocodeController::class, 'store']);
			Route::get('promocode-{id}', [PromocodeController::class, 'show']);
			Route::post('promocode/update-{id}', [PromocodeController::class, 'update']);
			Route::post('promocode/status', [PromocodeController::class, 'status']);
			Route::get('promocode/delete-{id}', [PromocodeController::class, 'destroy']);
			Route::post('promocode/reorder_promocode', [PromocodeController::class, 'reorder_promocode']);
		}
	);
});

Route::group(['namespace' => 'front', 'middleware' => 'MaintenanceMiddleware'], function () {
	// promocode
	Route::post('/promocodes/apply', [PromocodeController::class, 'checkpromocode']);
	Route::post('/promocodes/remove', [PromocodeController::class, 'removepromocode']);
});
