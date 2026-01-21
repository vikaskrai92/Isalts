<?php

use App\Http\Controllers\addons\included\BlogController;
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

		// blogs
		Route::get('blogs', [BlogController::class, 'blogs_index']);
		Route::get('blogs/add', [BlogController::class, 'blogs_add']);
		Route::post('blogs/store', [BlogController::class, 'blogs_store']);
		Route::get('blogs-{id}', [BlogController::class, 'blogs_show']);
		Route::post('blogs/update-{id}', [BlogController::class, 'blogs_update']);
		Route::post('blogs/delete', [BlogController::class, 'blogs_delete']);
		Route::post('blogs/reorder_blogs', [BlogController::class, 'reorder_blogs']);
	});
});

Route::group(['namespace' => 'front', 'middleware' => 'MaintenanceMiddleware'], function () {
	Route::get('/blogs', [BlogController::class, 'blogs'])->name('blogs');
	Route::get('/blogs-{slug}', [BlogController::class, 'showblog'])->name('blogdetails');
});
