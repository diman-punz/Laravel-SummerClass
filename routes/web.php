<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
Use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProductController;
Use App\Http\Controllers\AdminController;
Use App\Http\Middleware\UserMiddleware;
Use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoginController;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::get('/service', [ServiceController::class,'index'])->name('service');
Route::get('/product', [ProductController::class, 'index'])->name('product');



Route::prefix('admin')->as('admin.')->group(function () {
    Route::controller(LoginController::class)->group(function () {
        Route::get('/login', 'index')->name('login.index');
        Route::post('/login', 'check')->name('login.check');
        Route::get('/logout', 'logout')->name('logout');
        // Route::get('/verification/{token}', 'verification')->name('login.verification');
    });
});

Route::prefix('admin')->middleware(UserMiddleware::class)->as('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

Route::prefix('users')
    ->as('users.')
    ->controller(UserController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{user}', 'edit')->name('edit');
        Route::put('/{user}', 'update')->name('update');
        Route::delete('/{user}', 'destroy')->name('destroy');
    });
});