<?php

use App\Http\Controllers\Admin\AccommodationController;
use App\Http\Controllers\Admin\AdmissionRequestController;
use App\Http\Controllers\Admin\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UniversityManagementController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ServiceApplicationController;
use App\Http\Controllers\Admin\StateController;
use App\Http\Controllers\Admin\AffiliationController;
use App\Http\Controllers\Admin\ForgotPasswordController;
use App\Http\Controllers\Admin\PrivacyPolicyController;
use App\Http\Controllers\Admin\StreamController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\CourseTypeController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ReferController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TermController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\ExpenseController;
use App\Models\ExpansesCategory;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('admin/layout/app', function () {
    return view('admin/layout/app');
});
Route::get('/', [LoginController::class, 'index'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::get('logout', [LoginController::class, 'logout']);

//forgot password
Route::get('forget-password', [ForgotPasswordController::class, 'showForgetPasswordForm'])->name('forget.password.get');
Route::post('forget-password', [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('forget.password.post');
Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');
Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');

Route::get('terms-and-services', [TermController::class, 'getTerms'])->name('get.terms');
Route::get('privacy-policies', [TermController::class, 'getPrivacy'])->name('get.privacypolicy');

Route::group(['middleware' => ['auth', 'check_user_status']], function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [LoginController::class, 'profileChange']);
    Route::post('/profile-update', [LoginController::class, 'profileUpdate']);
    Route::post('/profile-data-update', [LoginController::class, 'profileDataUpdate']);
    Route::post('/change-password', [LoginController::class, 'changePassword']);
    Route::get('/privacy-policy', [PrivacyPolicyController::class, 'privacyPolicy']);
    Route::post('/privacy-policy-update/{id}', [PrivacyPolicyController::class, 'privacyPolicyUpdate']);
    // Route::get('/expense-category', [ExpenseCategoryController::class, 'index'])->name('expenseCategory.index');
    // Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');


    Route::group(['prefix' => 'suppliers'], function () {
        Route::get('/', [SupplierController::class, 'index']);
        Route::post('supplier-create', [SupplierController::class, 'store']);
        Route::get('/getData', [SupplierController::class, 'getData'])->name('supplier.getData');
        Route::get('supplier-delete/{id}', [SupplierController::class, 'destroy']);
        Route::get('supplier-edit/{id}', [SupplierController::class, 'edit']);
        Route::post('supplier-update/{id}', [SupplierController::class, 'update']);
        Route::post('status-change', [SupplierController::class, 'changeStatus']);
 
    });

    Route::group(['prefix' => 'customers'], function () {
        Route::get('/', [CustomerController::class, 'index']);
        Route::post('customer-create', [CustomerController::class, 'store']);
        Route::get('/getData', [CustomerController::class, 'getData'])->name('customer.getData');
        Route::get('customer-delete/{id}', [CustomerController::class, 'destroy']);
        Route::get('customer-edit/{id}', [CustomerController::class, 'edit']);
        Route::post('customer-update/{id}', [CustomerController::class, 'update']);
        Route::post('status-change', [CustomerController::class, 'changeStatus']);
 
    });
    Route::prefix("user")->group(function () {
        Route::get('/', [UserController::class, 'index']);
        Route::post('user-create', [UserController::class, 'store']);
        Route::get('user-delete/{id}', [UserController::class, 'delete']);
        Route::get('user-edit/{id}', [UserController::class, 'edit']);
        Route::post('user-update/{id}', [UserController::class, 'update']);
        Route::post('status-change', [UserController::class, 'changeStatus']);
    });

    Route::group(['prefix' => 'accommodation'], function () {
        Route::get("/", [AccommodationController::class, 'index'])->name('accommodations');
        Route::get("/getData", [AccommodationController::class, 'getData'])->name('accommodation.getData');
        Route::post("/", [AccommodationController::class, 'addAccommodation'])->name('accommodation.add');
        Route::post("/change-status", [AccommodationController::class, 'changeStatus'])->name('accommodation.status');
        Route::get('/{id}', [AccommodationController::class, 'getAccommodation'])->name('accommodation.getbyid');
        Route::delete('/{id}', [AccommodationController::class, 'delete'])->name('accommodation.delete');
    });
    Route::group(['prefix' => 'settings'], function () {
        Route::get("/", [SettingsController::class, 'index'])->name('settings.index');
        Route::post("/application/update", [SettingsController::class, 'updateSettings']);
        Route::post("/prefix/update", [SettingsController::class, 'updatePrefix']);
        Route::post("/email/update", [SettingsController::class, 'updateEmail']);
    });

    Route::prefix("currency")->group(function () {
        Route::get('/', [CurrencyController::class, 'index'])->name('currency.index');
        Route::post('create', [CurrencyController::class, 'store']);
        Route::get('edit/{id}', [CurrencyController::class, 'edit']);
        Route::post('update/{id}', [CurrencyController::class, 'update']);
        Route::post('status-change', [CurrencyController::class, 'changeStatus']);
        Route::get('delete/{id}', [CurrencyController::class, 'destroy']);
    });

    Route::prefix("warehouse")->group(function () {
        Route::get('/', [WarehouseController::class, 'index'])->name('warehouse.index');
        Route::post('create', [WarehouseController::class, 'store']);
        Route::get('edit/{id}', [WarehouseController::class, 'edit']);
        Route::post('update/{id}', [WarehouseController::class, 'update']);
        Route::post('status-change', [WarehouseController::class, 'changeStatus']);
        Route::get('delete/{id}', [WarehouseController::class, 'destroy']);
    });

    Route::prefix("expense-category")->group(function () {
        Route::get('/', [ExpenseCategoryController::class, 'index']);
        Route::post('create', [ExpenseCategoryController::class, 'store']);
        Route::get('edit/{id}', [ExpenseCategoryController::class, 'edit']);
        Route::post('update/{id}', [ExpenseCategoryController::class, 'update']);
        Route::post('status-change', [ExpenseCategoryController::class, 'changeStatus']);
        Route::get('delete/{id}', [ExpenseCategoryController::class, 'destroy']);
    });

    Route::prefix("expenses")->group(function () {
        Route::get('/', [ExpenseController::class, 'index']);
        Route::get('/{id}', [ExpenseController::class, 'view']);
        Route::post('create', [ExpenseController::class, 'store']);
        Route::get('edit/{id}', [ExpenseController::class, 'edit']);
        Route::post('update/{id}', [ExpenseController::class, 'update']);
        Route::post('status-change', [ExpenseController::class, 'changeStatus']);
        Route::get('delete/{id}', [ExpenseController::class, 'destroy']);
    });

    Route::group(['prefix' => 'university-management'], function () {
        Route::get('/', [UniversityManagementController::class, 'index'])->name('university.index');
        Route::get('/getData', [UniversityManagementController::class, 'getData'])->name('university.getData');
        Route::get('/{id}', [UniversityManagementController::class, 'getUniversityById'])->name('university.get');
        Route::post('/', [UniversityManagementController::class, 'addUniversity'])->name('university.add');
        Route::post('/change-status', [UniversityManagementController::class, 'changeStatus'])->name('university.status');
        Route::delete('/{id}', [UniversityManagementController::class, 'deleteUniversity'])->name('university.delete');
    });

    Route::prefix("gallery")->group(function () {
        Route::get('/', [GalleryController::class, 'index']);
        Route::post('gallery-create', [GalleryController::class, 'store']);
        Route::get('image-delete/{id}', [GalleryController::class, 'destroy']);
        Route::post('status-change', [GalleryController::class, 'changeStatus']);
    });
    Route::prefix("affiliations")->group(function () {
        Route::get('/', [AffiliationController::class, 'index']);
        Route::post('affiliation-create', [AffiliationController::class, 'store']);
        Route::get('affiliation-delete/{id}', [AffiliationController::class, 'destroy']);
        Route::get('affiliation-edit/{id}', [AffiliationController::class, 'edit']);
        Route::post('affiliation-update/{id}', [AffiliationController::class, 'update']);
        Route::post('status-change', [AffiliationController::class, 'changeStatus']);
    });

    Route::prefix("university-enquiry")->group(function () {
        Route::get('/', [EnquiryController::class, 'universityEnquiry']);
        Route::post('status-change', [EnquiryController::class, 'changeUniversityEnquiryStatus']);
    });

    Route::prefix("country")->group(function () {
        Route::get('/', [CountryController::class, 'index']);
        Route::get('/country-details', [CountryController::class, 'indexCountryDetail']);
        Route::post('country-create', [CountryController::class, 'store']);
        Route::get('country-delete/{id}', [CountryController::class, 'destroy']);
        Route::get('/edit_country_details/{id}', [CountryController::class, 'editCountryIndex']);
        Route::post('country-update/{id}', [CountryController::class, 'update']);
        Route::post('status-change', [CountryController::class, 'changeStatus']);
    });
    Route::prefix("state")->group(function () {
        Route::get('/', [StateController::class, 'index']);
        Route::post('state-create', [StateController::class, 'store']);
        Route::get('state-delete/{id}', [StateController::class, 'destroy']);
        Route::get('state-edit/{id}', [StateController::class, 'edit']);
        Route::post('state-update/{id}', [StateController::class, 'update']);
        Route::post('status-change', [StateController::class, 'changeStatus']);
    });
    Route::prefix("role-permission")->group(function () {
        Route::get('/', [RoleController::class, 'index']);
        Route::post('role-create', [RoleController::class, 'store']);
        Route::get('role-edit/{id}', [RoleController::class, 'edit']);
        Route::post('role-update/{id}', [RoleController::class, 'update']);
        Route::get('role-delete/{id}', [RoleController::class, 'delete']);
    });
    

    Route::prefix("course")->group(function () {
        Route::get('/', [CourseController::class, 'index']);
        Route::get('/getData', [CourseController::class, 'getData'])->name('courses.getData');
        Route::get('/course-create', [CourseController::class, 'create']);
        Route::get('/get-university', [CourseController::class, 'getUniversity']);
        Route::post('/course-store', [CourseController::class, 'store']);
        Route::post('/course-status-change', [CourseController::class, 'changeStatus']);
        Route::get('/course-edit/{id}', [CourseController::class, 'edit']);
        Route::post('/course-update/{id}', [CourseController::class, 'update']);
        Route::get('/course-delete/{id}', [CourseController::class, 'destroy']);
    });

    Route::group(['prefix' => 'courses-type'], function () {
        Route::get('/', [CourseTypeController::class, 'index'])->name('course_type');
        Route::get("/getData", [CourseTypeController::class, 'getData'])->name('coursetype.getData');
        Route::post('/', [CourseTypeController::class, 'addCourseType'])->name('coursetype.add');
        Route::get('/{id}', [CourseTypeController::class, 'getCoureType'])->name('coursetype.get');
        Route::delete('/{id}', [CourseTypeController::class, 'delete'])->name('coursetype.delete');
        Route::post('/change-status', [CourseTypeController::class, 'changeStatus'])->name('university.status');
    });

    Route::prefix("stream")->group(function () {
        Route::get('/', [StreamController::class, 'index']);
        Route::post('/stream-store', [StreamController::class, 'store']);
        Route::post('/stream-status-change', [StreamController::class, 'changeStatus']);
        Route::get('/stream-edit/{id}', [StreamController::class, 'edit']);
        Route::post('/stream-update/{id}', [StreamController::class, 'update']);
        Route::get('/stream-delete/{id}', [StreamController::class, 'destroy']);
    });

    Route::prefix("admission")->group(function () {
        Route::get('/', [AdmissionRequestController::class, 'index']);
        Route::get('/{id}', [AdmissionRequestController::class, 'view']);
        Route::post('status-change', [AdmissionRequestController::class, 'changeStatusRequest']);
    });

    Route::prefix("enquiry")->group(function () {
        Route::get('/', [EnquiryController::class, 'courseEnquiry']);
        Route::post('status-change', [EnquiryController::class, 'changeCourseEnquiryStatus']);
    });

    Route::prefix("service")->group(function () {
        Route::get('/', [ServiceController::class, 'index'])->name('service.index');
        Route::get('/add-service', [ServiceController::class, 'addService']);
        Route::post('/create', [ServiceController::class, 'store']);
        Route::get('/edit/{id}', [ServiceController::class, 'edit']);
        Route::post('/update/{id}', [ServiceController::class, 'update']);
        Route::get('/delete/{id}', [ServiceController::class, 'destroy']);
        Route::post('/status-change', [ServiceController::class, 'changeStatus']);
    });

    Route::prefix("application-service")->group(function () {
        Route::get('/', [ServiceApplicationController::class, 'index']);
        Route::get('/{id}', [ServiceApplicationController::class, 'view']);
        Route::post('status-change', [ServiceApplicationController::class, 'changeStatusRequest']);
    });

    Route::group(['prefix' => 'customers'], function () {
        Route::get('/', [CustomerController::class, 'index'])->name('customer.index');
        Route::get('/getData', [CustomerController::class, 'getData'])->name('customer.getData');
        Route::get('/{id}', [CustomerController::class, 'viewDetails'])->name('customer.view');
    });

    Route::group(['prefix' => 'app-banner'], function () {
        Route::get('/', [BannerController::class, 'index'])->name('app.banner');
        Route::get("/getData", [BannerController::class, 'getData'])->name('banner.getData');
        Route::post('/', [BannerController::class, 'addBanner'])->name('app.banner.add');
        Route::get('/{id}', [BannerController::class, 'getBannerDetail'])->name('app.banner.get');
        Route::post('status-change', [BannerController::class, 'changeStatus'])->name('banner.status');
        Route::delete('/{id}', [BannerController::class, 'delete'])->name('banner.delete');
    });

    Route::group(['prefix' => "refer-and-earn"], function () {
        Route::get('/', [ReferController::class, 'index'])->name('refer.index');
        Route::get('/getData', [ReferController::class, 'getData'])->name('refer.getData');
        Route::get('/view/{id}', [ReferController::class, 'viewDetails'])->name('refer.view');
        Route::post('/store-points', [ReferController::class, 'storePoints']);
        Route::post('/store-redeem-points', [ReferController::class, 'storeRedeemPoints']);
        Route::get('/getredeem-request-data', [ReferController::class, 'redeemRequestData'])->name('refer.redeem.getData');
        Route::post('redeem-accept', [ReferController::class, 'redeemAccept'])->name('redeem.accept');
        Route::post('reject-redeem', [ReferController::class, 'rejectRedeem'])->name('redeem.reject');
        Route::post('verify-bank-account', [ReferController::class, 'verifyBankAccount'])->name('verify.bank.account');
        Route::post('/refer-status-change', [ReferController::class, 'statusChange'])->name('refer.statuschange');
        Route::post('/edit-wallet-point', [ReferController::class, 'walletPoint'])->name('edit.wallet.point');
    });

    Route::group(['prefix' => 'announcements'], function () {
        Route::get('/', [AnnouncementController::class, 'index'])->name('announcements');
        Route::get('/getData', [AnnouncementController::class, 'getData'])->name('announcement.getData');
        Route::post('/', [AnnouncementController::class, 'addAnnouncement'])->name('announcement.add');
        Route::delete('/{id}', [AnnouncementController::class, 'delete'])->name('announcement.delete');
    });
});
