
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\Auth\LogoutController;

// Guest Routes
Route::middleware('guest')->group(function () {

    Route::get('/', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    // Register
    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->name('register.store');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/add-book', [BookController::class, 'create'])
        ->name('addbook');

    Route::get('/books/{book}', [BookController::class, 'show'])
        ->name('books.show');

    Route::put('/books/{book}', [BookController::class, 'update'])
        ->name('books.update');

    Route::post('/books', [BookController::class, 'store'])
        ->name('books.store');

    Route::delete('/books/{book}', [BookController::class, 'destroy'])
        ->name('books.destroy');

    Route::get('/setting', [SettingController::class, 'index'])
        ->name('setting');

    Route::put('/setting', [SettingController::class, 'update'])
        ->middleware('throttle:10,1')
        ->name('setting.update');

    Route::post('/logout', [LogoutController::class, 'destroy'])
        ->name('logout');
});
