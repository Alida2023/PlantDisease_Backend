<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PasswordCodeController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/contact', [ContactController::class, 'sendMessage']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth:sanctum');
Route::post('password/forgot',  [PasswordCodeController::class, 'forgot'])
     ->middleware('throttle:6,1');   // max 6 requêtes / min

Route::post('password/verify',  [PasswordCodeController::class, 'verify'])
     ->middleware('throttle:10,1');

Route::post('password/reset',   [PasswordCodeController::class, 'reset']);
