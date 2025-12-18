<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\WebSecurityController;
use App\Http\Controllers\EncryptionController;
use App\Http\Controllers\SecurityDemoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Web Security Course Pages
Route::get('/mini-test', [WebSecurityController::class, 'miniTest'])->name('mini-test');
Route::post('/mini-test/add-question', [WebSecurityController::class, 'addQuestion'])->name('mini-test.add-question');
Route::post('/mini-test/submit', [WebSecurityController::class, 'submitTest'])->name('mini-test.submit');
Route::get('/products-catalog', [WebSecurityController::class, 'productsCatalog'])->name('products-catalog');
Route::get('/calculator', [WebSecurityController::class, 'calculator'])->name('calculator');
Route::get('/gpa-simulator', [WebSecurityController::class, 'gpaSimulator'])->name('gpa-simulator');
Route::get('/encryption-tools', [EncryptionController::class, 'index'])->name('encryption-tools');
Route::post('/encryption-tools/encrypt', [EncryptionController::class, 'encryptFile'])->name('encryption.encrypt');
Route::post('/encryption-tools/decrypt', [EncryptionController::class, 'decryptFile'])->name('encryption.decrypt');
Route::get('/encryption-tools/test', [EncryptionController::class, 'testEncryption'])->name('encryption.test');

// Security Demos
Route::get('/security-demos', [SecurityDemoController::class, 'index'])->name('security.demos');
Route::get('/sql-injection-demo', [SecurityDemoController::class, 'sqlInjectionDemo'])->name('security.sql-injection');
Route::get('/sql-injection-secure-demo', [SecurityDemoController::class, 'sqlInjectionSecureDemo'])->name('security.sql-injection-secure');
Route::get('/xss-demo', [SecurityDemoController::class, 'xssDemo'])->name('security.xss');
Route::get('/xss-secure-demo', [SecurityDemoController::class, 'xssSecureDemo'])->name('security.xss-secure');
Route::get('/reflected-xss-demo', [SecurityDemoController::class, 'reflectedXssDemo'])->name('security.reflected-xss');
Route::get('/dom-xss-demo', [SecurityDemoController::class, 'domXssDemo'])->name('security.dom-xss');
Route::get('/unsafe-sql-demo', [SecurityDemoController::class, 'unsafeSqlDemo'])->name('security.unsafe-sql');
Route::get('/collect', [SecurityDemoController::class, 'collect'])->name('security.collect');

// Google Login Routes
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Dashboard & Profile routes
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Products CRUD
    Route::resource('products', ProductController::class)->except(['show']);

    // Checkout (Buy)
    Route::post('/checkout/{product}', [CheckoutController::class, 'store'])->name('checkout');

    // Orders view (Admin only)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

    // Admin routes
    Route::middleware(['admin'])->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
        Route::get('/admin/customers', [AdminController::class, 'customers'])->name('admin.customers');
        Route::get('/admin/employees', [AdminController::class, 'employees'])->name('admin.employees');
        Route::get('/admin/add-employee', [AdminController::class, 'addEmployeeForm'])->name('admin.addEmployeeForm');
        Route::post('/admin/add-credit', [AdminController::class, 'addCredit'])->name('admin.addCredit');
        Route::post('/admin/add-employee', [AdminController::class, 'addEmployee'])->name('admin.addEmployee');
        Route::delete('/admin/employee/{employee}', [AdminController::class, 'deleteEmployee'])->name('admin.deleteEmployee');
    });
});

require __DIR__.'/auth.php';