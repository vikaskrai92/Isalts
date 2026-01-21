<?php

use App\Http\Controllers\addons\included\RattingController;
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

		Route::get('reviews', [RattingController::class, 'index']);
		Route::get('reviews/add', [RattingController::class, 'add']);
		Route::post('reviews/save', [RattingController::class, 'save']);
		Route::get('reviews/edit-{id}', [RattingController::class, 'edit']);
		Route::post('reviews/update-{id}', [RattingController::class, 'update']);
		Route::post('reviews/destroy', [RattingController::class, 'destroy']);
		Route::post('reviews/reorder_testimonials', [RattingController::class, 'reorder_testimonials']);
	});
});
