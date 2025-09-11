<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingController;
use App\Models\Medicine;
use App\Models\Order;
use App\Http\Middleware\IsAdmin;

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// Registration Routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Redirect root to login
Route::get('/', fn () => redirect()->route('login'));

// Routes for authenticated users
Route::middleware(['auth'])->group(function () {

    /** -------------------------
     * Dashboard (All Users)
     * ------------------------- */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /** -------------------------
     * Admin Only Routes
     * ------------------------- */
    Route::middleware([IsAdmin::class])->group(function () {
        
        // Users management
        Route::prefix('users')->name('users.')->group(function () { 
            Route::get('/', [UserController::class, 'index'])->name('index'); // /users
            Route::patch('/{user}/verify', [UserController::class, 'verify'])->name('verify'); // /users/{user}/verify
            Route::get('/create', [UserController::class, 'create'])->name('create'); // /users/create
            Route::post('/store', [UserController::class, 'store'])->name('store');
            Route::patch('/{user}/reject', [UserController::class, 'reject'])->name('reject');
            Route::patch('/{user}/suspend', [UserController::class, 'suspend'])->name('suspend');
        });
        
        // Medicines management
        Route::prefix('medicines')->name('medicines.')->group(function () {
            Route::get('/', [MedicineController::class, 'index'])->name('index');
            Route::get('/create', [MedicineController::class, 'create'])->name('create');
            Route::post('/store', [MedicineController::class, 'store'])->name('store');
            Route::get('/edit/{medicine}', [MedicineController::class, 'edit'])->name('edit');
            Route::get('/detail/{medicine}', [MedicineController::class, 'show'])->name('show');
            Route::put('/update/{medicine}', [MedicineController::class, 'update'])->name('update');
            Route::delete('/delete/{medicine}', [MedicineController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [SettingController::class, 'index'])->name('index');
            Route::post('/store', [SettingController::class, 'store'])->name('store');
        });
    });

    /** -------------------------
     * User Only Routes (Orders)
     * ------------------------- */
    Route::prefix('orders')->name('orders.')->group(function () {
        // Keranjang & CRUD
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/create', [OrderController::class, 'create'])->name('create');
        Route::post('/store', [OrderController::class, 'store'])->name('store');
        Route::get('/edit/{order}', [OrderController::class, 'edit'])->name('edit');
        Route::put('/update/{order}', [OrderController::class, 'update'])->name('update');
        Route::delete('/delete/{order}', [OrderController::class, 'destroy'])->name('destroy');

        // Payment & receipt
        Route::get('/payment', [OrderController::class, 'payment'])->name('payment');
        Route::post('/payment/process', [OrderController::class, 'processPayment'])->name('processPayment');
        
        //chechkout
        Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');

        // History payment
        Route::get('/history', [OrderController::class, 'history'])->name('history');
        Route::delete('/history/delete/{transaction}', [OrderController::class, 'destroyTransaction'])->name('destroyTransaction');

        // Receipt
        Route::get('/receipt', [OrderController::class, 'receipt'])->name('receipt');
        Route::get('/receipt/print', [OrderController::class, 'printReceipt'])->name('printReceipt');

        // routes/web.php
    Route::view('/about', 'pages.about')->name('about');
    Route::view('/help', 'pages.help')->name('help');
    });
});
