<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Middleware\CustomerAuth;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('home');
});

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // CRUD Kategori (Bagian Ariel)
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Nanti Zulfa menambahkan Route::resource untuk shoes, customers, dan orders di sini
    Route::resource('shoes', \App\Http\Controllers\ShoeController::class)->except(['show']);
    Route::resource('customers', \App\Http\Controllers\CustomerController::class)->except(['show']);
    Route::resource('orders', \App\Http\Controllers\OrderController::class);
});
Route::prefix('toko')->name('shop.')->group(function () {
    // publik
    Route::get('/', [ShopController::class, 'index'])->name('index');

    // login & register pelanggan
    Route::get('/masuk', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [CustomerAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    Route::get('/daftar', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [CustomerAuthController::class, 'register'])->middleware('throttle:10,1')->name('register.submit');

    // wajib login pelanggan
    Route::middleware(CustomerAuth::class)->group(function () {
        Route::post('/keluar', [CustomerAuthController::class, 'logout'])->name('logout');
        Route::get('/pesan/{shoe}', [ShopController::class, 'create'])->name('create');
        Route::post('/pesan/{shoe}', [ShopController::class, 'store'])->name('store');
        Route::get('/pesanan-saya', [ShopController::class, 'myOrders'])->name('orders');
    });
});
