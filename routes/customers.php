<?php

use App\Http\Controllers\addons\UserController;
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
        // Customers

        Route::get('/users', [UserController::class, 'index']);
        Route::get('/users/add', [UserController::class, 'add']);
        Route::post('/users/save', [UserController::class, 'save_customer']);
        Route::get('/users/edit-{id}', [UserController::class, 'edit']);
        Route::post('users/update-{id}', [UserController::class, 'update']);
        Route::get('/users/delete-{id}', [UserController::class, 'deletecustomer']);



        Route::post('users/status', [UserController::class, 'status']);
        Route::get('users-{id}', [UserController::class, 'userdetails']);
        Route::post('users/change-wallet', [UserController::class, 'add_deduct']);
        Route::post('users/addmoney', [UserController::class, 'addmoney']);
        Route::post('users/deductmoney', [UserController::class, 'deductmoney']);
    });
});
