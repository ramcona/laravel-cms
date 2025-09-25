<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EmployeeAuthController;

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

Route::post('employee/login', [EmployeeAuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('employee/profile', [EmployeeAuthController::class, 'profile']);
    Route::post('employee/profile', [EmployeeAuthController::class, 'updateProfile']);
    Route::post('employee/change-password', [EmployeeAuthController::class, 'changePassword']);
    Route::post('employee/logout', [EmployeeAuthController::class, 'logout']);
});
