<?php
use App\Http\Controllers\addons\TopdealsController;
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
Route::group(['namespace' => 'admin', 'prefix' => 'admin'], function () {
    Route::group(['middleware' => 'AdminAuth' ],function(){
       
        Route::get('/top_deals', [TopdealsController::class, 'index']);
                    Route::post('/top_deals/update', [TopdealsController::class, 'top_deals']);
                    Route::post('/top_deals/delete', [TopdealsController::class, 'delete']);
    });
});
