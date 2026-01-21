<?php


use App\Http\Controllers\addons\ImportController;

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
        // import data
		Route::post('item/import_data',[ImportController::class,'importdata']);
		Route::get('item/import',[ImportController::class,'import'])->name('import');
		Route::get('item/download_category',[ImportController::class,'download_category']);
		Route::get('item/download_subcategory',[ImportController::class,'download_subcategory']);
		Route::get('/generatetaxpdf', [ImportController::class, 'generatetaxpdf']);
		Route::get('/exportproduct',[ImportController::class,'exportproduct']);
    });
});