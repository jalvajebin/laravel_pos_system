<?php

use App\Http\Controllers\Api\ApiCountryController;
use App\Http\Controllers\Api\BankaccountController;
use App\Http\Controllers\Api\BannerController;
use App\Http\Controllers\Api\CourseController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\ReferEarnController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\UniversityController;
use App\Http\Controllers\Api\WishlistController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\NotificationController;

Route::post('/send-otp', [LoginController::class, 'sendOtp'])->name('sendOtp');
Route::post('/login', [LoginController::class, 'login'])->name('Apilogin');
Route::get("/countries", [ApiCountryController::class, 'getCountries'])->name('get.countries');
Route::get('/qualification', [ApiCountryController::class, 'qualifications'])->name('get.qualification');
Route::get('/state', [ApiCountryController::class, 'getState']);
Route::get('cities', [ApiCountryController::class, 'getCities']);
Route::get('/banner', [BannerController::class, 'getBanner'])->name("banner");

Route::group(['prefix' => 'university'], function () {
    Route::get('/affliations', [UniversityController::class, 'getAffliations'])->name('university.affliations');
    Route::get('/', [UniversityController::class, 'getUniversity'])->name("university");
    Route::get('/{id}', [UniversityController::class, 'getUniversityById'])->name('university.getById');
    Route::get('courses/{university_id}', [UniversityController::class, 'getUniversityCourses'])->name('university.courses');
});

Route::group(['prefix' => 'courses'], function () {
    Route::get('/specialization', [CourseController::class, 'getSpecialization'])->name('specialization');
    Route::get('/course-type', [CourseController::class, 'getCourseType'])->name('course-type');
    Route::get('/intake', [CourseController::class, 'intake'])->name("intake");
    Route::get('/', [CourseController::class, 'getAllCourse'])->name('courses');
    Route::get('/{id}', [CourseController::class, 'getCourseById'])->name('courses.get');
    Route::post('/request-admission', [CourseController::class, 'admissionRequest'])->middleware('auth:api')->name('courses.requestadmission');
});

Route::group(['prefix' => 'service'], function () {
    Route::get('/', [ServiceController::class, 'serviceList']);
    Route::get('/{id}', [ServiceController::class, 'getServiceDetails']);
    Route::post('/', [ServiceController::class, 'serviceRequest'])->middleware('auth:api');
});

Route::group(['middleware' => ['auth:api']], function () {
    Route::post('/update-fcmtoken', [LoginController::class, 'updateFcmToken'])->name('update.fcmtoken');
    Route::get('check-register', [LoginController::class, 'checkRegister'])->name('checkregister');
    Route::put('/register', [LoginController::class, 'register'])->name('register');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::post("/profile-upload", [LoginController::class, 'uploadProfile'])->name("profile.upload");
    Route::get('/user-details', [LoginController::class, 'userDetails'])->name('user.details');


    Route::group(['prefix' => "wishlist"], function () {
        Route::get('/', [WishlistController::class, 'getWishlist'])->name('wishlist');
        Route::post('/', [WishlistController::class, 'addWishlist'])->name('wishlist.add');
    });

    Route::post('/call-request', [EnquiryController::class, 'callRequest'])->name('enquiry');


    Route::group(['prefix' => 'refer-earn'], function () {
        Route::get("/wallet", [ReferEarnController::class, 'getWallet'])->name('refer.wallet');
        Route::post("/", [ReferEarnController::class, 'addRefer'])->name('refer.add');
        Route::get('/', [ReferEarnController::class, 'getReferDetails'])->name('refer.details');
        Route::get('/refer-history', [ReferEarnController::class, 'walletLogs'])->name('refer.wallethistory');
        Route::post('redeem-point', [ReferEarnController::class, 'redeemPoint'])->name('refer.redeempoint');
        Route::post('redeem-request', [ReferEarnController::class, 'redeemRequest'])->name('refer.request.redeem');
        Route::get('refer-list', [ReferEarnController::class, 'referList'])->name('refer.refers.list');
    });

    Route::group(['prefix' => 'history'], function () {
        Route::get('/course', [HistoryController::class, 'courseRequestHistory'])->name('history.course');
        Route::get('/service', [HistoryController::class, 'serviceRequestHistory'])->name('history.service');
        Route::get('/call-request', [HistoryController::class, 'getCallRequest'])->name("history.callrequest");
        Route::get('/check-course-status/{id}', [HistoryController::class, 'checkCourseStatus'])->name('history.checkcoursestatus');
        Route::get('/remove-course/{id}', [CourseController::class, 'deleteAdmissionRequest'])->name('remove.course');
        // Route::get('course-request', [HistoryController::class, 'courseCallRequest'])->name('history.course.callrequest');
        // Route::get('university-request', [HistoryController::class, 'universityCallRequest'])->name('history.university.callrequest');
    });

    Route::group(['prefix' => 'notification'], function () {
        Route::get('/', [NotificationController::class, 'getNotification'])->name('notification');
        Route::post('/open', [NotificationController::class, 'openNotification'])->name('notification.open');
    });

    Route::group(['prefix' => 'bank-accounts'], function () {
        Route::get('/', [BankaccountController::class, 'getBankAccounts'])->name('bank.accounts');
        Route::post('/', [BankaccountController::class, 'addBankAccount'])->name('bank.account.add');
    });

    Route::post('/push-notification', [NotificationController::class, 'pushNotifcation']);
});
