<?php
use App\Http\Controllers\addons\NotificationController;
use Illuminate\Support\Facades\Route;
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
        //   notification
    
                Route::get('notification', [NotificationController::class,'index']);
                Route::get('notification/add', [NotificationController::class,'add']);
                Route::post('notification/store', [NotificationController::class,'store']);

                
          
    });
});
