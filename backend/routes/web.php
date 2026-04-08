<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminPagesController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PropertyController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');

Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login.form');
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('auth.admin.login.form');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:auth-login')->name('auth.login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register.form');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:auth-register')->name('auth.register');
Route::get('/verify/{user}', [AuthController::class, 'showVerify'])->name('auth.verify.form');
Route::post('/verify/{user}', [AuthController::class, 'verify'])->middleware('throttle:auth-otp')->name('auth.verify');
Route::post('/verify/{user}/resend', [AuthController::class, 'resendOtp'])->middleware('throttle:auth-otp')->name('auth.verify.resend');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

Route::middleware('user.auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/wallet', [PaymentController::class, 'show'])->name('wallet.show');
    Route::post('/wallet/purchase', [PaymentController::class, 'initiate'])->middleware('throttle:payment-initiate')->name('wallet.purchase');
    Route::get('/wallet/debug/esewa', [PaymentController::class, 'debugEsewa'])->name('wallet.debug-esewa');
    Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');
    Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->whereNumber('property')->name('properties.edit');
    Route::put('/properties/{property}', [PropertyController::class, 'update'])->whereNumber('property')->name('properties.update');
    Route::post('/properties/{property}/refresh', [PropertyController::class, 'refresh'])->whereNumber('property')->name('properties.refresh');
    Route::post('/properties/{property}/availability', [PropertyController::class, 'updateAvailability'])->whereNumber('property')->name('properties.availability');
    Route::post('/properties/{property}/unlock-details', [PropertyController::class, 'unlockDetails'])->whereNumber('property')->name('properties.unlock-details');
    Route::post('/properties/{property}/contact-owner', [PropertyController::class, 'contactOwner'])->whereNumber('property')->name('properties.contact-owner');
    Route::post('/properties/{property}/boost', [PropertyController::class, 'boost'])->whereNumber('property')->name('properties.boost');
    Route::post('/properties/{property}/favorite', [PropertyController::class, 'toggleFavorite'])->whereNumber('property')->name('properties.favorite');
});

Route::middleware('admin.auth')->group(function () {
    Route::get('/admin', AdminDashboardController::class)->name('admin.dashboard');
    Route::get('/admin/properties', [AdminPagesController::class, 'properties'])->name('admin.properties.index');
    Route::get('/admin/users', [AdminPagesController::class, 'users'])->name('admin.users.index');
    Route::get('/admin/transactions', [AdminPagesController::class, 'transactions'])->name('admin.transactions.index');
    Route::get('/admin/analytics', [AdminPagesController::class, 'analytics'])->name('admin.analytics.index');
    Route::get('/admin/coins', [AdminPagesController::class, 'coins'])->name('admin.coins.index');
    Route::get('/admin/settings', [AdminPagesController::class, 'settings'])->name('admin.settings.index');
    Route::post('/admin/coin-packages', [AdminController::class, 'storeCoinPackage'])->name('admin.coin-packages.store');
    Route::put('/admin/coin-packages/{package}', [AdminController::class, 'updateCoinPackage'])->whereNumber('package')->name('admin.coin-packages.update');
    Route::post('/admin/coin-packages/{package}/status', [AdminController::class, 'toggleCoinPackageStatus'])->whereNumber('package')->name('admin.coin-packages.status');
    Route::post('/admin/properties/{property}/approve', [AdminController::class, 'approve'])->name('admin.properties.approve');
    Route::post('/admin/properties/{property}/reject', [AdminController::class, 'reject'])->name('admin.properties.reject');
    Route::post('/admin/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
    Route::post('/admin/users/{user}/adjust-coins', [AdminController::class, 'adjustCoins'])->name('admin.users.adjust-coins');
    Route::post('/admin/users/{user}/access', [AdminController::class, 'updateUserAccess'])->name('admin.users.update-access');
});

Route::get('/payments/esewa/success', [PaymentController::class, 'esewaSuccess'])->name('payments.esewa.success');
Route::get('/payments/esewa/failure', [PaymentController::class, 'esewaFailure'])->name('payments.esewa.failure');
Route::get('/payments/khalti/callback', [PaymentController::class, 'khaltiCallback'])->name('payments.khalti.callback');

Route::get('/properties/{property}', [PropertyController::class, 'show'])->whereNumber('property')->name('properties.show');
