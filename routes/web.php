<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Features\DashboardController;
use App\Http\Controllers\Features\UserController;
use App\Http\Controllers\Features\CategoryController;
use App\Http\Controllers\Features\ItemController;
use App\Http\Controllers\Features\BorrowingController;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

    Route::get('/user-management', [UserController::class, 'index'])->middleware(['auth', 'verified'])->name('user-management');
    Route::get('/user-management/detail', [UserController::class, 'detail'])->middleware(['auth', 'verified'])->name('user-management.detail');
    Route::get('/user-management/create', [UserController::class, 'create'])->middleware(['auth', 'verified'])->name('user-management.create');

    Route::get('/category-management', [CategoryController::class, 'index'])->middleware(['auth', 'verified'])->name('category-management');
    Route::get('/category-management/create', [CategoryController::class, 'create'])->middleware(['auth', 'verified'])->name('category-management.create');

    Route::get('/item-management', [ItemController::class, 'index'])->middleware(['auth', 'verified'])->name('item-management');
    Route::get('/item-management/create', [ItemController::class, 'create'])->middleware(['auth', 'verified'])->name('item-management.create');
    Route::get('/item-management/detail', [ItemController::class, 'detail'])->middleware(['auth', 'verified'])->name('item-management.detail');

    Route::get('/borrowing-management', [BorrowingController::class, 'index'])->middleware(['auth', 'verified'])->name('borrowing-management');
    Route::get('/borrowing-management/create', [BorrowingController::class, 'create'])->middleware(['auth', 'verified'])->name('borrowing-management.create');
    Route::get('/borrowing-management/detail', [BorrowingController::class, 'detail'])->middleware(['auth', 'verified'])->name('borrowing-management.detail');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

/*
|--------------------------------------------------------------------------
| OFFICER
|--------------------------------------------------------------------------
*/
Route::prefix('officer')
    ->name('officer.')
    ->middleware(['auth', 'role:officer'])
    ->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

/*
|--------------------------------------------------------------------------
| BORRWOER
|--------------------------------------------------------------------------
*/
Route::prefix('borrower')
    ->name('borrower.')
    ->middleware(['auth', 'role:borrower'])
    ->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

require __DIR__.'/auth.php';
