<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

Route::get('/product',[ProductController::class, 'index']);
Route::get('/store',[ProductController::class, 'store']);
Route::get('/update',[ProductController::class, 'update']);
Route::get('/delete',[ProductController::class, 'destroy']);

Route::get('/kategori', [KategoriController::class, 'index']);
Route::get('/kategori/store', [KategoriController::class, 'store']);
Route::get('/kategori/update/{id}', [KategoriController::class, 'update']);
Route::get('/kategori/delete/{id}', [KategoriController::class, 'destroy']);
Route::get('/kategori/show/{id}', [KategoriController::class, 'show']);

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/profile', [AuthController::class, 'profile'])->name('profile')->middleware('auth');
Route::put('/profile/update', [AuthController::class, 'updateProfile'])
    ->name('profile.update')
    ->middleware('auth');

Route::resource('/user', UserController::class);

Route::get('/register', [UserController::class, 'create'])
    ->name('register');

Route::post('/user/create', [UserController::class, 'store'])
    ->name('user.store');

Route::get('/', function () {
    return view('welcome');
});