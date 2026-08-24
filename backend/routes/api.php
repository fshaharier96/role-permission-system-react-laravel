<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,AccessController};
Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);
Route::middleware('auth:sanctum')->group(function(){
    Route::get('/me',[AuthController::class,'me']);
    Route::post('/logout',[AuthController::class,'logout']);
    Route::get('/roles',[AccessController::class,'roles'])->middleware('permission:roles.view');
    Route::get('/users',[AccessController::class,'users'])->middleware('permission:roles.manage');
    Route::get('/permissions',[AccessController::class,'permissions'])->middleware('permission:roles.view');
    Route::post('/roles',[AccessController::class,'storeRole'])->middleware('permission:roles.manage');
    Route::put('/users/{user}/roles',[AccessController::class,'assign'])->middleware('permission:roles.manage');
    });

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
