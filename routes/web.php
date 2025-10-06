<?php

use App\Http\Controllers\Auth\UserController;
use App\Http\Controllers\Business\BusinessController;
use App\Http\Controllers\Business\LicenseController;
use App\Http\Controllers\Database\DatabaseController;
use App\Http\Controllers\Gateways\FintavaController;
use App\Http\Controllers\Gateways\PaystackController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('welcome');
// });

Route::get('/license/{id}', function(){
    return view('user.subscription-plan');
});

Route::get('/get-states/{country_id}', [BusinessController::class, 'getStates']);
Route::get('/get-cities/{state_id}', [BusinessController::class, 'getCities']);

Route::get('/test', [PaystackController::class, 'VerifyPayment']);


Route::middleware(['auth'])->group(function () {
    Route::get('/debug-session', function (Request $request) {
        dd([
            'auth_user'   => Auth::user(),
            'session_id'  => $request->session()->getId(),
            'all_session' => $request->session()->all(),
        ]);
    });
// Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');

    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    // Route::post('/update-profile', [UserController::class, 'update']);
    Route::post('/update-profile', function(Request $request){
        dd([
            'auth_user' => Auth::user(),
            'session_id' => $request->session()->getId(),
            'all_session' => $request->session()->all(),
        ]);
    });

    Route::get('/password', [UserController::class, 'password'])->name('password');
    Route::post('/update-password/{id}', [UserController::class, 'edit']);

    Route::get('/download', [UserController::class, 'download'])->name('download');

    // Bussiness api
    Route::get('/create-business', [BusinessController::class, 'index'])->name('create-business');
    Route::post('/create-business', [BusinessController::class, 'store']);
    Route::get('/create-database', [LicenseController::class, 'testEmail'])->name('create-database');
    Route::get('/business-list', [BusinessController::class, 'businessList'])->name('business-list');

    // Licence API
    Route::get('/payment', [LicenseController::class, 'index']);
    Route::post('/license-payment', [LicenseController::class, 'create']);
    Route::post('/generate-license-key', [LicenseController::class, 'store']);

    // Route::get('/test-email', [LicenseController::class, 'testEmail']);
    
    Route::get('/success-license-payment', [LicenseController::class, 'successPayment']);
    Route::post('/verify-license-payment', [LicenseController::class, 'verifySuccessPayment']);
    
    
});

