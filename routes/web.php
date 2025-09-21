<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProfileController;

// Public routes (no middleware needed)
Route::get('/', function () {
    // If user is already authenticated (remember me or regular session), redirect to dashboard
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('login');
});

Route::post('/login', [UserController::class, 'login'])->name('LoginUser');

// Protected routes (require authentication)
Route::middleware('validuser')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/logout', [UserController::class, 'logout'])->name('logout');
    
    // Menu Management Routes
    // Route::resource('menus', MenuController::class);

    // User Management Routes
    Route::get('/users/list', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // menu management routes
    Route::get('/menus/list', [MenuController::class, 'index'])->name('menus.index');
    Route::get('/menus/create', [MenuController::class, 'create'])->name('menus.create');   
    Route::get('/menus/edit/{menu}', [MenuController::class, 'edit'])->name('menus.edit');
    Route::put('/menus/{menu}', [MenuController::class, 'update'])->name('menus.update');
    Route::delete('/menus/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy');
    Route::post('/menus', [MenuController::class, 'store'])->name('menus.store');

    // Profile management routes
Route::get('/profiles/list', [ProfileController::class, 'index'])->name('profiles.index'); // listing
Route::get('/profiles/create', [ProfileController::class, 'create'])->name('profiles.create'); // form
Route::post('/profiles', [ProfileController::class, 'store'])->name('profiles.store'); // save


}); 

