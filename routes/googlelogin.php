<?php

use App\Http\Controllers\addons\GoogleLoginController;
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
    Route::group(['middleware' => 'AdminAuth'], function () {
        Route::post('settings/updategoogle', [GoogleLoginController::class, 'settings_updategoogle']);
    });
});


Route::group(['namespace' => 'front', 'middleware' => 'MaintenanceMiddleware'], function () {
    Route::group(['middleware' => 'NoUserAuthMiddleware'], function () {
        //Login with Google
        Route::get('login/google', [GoogleLoginController::class, 'redirectToGoogle'])->name('auth.google');
        Route::get('login/google/callback', [GoogleLoginController::class, 'handleGoogleCallback']);
    });
});
