<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// 1. Route Halaman Utama (UTS Lama)
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/skills', [PageController::class, 'skills'])->name('skills');
Route::get('/projects', [PageController::class, 'projects'])->name('projects');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// 2. Route Login, Register & Logout
Route::get('/login', [PageController::class, 'showLogin'])->name('login');
Route::post('/login', [PageController::class, 'login'])->name('login.post');
Route::get('/register', [PageController::class, 'showRegister'])->name('register');
Route::post('/register', [PageController::class, 'register'])->name('register.post');
Route::post('/logout', [PageController::class, 'logout'])->name('logout');

// 3. Route Khusus Admin (Terkunci Middleware role:admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::post('/projects/store', [PageController::class, 'storeProject'])->name('projects.store');
    Route::delete('/projects/{id}', [PageController::class, 'destroyProject'])->name('projects.destroy');
});