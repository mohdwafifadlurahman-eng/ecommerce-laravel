<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

Route::get('/', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.dashboard');
    }

    if (Auth::guard('web')->check()) {
        return redirect()->route('user.dashboard');
    }

    return view('welcome');
})->name('login');

// Guest Route
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/post-register', [AuthController::class, 'post_register'])->name('post.register');

    Route::post('/post-login', [AuthController::class, 'login']);
});

// Admin Route
Route::middleware('admin')->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/admin/products', [ProductController::class, 'index'])->name('admin.product');
    Route::get('/admin/flash-sale', [ProductController::class, 'flashSale'])->name('admin.flash-sale');

    Route::get('/admin-logout', [AuthController::class, 'admin_logout'])
        ->name('admin.logout');

    Route::get('/products/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/products/store', [ProductController::class, 'store'])->name('product.store');
    Route::get('/admin/product/detail/{id}', [ProductController::class, 'detail'])->name('product.detail');
    Route::get('/products/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
    Route::post('/products/update/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::delete('/products/delete/{id}', [ProductController::class, 'delete'])->name('product.delete');

    Route::get('/admin/distributor', [DistributorController::class, 'index'])->name('admin.distributor');
    Route::get('/admin/distributor/create', [DistributorController::class, 'create'])->name('distributor.create');
    Route::post('/admin/distributor/store', [DistributorController::class, 'store'])->name('distributor.store');
    Route::get('/admin/distributor/edit/{id}', [DistributorController::class, 'edit'])->name('distributor.edit');
    Route::post('/admin/distributor/update/{id}', [DistributorController::class, 'update'])->name('distributor.update');
    Route::delete('/admin/distributor/delete/{id}', [DistributorController::class, 'delete'])->name('distributor.delete');
    Route::post('/admin/distributor/import', [DistributorController::class, 'import'])->name('distributor.import');
    Route::get('/admin/distributor/export', [DistributorController::class, 'export'])->name('distributor.export');

    Route::get('/history', [HistoryController::class, 'index'])->name('admin.history');
    Route::get('/history/detail/{id}', [HistoryController::class, 'detail'])->name('history.detail');
});

// User Route
Route::middleware('auth:web')->group(function () {
    Route::get('/user', [UserController::class, 'index'])->name('user.dashboard');

    Route::get('/user/product/detail/{id}', [UserController::class, 'detail_product'])->name('user.detail.product');
    Route::get('/user/purchase/{productId}/{userId}', [UserController::class, 'purchase'])->name('user.purchase');
    Route::get('/user/history/{id}', [UserController::class, 'history'])->name('user.history');
    Route::get('/user/history/detail/{id}', [UserController::class, 'detail_history'])->name('user.detail.history');

    Route::get('/user-logout', [AuthController::class, 'user_logout'])
        ->name('user.logout');
});