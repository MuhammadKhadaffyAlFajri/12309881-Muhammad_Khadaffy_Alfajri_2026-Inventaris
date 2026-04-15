<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('landing.index');
});

// Auth Routes
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Role-based Dashboards
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('categories', \App\Http\Controllers\CategoryController::class);
    Route::get('items/export', [\App\Http\Controllers\ItemController::class, 'export'])->name('items.export');
    Route::get('items/{item}/lendings', [\App\Http\Controllers\ItemController::class, 'showLendings'])->name('items.lendings');
    Route::resource('items', \App\Http\Controllers\ItemController::class);

    // User Management
    Route::get('users/export', [\App\Http\Controllers\UserController::class, 'export'])->name('users.export');
    Route::post('users/{user}/reset-password', [\App\Http\Controllers\UserController::class, 'resetPassword'])->name('users.reset');
    Route::resource('users', \App\Http\Controllers\UserController::class);
});

Route::middleware(['auth', 'role:staff'])->prefix('staff')->group(function () {
    Route::get('/dashboard', function () {
        return view('staff.dashboard');
    })->name('staff.dashboard');

    Route::get('items', [\App\Http\Controllers\ItemController::class, 'item'])->name('staff.items');
    Route::get('lendings/export', [\App\Http\Controllers\LendingController::class, 'export'])->name('staff.lendings.export');
    Route::patch('lendings/{lending}/return', [\App\Http\Controllers\LendingController::class, 'update'])->name('staff.lendings.update');
    Route::resource('lendings', \App\Http\Controllers\LendingController::class)->names([
        'index' => 'staff.lendings.index',
        'create' => 'staff.lendings.create',
        'store' => 'staff.lendings.store',
        'destroy' => 'staff.lendings.destroy',
    ])->except(['show', 'edit', 'update']);

    Route::get('profile/edit', [\App\Http\Controllers\UserController::class, 'profileEdit'])->name('staff.profile.edit');
    Route::put('profile/update', [\App\Http\Controllers\UserController::class, 'profileUpdate'])->name('staff.profile.update');
});
