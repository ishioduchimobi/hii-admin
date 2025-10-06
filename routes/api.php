<?php

use App\Http\Controllers\Auth\UserController;
use App\Http\Controllers\Business\BusinessController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Business\LicenseController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('check-api-status', [UserController::class, 'checkApiStatus']);
Route::get('/software',[BusinessController::class, 'softwares']);
Route::get('/subscription-plan/{id}',[BusinessController::class, 'subscriptionPlan']);

Route::post('verify-license', [LicenseController::class, 'verifyLicense']);
Route::post('activate-license', [LicenseController::class, 'activateLicense']);
Route::post('activate-client-license', [LicenseController::class, 'activateClientLicense']);
// Route::post('get-finger-print', [LicenseController::class, 'getFingerPrint']);
