<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDealOfDayController;
use App\Http\Controllers\Admin\AdminHeroSliderController;
use App\Http\Controllers\Admin\AdminInventoryController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminVendorController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\Auth\LoginController as AdminLoginController;
use App\Http\Controllers\Customer\Auth\ForgotPasswordController as CustomerForgotPasswordController;
use App\Http\Controllers\Customer\Auth\LoginController as CustomerLoginController;
use App\Http\Controllers\Customer\Auth\ResetPasswordController as CustomerResetPasswordController;
use App\Http\Controllers\Customer\Auth\VerificationController as CustomerVerificationController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CategoryController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\PaymentController;
use App\Http\Controllers\Customer\VendorController;
use App\Http\Controllers\Vendor\Auth\LoginController as VendorLoginController;
use App\Http\Controllers\Vendor\VendorCategoryController;
use App\Http\Controllers\Vendor\VendorDashboardController;
use App\Http\Controllers\Vendor\VendorProductController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index']);
Route::get('/products', [HomeController::class, 'products'])->name('products.all');
Route::get('/product/{product}', [HomeController::class, 'show'])->name('product.show');
Route::get('/api/popup-content', [HomeController::class, 'getPopupContent'])->name('popup.content');


Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

//Route::middleware('customer.auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');

    Route::post('/payment/process/{order}', [PaymentController::class, 'processPayment'])->name('payment.process');
    Route::get('/payment/success/{order}', [PaymentController::class, 'success'])->name('payment.success');
    Route::get('/payment/failed/{order}', [PaymentController::class, 'failed'])->name('payment.failed');
//});

// Customer Vendor Routes
Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.all');
Route::get('/vendor/{vendor}', [VendorController::class, 'show'])->name('vendors.show');

// Customer Category Routes
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.all');
Route::get('/category/{category}', [CategoryController::class, 'show'])->name('categories.show');

// Customer Deals Routes
Route::get('/deals', [\App\Http\Controllers\Customer\DealController::class, 'index'])->name('deals.all');
Route::get('/deal/{deal}', [\App\Http\Controllers\Customer\DealController::class, 'show'])->name('deals.show');

// Customer Authentication Routes
Route::get('/login', [CustomerLoginController::class, 'showLoginForm'])->name('customer.login.form')->middleware('customer.guest');
Route::post('/login', [CustomerLoginController::class, 'login'])->name('customer.login')->middleware('customer.guest');
Route::get('/register', [CustomerLoginController::class, 'showRegisterForm'])->name('customer.register.form')->middleware('customer.guest');
Route::post('/register', [CustomerLoginController::class, 'register'])->name('customer.register')->middleware('customer.guest');
Route::post('/logout', [CustomerLoginController::class, 'logout'])->name('customer.logout')->middleware('customer.auth');

// Customer Email Verification Routes
Route::get('/email/verify', [CustomerVerificationController::class, 'notice'])->name('customer.verification.notice')->middleware('customer.auth');
Route::get('/email/verify/{id}/{hash}', [CustomerVerificationController::class, 'verify'])->name('customer.verification.verify')->middleware(['customer.auth', 'signed', 'throttle:6,1']);
Route::post('/email/verification-notification', [CustomerVerificationController::class, 'resend'])->name('customer.verification.resend')->middleware(['customer.auth', 'throttle:6,1']);

