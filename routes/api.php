<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MenuController;


/* ************* USER ***************** */
Route::middleware(['jwt', 'throttle:api'])->group(function (){
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::get('/users/{id}', [UserController::class, 'show'])->name('users.get');
    Route::put('/users/update/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/delete/{id}', [UserController::class, 'destroy'])->name('users.delete');
    Route::put('/users/update/password/{user_id}', [UserController::class, 'updatePassword']);
});

Route::post('/users/logout', [AuthController::class, 'Logout'])->middleware('throttle:api');


/* *************AUTH ******************* */
Route::middleware(['guest.jwt', 'throttle:login'])->group(function (){
    Route::post('/users/register', [AuthController::class, 'Register'])->name('users.register');
    Route::post('/users/login', [AuthController::class, 'login'])->name('users.login');
    Route::post('/users/admin/login', [AuthController::class, 'adminLogin'])->name('users.admin.login');
});


require __DIR__ . "/admin.php";
require __DIR__ . "/V1/front/api.php";
require __DIR__ . "/V1/back/api.php";