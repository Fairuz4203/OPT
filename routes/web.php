<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OtpController;



Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard', function () {
    // Only allow if logged in
    if (!session()->has('user_email')) {
        return redirect('/')->with('error', 'Please login first.');
    }

    return view('dashboard');
})->name('dashboard');

Route::get('/logout', function () {
    session()->forget('user_email');
    return redirect('/')->with('success', 'Logged out successfully.');
})->name('logout');




Route::post('/send-otp', [OtpController::class, 'sendOtp'])->name('send.otp');
Route::post('/verify-otp', [OtpController::class, 'verifyOtp'])->name('verify.otp');