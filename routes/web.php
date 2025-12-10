<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;

// Main website routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Admin authentication routes
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin panel routes
Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
Route::get('/admin/skills', [AdminController::class, 'skills'])->name('admin.skills');
Route::get('/admin/careers', [AdminController::class, 'careers'])->name('admin.careers');
Route::get('/admin/roadmaps', [AdminController::class, 'roadmaps'])->name('admin.roadmaps');
Route::get('/admin/projects', [AdminController::class, 'projects'])->name('admin.projects');
Route::get('/admin/analytics', [AdminController::class, 'analytics'])->name('admin.analytics');
Route::get('/admin/content', [AdminController::class, 'content'])->name('admin.content');
Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');