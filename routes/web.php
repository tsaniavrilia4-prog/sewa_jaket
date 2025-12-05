<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('user.dashboard');
    }
    return redirect()->route('login');
});

// ===== AUTH ROUTES =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ===== ADMIN ROUTES =====
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Jackets Management
    Route::get('/jackets', [AdminController::class, 'jacketIndex'])->name('jackets.index');
    Route::get('/jackets/create', [AdminController::class, 'jacketCreate'])->name('jackets.create');
    Route::post('/jackets', [AdminController::class, 'jacketStore'])->name('jackets.store');
    Route::get('/jackets/{id}/edit', [AdminController::class, 'jacketEdit'])->name('jackets.edit');
    Route::put('/jackets/{id}', [AdminController::class, 'jacketUpdate'])->name('jackets.update');
    Route::delete('/jackets/{id}', [AdminController::class, 'jacketDestroy'])->name('jackets.destroy');

    // Users Management
    Route::get('/users', [AdminController::class, 'userIndex'])->name('users.index');
    Route::get('/users/create', [AdminController::class, 'userCreate'])->name('users.create');
    Route::post('/users', [AdminController::class, 'userStore'])->name('users.store');
    Route::get('/users/{id}/edit', [AdminController::class, 'userEdit'])->name('users.edit');
    Route::put('/users/{id}', [AdminController::class, 'userUpdate'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'userDestroy'])->name('users.destroy');

    // Rentals Management
    Route::get('/rentals', [AdminController::class, 'rentalIndex'])->name('rentals.index');
    Route::get('/rentals/{id}', [AdminController::class, 'rentalShow'])->name('rentals.show');
    Route::put('/rentals/{id}/status', [AdminController::class, 'rentalUpdateStatus'])->name('rentals.updateStatus');
    Route::delete('/rentals/{id}', [AdminController::class, 'rentalDestroy'])->name('rentals.destroy');
});

// ===== USER ROUTES =====
Route::middleware('auth')->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/jackets', [UserController::class, 'jackets'])->name('jackets');
    Route::get('/jackets/{id}', [UserController::class, 'jacketDetail'])->name('jackets.show');
    Route::get('/rentals', [UserController::class, 'myRentals'])->name('myrentals');
    Route::get('/rentals/{id}', [UserController::class, 'rentalDetail'])->name('rentals.show');
    Route::get('/rent/{jacketId}', [UserController::class, 'rentalCreate'])->name('rentals.create');
    Route::post('/rent', [UserController::class, 'rentalStore'])->name('rentals.store');
    Route::get('/rentals/{id}/cancel', [UserController::class, 'rentalCancel'])->name('rentals.cancel');
});
