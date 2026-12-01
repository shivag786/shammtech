<?php

use Illuminate\Http\Request;
use App\Http\Controllers\ApiKeyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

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

Route::get('/validate-api', [ApiKeyController::class, 'validateKey']);
Route::any('/quality-management',[ApiKeyController::class,'qualityManagement']);
Route::post('/send-message-91-sms',[ApiKeyController::class,'sendMessage']);
Route::get('/users/list', [UserController::class, 'list']);
Route::get('/users/by-id/{id}', [UserController::class, 'show']);
Route::post('/users/save', [UserController::class, 'save']);
Route::post('/users/delete', [UserController::class, 'delete']);