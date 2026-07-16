<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Frontend
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/downloads', [DownloadController::class, 'index'])->name('downloads.index');
Route::get('/category/{category}', [DownloadController::class, 'category'])->name('downloads.category');
Route::get('/download/{download}', [DownloadController::class, 'show'])->name('downloads.show');
Route::get('/download/{download}/file', [DownloadController::class, 'download'])->name('downloads.file');

// Admin - Auth routes (no middleware)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminController::class, 'loginForm'])->name('login');
    Route::post('login', [AdminController::class, 'login'])->name('login.submit');
});

// Admin - Protected routes (need auth)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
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
    Route::get('articles', [AdminController::class, 'articles'])->name('articles');
    Route::get('articles/create', [AdminController::class, 'articleCreate'])->name('articles.create');
    Route::post('articles', [AdminController::class, 'articleStore'])->name('articles.store');
    Route::get('articles/{article}/edit', [AdminController::class, 'articleEdit'])->name('articles.edit');
    Route::put('articles/{article}', [AdminController::class, 'articleUpdate'])->name('articles.update');
    Route::delete('articles/{article}', [AdminController::class, 'articleDelete'])->name('articles.delete');
});
