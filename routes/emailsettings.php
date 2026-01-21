<?php

use App\Http\Controllers\addons\EmailSettingsController;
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
	Route::group(['middleware' => 'AdminAuth'], function () {
		Route::post('settings/update_email_config', [EmailSettingsController::class, 'emailsettings']);
		Route::post('settings/update_email_messages', [EmailSettingsController::class, 'emailmessagesettings']);
		Route::post('/testmail', [EmailSettingsController::class, 'testmail']);
	});
});
