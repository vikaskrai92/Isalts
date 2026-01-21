<?php

use App\Http\Controllers\addons\RolesController;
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

		// roles
		Route::get('/roles', [RolesController::class, 'index']);
		Route::get('/roles/add', [RolesController::class, 'add']);
		Route::post('/roles/save', [RolesController::class, 'save']);
		Route::get('/roles/edit-{id}', [RolesController::class, 'edit']);
		Route::post('/roles/update-{id}', [RolesController::class, 'update']);
		Route::post('/roles/change_status', [RolesController::class, 'status']);
		Route::post('/roles/delete', [RolesController::class, 'delete']);
		// employee
		Route::get('/employees', [RolesController::class, 'employee_index']);
		Route::get('/employees/add', [RolesController::class, 'employee_add']);
		Route::get('/employees/edit-{id}', [RolesController::class, 'employee_edit']);
		Route::post('/employees/save', [RolesController::class, 'employee_save']);
		Route::post('/employees/update-{id}', [RolesController::class, 'employee_update']);
		Route::post('/employees/status', [RolesController::class, 'employee_status']);
		Route::post('/employees/delete', [RolesController::class, 'employee_delete']);
	});
});
