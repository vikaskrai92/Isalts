<?php

use App\Http\Controllers\addons\FacebookController;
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

        Route::post('settings/updatefb', [FacebookController::class, 'settings_updatefb']);
    });
});

Route::group(['namespace' => 'front', 'middleware' => 'MaintenanceMiddleware'], function () {
    Route::group(['middleware' => 'NoUserAuthMiddleware'], function () {
        // //Login with facebook
        Route::get('login/facebook', [FacebookController::class, 'redirectToFacebook'])->name('auth.facebook');
        Route::get('login/facebook/callback', [FacebookController::class, 'handleFacebookCallback']);
    });
});
