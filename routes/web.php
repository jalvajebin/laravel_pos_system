<?php

use App\Exports\PurchaseExport;
use App\Exports\PurchaseReturnExport;
use App\Exports\SalesExport;
use App\Http\Controllers\Admin\BarcodeController;
use App\Http\Controllers\Admin\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ForgotPasswordController;
use App\Http\Controllers\Admin\PrivacyPolicyController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TermController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\PurchaseReturnController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\SaleReturnController;
use App\Http\Controllers\Admin\QuotationController;
use App\Http\Controllers\Admin\ReportController;
use App\Models\SaleReturn;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SalesController;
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

    Route::group(['prefix' => 'suppliers'], function () {
        Route::get('/', [SupplierController::class, 'index']);
        Route::post('supplier-create', [SupplierController::class, 'store']);
        Route::get('/getData', [SupplierController::class, 'getData'])->name('supplier.getData');
        Route::get('supplier-delete/{id}', [SupplierController::class, 'destroy']);
        Route::get('supplier-edit/{id}', [SupplierController::class, 'edit']);
        Route::post('supplier-update/{id}', [SupplierController::class, 'update']);
        Route::post('status-change', [SupplierController::class, 'changeStatus']);
        Route::post('import', [SupplierController::class, 'handleImport'])->name('import');
        Route::post('excel-import', [SupplierController::class, 'importWithMapping']);
    });

    Route::group(['prefix' => 'customers'], function () {
        Route::get('/', [CustomerController::class, 'index']);
        Route::post('customer-create', [CustomerController::class, 'store']);
        Route::get('/getData', [CustomerController::class, 'getData'])->name('customer.getData');
        Route::get('customer-delete/{id}', [CustomerController::class, 'destroy']);
        Route::get('customer-edit/{id}', [CustomerController::class, 'edit']);
        Route::post('customer-update/{id}', [CustomerController::class, 'update']);
        Route::post('status-change', [CustomerController::class, 'changeStatus']);
        Route::post('import-customer', [CustomerController::class, 'handleImport'])->name('customers.import');
        Route::post('customer-excel-import', [CustomerController::class, 'importWithMapping']);
    });

    Route::prefix("user")->group(function () {
        Route::get('/', [UserController::class, 'index']);
        Route::post('user-create', [UserController::class, 'store']);
        Route::get('user-delete/{id}', [UserController::class, 'delete']);
        Route::get('user-edit/{id}', [UserController::class, 'edit']);
        Route::post('user-update/{id}', [UserController::class, 'update']);
        Route::post('status-change', [UserController::class, 'changeStatus']);
    });


    Route::prefix("role-permission")->group(function () {
        Route::get('/', [RoleController::class, 'index']);
        Route::post('role-create', [RoleController::class, 'store']);
        Route::get('role-edit/{id}', [RoleController::class, 'edit']);
        Route::post('role-update/{id}', [RoleController::class, 'update']);
        Route::get('role-delete/{id}', [RoleController::class, 'delete']);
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

    Route::prefix("purchase")->group(function () {
        Route::get('/', [PurchaseController::class, 'index']);
        // Route::get('/getData', [CourseController::class, 'getData'])->name('courses.getData');
        Route::get('/search', [PurchaseController::class, 'search']);
        Route::get('/create', [PurchaseController::class, 'create']);
        Route::get('/product_fetch', [PurchaseController::class, 'productFetch']);
        // Route::get('/get-university', [CourseController::class, 'getUniversity']);
        // Route::post('/course-store', [CourseController::class, 'store']);
        // Route::post('/course-status-change', [CourseController::class, 'changeStatus']);
        // Route::get('/course-edit/{id}', [CourseController::class, 'edit']);
        // Route::post('/course-update/{id}', [CourseController::class, 'update']);
        // Route::get('/course-delete/{id}', [CourseController::class, 'destroy']);
    });

    Route::prefix("sales")->group(function () {
        Route::get('/', [SalesController::class, 'index']);
        // Route::get('/getData', [CourseController::class, 'getData'])->name('courses.getData');
        Route::get('/search', [SalesController::class, 'search']);
        Route::get('/create', [SalesController::class, 'create']);
        // Route::get('/get-university', [CourseController::class, 'getUniversity']);
        // Route::post('/course-store', [CourseController::class, 'store']);
        // Route::post('/course-status-change', [CourseController::class, 'changeStatus']);
        // Route::get('/course-edit/{id}', [CourseController::class, 'edit']);
        // Route::post('/course-update/{id}', [CourseController::class, 'update']);
        // Route::get('/course-delete/{id}', [CourseController::class, 'destroy']);
    });

    Route::prefix("gallery")->group(function () {
        Route::get('/', [GalleryController::class, 'index']);
        Route::post('gallery-create', [GalleryController::class, 'store']);
        Route::get('image-delete/{id}', [GalleryController::class, 'destroy']);
        Route::post('status-change', [GalleryController::class, 'changeStatus']);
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



    Route::prefix("user")->group(function () {
        Route::get('/', [UserController::class, 'index']);
        Route::post('user-create', [UserController::class, 'store']);
        Route::get('user-delete/{id}', [UserController::class, 'delete']);
        Route::get('user-edit/{id}', [UserController::class, 'edit']);
        Route::post('user-update/{id}', [UserController::class, 'update']);
        Route::post('status-change', [UserController::class, 'changeStatus']);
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

    Route::group(['prefix' => 'customers'], function () {
        Route::get('/', [CustomerController::class, 'index'])->name('customer.index');
        Route::get('/getData', [CustomerController::class, 'getData'])->name('customer.getData');
        Route::get('/{id}', [CustomerController::class, 'viewDetails'])->name('customer.view');
    });

    Route::group(['prefix' => 'categories'], function () {
        Route::get('/', [CategoryController::class, 'index'])->name('admin.category.index');
        Route::get("/getData", [CategoryController::class, 'getData'])->name('admin.category.getData');
        Route::post('/', [CategoryController::class, 'addCategory'])->name('category.add');
        Route::get('/{id}', [CategoryController::class, 'getCatById'])->name('admin.category.getbyid');
        Route::post('/change-status', [CategoryController::class, 'changeStatus'])->name('category.status');
        Route::delete('/{id}', [CategoryController::class, 'deleteCat'])->name('category.delete');
    });

    Route::group(['prefix' => 'products'], function () {
        Route::get('/', [ProductController::class, 'index'])->name('admin.product.index');
        Route::get('list-product', [ProductController::class, 'getAllProduct'])->name('admin.product.list');
        Route::get('/product-render/{id}', [ProductController::class, 'productRender'])->name('admin.product.render');
        Route::get('/getData', [ProductController::class, 'getData'])->name('admin.product.getData');
        Route::post('/', [ProductController::class, 'addProduct'])->name('admin.product.add');
        Route::get('/{id}', [ProductController::class, 'getProductById'])->name('admin.product.getbyid');
        Route::post('/change-status', [ProductController::class, 'changeStatus'])->name('admin.product.status');
        Route::delete('/{id}', [ProductController::class, 'deleteProduct'])->name('admin.product.delete');
    });

    Route::group(['prefix' => 'units'], function () {
        Route::get('/', [UnitController::class, 'index'])->name("admin.units.index");
        Route::get('/getData', [UnitController::class, 'getData'])->name('admin.units.getData');
        Route::post('/', [UnitController::class, 'createUnit'])->name('admin.units.add');
        Route::get('/{id}', [UnitController::class, 'getUnitById'])->name('admin.units.getbyid');
        Route::post('/change-status', [UnitController::class, 'changeStatus'])->name('admin.units.status');
        Route::delete("/{id}", [UnitController::class, 'deleteUnit'])->name('admin.units.delete');
    });

    Route::group(['prefix' => 'brands'], function () {
        Route::get('/', [BrandController::class, 'index'])->name('admin.brand.index');
        Route::get('/getData', [BrandController::class, 'getData'])->name('admin.brand.getData');
        Route::get("/{id}", [BrandController::class, 'getBrandById'])->name('admin.brand.getbyid');
        Route::post("/", [BrandController::class, 'addBrand'])->name('admin.brand.add');
        Route::post('/change-status', [BrandController::class, 'changeStatus'])->name('admin.brand.status');
        Route::delete('/{id}', [BrandController::class, 'deleteBrand'])->name('admin.brand.delete');
    });

    Route::group(['prefix' => "barcode"], function () {
        Route::post('/barcode-data', [BarcodeController::class, 'getBarcodeData'])->name("get.barcodedata");
        // Route::delete('/{id}', [BarcodeController::class, 'removeProduct'])->name('admin.product.remove');

    });

    Route::group(['prefix' => "sales"], function () {
        Route::get('/sales', [SaleController::class, 'index'])->name("admin.sales.index");
        Route::get('/getData', [SaleController::class, 'getData'])->name('admin.sales.getData');
        Route::post('/store', [SaleController::class, 'addSale'])->name('admin.sales.add');
        Route::get('/{id}', [SaleController::class, 'getSalesById'])->name('admin.sales.getbyid');
        Route::delete('/{id}', [SaleController::class, 'deleteSale'])->name('admin.sales.delete');
    });
    Route::group(['prefix' => "sale-returns"], function () {
        Route::get('/sale-returns', [SaleReturnController::class, 'index'])->name("admin.sale-returns.index");
        Route::get('/getData', [SaleReturnController::class, 'getData'])->name('admin.sale-returns.getData');
        Route::post('/store', [SaleReturnController::class, 'addSaleReturn'])->name('admin.sale-returns.add');
        Route::get('/{id}', [SaleReturnController::class, 'getSaleReturnById'])->name('admin.sale-returns.getbyid');
        Route::delete('/{id}', [SaleReturnController::class, 'deleteSaleReturn'])->name('admin.sale-returns.delete');
    });
    Route::group(['prefix' => "purchases"], function () {
        Route::get('/purchases', [PurchaseController::class, 'index'])->name("admin.purchases.index");
        Route::get('/getData', [PurchaseController::class, 'getData'])->name('admin.purchases.getData');
        Route::post('/store', [PurchaseController::class, 'addPurchase'])->name('admin.purchases.add');
        Route::get('/{id}', [PurchaseController::class, 'getPurchaseById'])->name('admin.purchases.getbyid');
        Route::delete('/{id}', [PurchaseController::class, 'deletePurchase'])->name('admin.purchases.delete');
    });
    Route::group(['prefix' => "purchase-returns"], function () {
        Route::get('/purchases', [PurchaseReturnController::class, 'index'])->name("admin.purchase-returns.index");
        Route::get('/getData', [PurchaseReturnController::class, 'getData'])->name('admin.purchase-returns.getData');
        Route::post('/store', [PurchaseReturnController::class, 'addPurchaseReturn'])->name('admin.purchase-returns.add');
        Route::get('/{id}', [PurchaseReturnController::class, 'getPurchaseReturnById'])->name('admin.purchase-returns.getbyid');
        Route::delete('/{id}', [PurchaseReturnController::class, 'deletePurchaseReturn'])->name('admin.purchase-returns.delete');
    });

    Route::group(['prefix' => "quotations"], function () {
        Route::get('/', [QuotationController::class, 'index'])->name("admin.quotations.index");
        Route::get('/getData', [QuotationController::class, 'getData'])->name('admin.quotations.getData');
        Route::post('/store', [QuotationController::class, 'addQuotation'])->name('admin.quotations.add');
        Route::get('/{id}', [QuotationController::class, 'getQuotationById'])->name('admin.quotations.getbyid');
        Route::post('/sales/store', [QuotationController::class, 'addQuatationSale'])->name('admin.quotation-sales.add');
        Route::get('/sales/{id}', [QuotationController::class, 'getSalesById'])->name('admin.quotation-sales.getbyid');
        Route::delete('/{id}', [QuotationController::class, 'deleteQuotation'])->name('admin.quotations.delete');
    });


    Route::group(['prefix' => "reports"], function () {
        Route::get('/', [ReportController::class, 'index'])->name("admin.reports.index");
        // Route::get('/sales', [ReportController::class, 'saleIndex'])->name("admin.sales-report.saleIndex");
        Route::get('/getSales', [ReportController::class, 'getSalesData'])->name('admin.sales-report.getSalesData');
        Route::get('/getSaleReturn', [ReportController::class, 'getSalesReturnData'])->name('admin.sale-return-report.getSalesReturnData');
        Route::get('/getPurchase', [ReportController::class, 'getPurchaseData'])->name('admin.purchase-report.getPurchaseData');
        Route::get('/getPurchaseReturn', [ReportController::class, 'getPurchaseReturnData'])->name('admin.purchase-return-report.getPurchaseReturnData');

    });

    Route::get('/export-sales', [ReportController::class, 'exportSales'])->name('sales.export');
    Route::get('/export-sales-return', [ReportController::class, 'exportSalesReturn'])->name('sale-return.export');
    Route::get('/export-purchase', [ReportController::class, 'exportPurchase'])->name('purchase.export');
    Route::get('/export-purchase-return', [ReportController::class, 'exportPurchaseReturn'])->name('purchase-return.export');



    // Route::get('/export-sales', function () {
    //     return Excel::download(new SalesExport, 'sales.xlsx');
    // });
    // Route::get('/export-sales-return', function () {
    //     return Excel::download(new SaleReturn(), 'sales-return.xlsx');
    // });
    // Route::get('/export-purchase', function () {
    //     return Excel::download(new PurchaseExport, 'purchase.xlsx');
    // });
    // Route::get('/export-purchase-return', function () {
    //     return Excel::download(new PurchaseReturnExport, 'purchase-return.xlsx');
    // });
    Route::group(['prefix' => 'print-barcode'], function () {
        Route::get('/', [BarcodeController::class, 'index'])->name('admin.print.index');
    });
});
