<?php

use Illuminate\Support\Facades\Route;


Route::get('/register', function () {
    return view('register');
}) -> name('register');

Route::get('/', function () {
    return view('login');
}) -> name('login');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/addbook', function () {
    return view('addBook');
})->name('addbook');

Route::post('/addbook', function () {
    return redirect()->route('addbook');
});

Route::get('/setting', function () {
    return view('setting');
})->name('setting');

Route::post('/setting', function () {
    return redirect()->route('setting')
        ->with('success', 'Profile berhasil diperbarui!');
});

