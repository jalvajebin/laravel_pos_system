<?php

use App\Http\Controllers\Api\ApiCountryController;
use App\Http\Controllers\Api\CategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\NotificationController;

Route::post('/send-otp', [LoginController::class, 'sendOtp'])->name('sendOtp');
Route::post('/login', [LoginController::class, 'login'])->name('Apilogin');
Route::get("/countries", [ApiCountryController::class, 'getCountries'])->name('get.countries');

Route::group(['middleware' => ['auth:api']], function () {
    Route::post('/update-fcmtoken', [LoginController::class, 'updateFcmToken'])->name('update.fcmtoken');
    Route::get('check-register', [LoginController::class, 'checkRegister'])->name('checkregister');
    Route::put('/register', [LoginController::class, 'register'])->name('register');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::post("/profile-upload", [LoginController::class, 'uploadProfile'])->name("profile.upload");
    Route::get('/user-details', [LoginController::class, 'userDetails'])->name('user.details');

    Route::group(['prefix' => 'categories'], function () {
        Route::get('/', [CategoryController::class, 'getCategory'])->name('categories');
    });

    Route::group(['prefix' => 'products'], function () {
        Route::get('/{category_id?}', [ProductController::class, 'getProducts'])->name('products');
    });

    Route::post('/push-notification', [NotificationController::class, 'pushNotifcation']);
});
