<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminController::class, 'loginForm'])->name('login');
    Route::post('login', [AdminController::class, 'login'])->name('login.submit');
    Route::post('logout', [AdminController::class, 'logout'])->name('logout');
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('categories', [AdminController::class, 'categories'])->name('categories');
    Route::get('categories/create', [AdminController::class, 'categoryCreate'])->name('categories.create');
    Route::post('categories', [AdminController::class, 'categoryStore'])->name('categories.store');
    Route::get('categories/{category}/edit', [AdminController::class, 'categoryEdit'])->name('categories.edit');
    Route::put('categories/{category}', [AdminController::class, 'categoryUpdate'])->name('categories.update');
    Route::delete('categories/{category}', [AdminController::class, 'categoryDelete'])->name('categories.delete');
    Route::get('downloads', [AdminController::class, 'downloads'])->name('downloads');
    Route::get('downloads/create', [AdminController::class, 'downloadCreate'])->name('downloads.create');
    Route::post('downloads', [AdminController::class, 'downloadStore'])->name('downloads.store');
    Route::get('downloads/{download}/edit', [AdminController::class, 'downloadEdit'])->name('downloads.edit');
    Route::put('downloads/{download}', [AdminController::class, 'downloadUpdate'])->name('downloads.update');
    Route::delete('downloads/{download}', [AdminController::class, 'downloadDelete'])->name('downloads.delete');
});