// Customer Password Reset Routes
Route::get('/forgot-password', [CustomerForgotPasswordController::class, 'showLinkRequestForm'])->name('customer.password.request')->middleware('customer.guest');
Route::post('/forgot-password', [CustomerForgotPasswordController::class, 'sendResetLinkEmail'])->name('customer.password.email')->middleware('customer.guest');
Route::get('/reset-password/{token}', [CustomerResetPasswordController::class, 'showResetForm'])->name('customer.password.reset')->middleware('customer.guest');
Route::post('/reset-password', [CustomerResetPasswordController::class, 'reset'])->name('customer.password.update')->middleware('customer.guest');

Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login.form')->middleware('admin.guest');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login')->middleware('admin.guest');
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout')->middleware('admin.auth');
Route::middleware(['admin.auth', 'prevent.cross.guard:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/dashboard/chart-data', [AdminDashboardController::class, 'getChartData'])->name('admin.dashboard.chart-data');


    Route::prefix('admin/analytics')->name('admin.analytics.')->group(function () {
        Route::get('/', [AnalyticsController::class, 'index'])->name('index');

    });

Route::group(['prefix' => '/admin/vendor', 'as' => 'admin.vendor.'], function () {
        Route::get('/', [AdminVendorController::class, 'index'])->name('index');
        Route::get('/create', [AdminVendorController::class, 'create'])->name('create');
        Route::post('/', [AdminVendorController::class, 'store'])->name('store');
        Route::get('/{vendor}', [AdminVendorController::class, 'show'])->name('show');
        Route::get('/{vendor}/edit', [AdminVendorController::class, 'edit'])->name('edit');
        Route::put('/{vendor}', [AdminVendorController::class, 'update'])->name('update');
        Route::delete('/{vendor}', [AdminVendorController::class, 'destroy'])->name('destroy');
        Route::patch('/{vendor}/approve', [AdminVendorController::class, 'approve'])->name('approve');
        Route::patch('/{vendor}/reject', [AdminVendorController::class, 'reject'])->name('reject');
    });

    // Category routes
    Route::group(['prefix' => '/admin/category', 'as' => 'admin.category.'], function () {
        Route::get('/', [AdminCategoryController::class, 'index'])->name('index');
        Route::get('/pending', [AdminCategoryController::class, 'pending'])->name('pending');
        Route::get('/create', [AdminCategoryController::class, 'create'])->name('create');
        Route::post('/', [AdminCategoryController::class, 'store'])->name('store');
        Route::get('/{category}', [AdminCategoryController::class, 'show'])->name('show');
        Route::get('/{category}/edit', [AdminCategoryController::class, 'edit'])->name('edit');
        Route::put('/{category}', [AdminCategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [AdminCategoryController::class, 'destroy'])->name('destroy');
        Route::patch('/{category}/approve', [AdminCategoryController::class, 'approve'])->name('approve');
        Route::patch('/{category}/reject', [AdminCategoryController::class, 'reject'])->name('reject');
    });

    // Product routes
    Route::group(['prefix' => '/admin/product', 'as' => 'admin.product.'], function () {
        Route::get('/', [AdminProductController::class, 'index'])->name('index');
        Route::get('/pending', [AdminProductController::class, 'pending'])->name('pending');
        Route::get('/create', [AdminProductController::class, 'create'])->name('create');
        Route::post('/', [AdminProductController::class, 'store'])->name('store');
        Route::get('/{product}', [AdminProductController::class, 'show'])->name('show');
        Route::get('/{product}/edit', [AdminProductController::class, 'edit'])->name('edit');
        Route::put('/{product}', [AdminProductController::class, 'update'])->name('update');
        Route::delete('/{product}', [AdminProductController::class, 'destroy'])->name('destroy');
        Route::patch('/{product}/approve', [AdminProductController::class, 'approve'])->name('approve');
        Route::patch('/{product}/reject', [AdminProductController::class, 'reject'])->name('reject');
    });

    Route::get('/admin/activity',[ActivityController::class,'index'])->name('admin.activity');
    Route::get('/admin/activity/{id}', [ActivityController::class, 'show'])->name('admin.activity.show');
    Route::delete('/admin/activity/{id}', [ActivityController::class, 'destroy'])->name('admin.activity.destroy');


    // Order routes
    Route::group(['prefix' => '/admin/orders', 'as' => 'admin.orders.'], function () {
        Route::get('/', [AdminOrderController::class, 'index'])->name('index');
        Route::get('/export', [AdminOrderController::class, 'export'])->name('export');
        Route::get('/{order}', [AdminOrderController::class, 'show'])->name('show');
        Route::get('/{order}/edit', [AdminOrderController::class, 'edit'])->name('edit');
        Route::put('/{order}', [AdminOrderController::class, 'update'])->name('update');
        Route::delete('/{order}', [AdminOrderController::class, 'destroy'])->name('destroy');
        Route::patch('/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('update-status');
    });

    // Inventory routes
    Route::group(['prefix' => '/admin/inventory', 'as' => 'admin.inventory.'], function () {
        Route::get('/', [AdminInventoryController::class, 'index'])->name('index');
        Route::get('/export', [AdminInventoryController::class, 'exportInventory'])->name('export');
        Route::get('/low-stock', [AdminInventoryController::class, 'lowStockReport'])->name('low-stock');
        Route::get('/value', [AdminInventoryController::class, 'inventoryValue'])->name('value');
        Route::get('/{product}', [AdminInventoryController::class, 'show'])->name('show');
        Route::get('/{product}/edit', [AdminInventoryController::class, 'edit'])->name('edit');
        Route::put('/{product}', [AdminInventoryController::class, 'update'])->name('update');
        Route::post('/{product}/stock-adjustment', [AdminInventoryController::class, 'stockAdjustment'])->name('stock-adjustment');
        Route::post('/bulk-stock-update', [AdminInventoryController::class, 'bulkStockUpdate'])->name('bulk-stock-update');
    });

    // Hero Slider routes
    Route::resource('/admin/hero_sliders', AdminHeroSliderController::class, [
        'as' => 'admin'
    ]);

    // Deal of Day routes
    Route::group(['prefix' => '/admin/deals', 'as' => 'admin.deals.'], function () {
        Route::get('/', [AdminDealOfDayController::class, 'index'])->name('index');
        Route::get('/create', [AdminDealOfDayController::class, 'create'])->name('create');
        Route::post('/', [AdminDealOfDayController::class, 'store'])->name('store');
        Route::get('/{deal}', [AdminDealOfDayController::class, 'show'])->name('show');
        Route::get('/{deal}/edit', [AdminDealOfDayController::class, 'edit'])->name('edit');
        Route::put('/{deal}', [AdminDealOfDayController::class, 'update'])->name('update');
        Route::delete('/{deal}', [AdminDealOfDayController::class, 'destroy'])->name('destroy');
        Route::patch('/{deal}/toggle-status', [AdminDealOfDayController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/product/{product}/details', [AdminDealOfDayController::class, 'getProductDetails'])->name('product.details');
    });
});


// Vendor Authentication Routes
Route::get('/vendors/login', [VendorLoginController::class, 'showLoginForm'])->name('vendor.login.form')->middleware('vendor.guest');
Route::post('/vendors/login', [VendorLoginController::class, 'login'])->name('vendor.login')->middleware('vendor.guest');
Route::post('/vendors/logout', [VendorLoginController::class, 'logout'])->name('vendor.logout')->middleware('vendor.auth');

Route::middleware(['vendor.auth', 'prevent.cross.guard:vendor'])->group(function () {
    Route::get('/vendors/dashboard', [VendorDashboardController::class, 'index'])->name('vendor.dashboard');

    // Vendor Category routes
    Route::group(['prefix' => '/vendors/category', 'as' => 'vendor.category.'], function () {
        Route::get('/', [VendorCategoryController::class, 'index'])->name('index');
        Route::get('/create', [VendorCategoryController::class, 'create'])->name('create');
        Route::post('/', [VendorCategoryController::class, 'store'])->name('store');
        Route::get('/{category}', [VendorCategoryController::class, 'show'])->name('show');
        Route::get('/{category}/edit', [VendorCategoryController::class, 'edit'])->name('edit');
        Route::put('/{category}', [VendorCategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [VendorCategoryController::class, 'destroy'])->name('destroy');
    });

    // Vendor Product routes
    Route::group(['prefix' => '/vendors/product', 'as' => 'vendor.product.'], function () {
        Route::get('/', [VendorProductController::class, 'index'])->name('index');
        Route::get('/create', [VendorProductController::class, 'create'])->name('create');
        Route::post('/', [VendorProductController::class, 'store'])->name('store');
        Route::get('/{product}', [VendorProductController::class, 'show'])->name('show');
        Route::get('/{product}/edit', [VendorProductController::class, 'edit'])->name('edit');
        Route::put('/{product}', [VendorProductController::class, 'update'])->name('update');
        Route::delete('/{product}', [VendorProductController::class, 'destroy'])->name('destroy');
    });
});

