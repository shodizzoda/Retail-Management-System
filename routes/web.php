<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;





Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/', [MainController::class, 'index'])->name('index');
    Route::get('/dashboard', [MainController::class, 'dashboard'])->name('dashboard');

    Route::middleware('role:admin,seller')->group(function(){
        Route::get('products', [ProductController::class, 'index'])->name('products.index');
    });

    Route::middleware('role:admin')->group(function(){
        Route::resource('categories', CategoryController::class)->except('show', 'destroy');
        Route::patch('categories/{category}/toggle-status', [CategoryController::class, 'toggleStatus'])->name('categories.toggle-status');
        
        
        Route::resource('products', ProductController::class)->except('destroy', 'index', 'show');
        Route::patch('products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle-status');

    });

});

require __DIR__ . '/auth.php';
