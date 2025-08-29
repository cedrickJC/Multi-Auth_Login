<?php

use App\Http\Controllers\Api\ActiveUsersController;
use App\Http\Controllers\Api\AllUsersController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/active-users', [ActiveUsersController::class, 'index']);
Route::get('/all-users', [AllUsersController::class, 'index']);
Route::delete('/users/{id}/soft-delete', [App\Http\Controllers\Api\UserController::class, 'softDelete']);
Route::post('/users/{id}/edit', [App\Http\Controllers\Api\UserController::class, 'update']);
Route::post('/users/{id}/deactivate', [App\Http\Controllers\Api\UserController::class, 'deactivate'])->name('users.deactivate');
