<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;

// Các route cần đăng nhập
Route::middleware('auth')->group(function () {
    Route::get('/profile', [UserController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [UserController::class, 'update'])->name('profile.update');
    Route::resource('movies', MovieController::class);
    Route::get('/home', [HomeController::class, 'index'])->name('home'); // ✅ route chính cho /home
});

// Trang chủ mặc định → chuyển hướng về /home nếu đã login
Route::get('/', function () {
    return redirect()->route('home');
});

// Auth
Auth::routes();
// Route::middleware(['auth', 'admin'])->group(function () {
//     Route::get('/admin/movies', [MovieController::class, 'adminIndex']);
// });

// Route::middleware(['auth', 'admin'])->group(function () {
//     Route::get('/admin/movies', [MovieController::class, 'adminIndex'])->name('admin.movies');
// });
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/movies', [MovieController::class, 'adminIndex'])->name('admin.movies');

    Route::get('/users/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::post('/users/update', [UserController::class, 'update'])->name('users.update');
});     

// Trang thể loại
Route::get('/categories', function () {
    return view('categories'); // resources/views/categories.blade.php
})->name('categories.index');

// Trang liên hệ
Route::get('/contact', function () {
    return view('contact'); // resources/views/contact.blade.php
})->name('contact');
