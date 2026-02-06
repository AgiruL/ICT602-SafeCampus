<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

use App\Http\Controllers\ApiController;

Route::post('/login', [ApiController::class, 'login']);
Route::get('/locations', [ApiController::class, 'locations']);
Route::post('/reports', [ApiController::class, 'submitReport']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public news endpoints for mobile app integration
Route::get('/news', [\App\Http\Controllers\Api\NewsApiController::class, 'index']);
Route::get('/news/{news}', [\App\Http\Controllers\Api\NewsApiController::class, 'show']);
