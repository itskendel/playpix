<?php

use App\Http\Controllers\AdminCast;
use App\Http\Controllers\AdminDashboard;
use App\Http\Controllers\AdminPhoto;
use App\Http\Controllers\AdminVideo;
use App\Http\Controllers\Client;
use App\Http\Controllers\ClientWatcher;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__ . '/auth.php';

// ----------------------------
// Admin Routes (Admin only)
// ----------------------------
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::resource('/cast-management', AdminCast::class)
        ->names('admin.cast_management');

    Route::resource('/video-management', AdminVideo::class)
        ->names('admin.video_management');

    Route::resource('/photo-management', AdminPhoto::class)
        ->names('admin.photo_management');
});

// ----------------------------
// Client Routes (User only)
// ----------------------------
Route::middleware(['auth', 'verified', 'role:user'])->group(function () {
    Route::get('/profile-list', [Client::class, 'showProfile'])
        ->name('client.profile_list');

    Route::get('/profile-select/{id}', [Client::class, 'selectProfile'])
        ->name('client.profile_select');

    Route::get('/videos', [Client::class, 'showVideos'])
        ->name('client.videos');

    Route::get('/video/{id}', [Client::class, 'showVideo'])
        ->name('client.video');

    Route::get('/photos', [Client::class, 'showPhotos'])
        ->name('client.photos');

    Route::get('/cast/{id}', [Client::class, 'showCast'])
        ->name('client.cast');

    Route::get('likeVideo/{id}', [Client::class, 'likeVideo'])
        ->name('client.like_video');

    Route::get('listVideo/{id}', [Client::class, 'listVideo'])
        ->name('client.list_video');

    Route::resource('/watcher', ClientWatcher::class)
        ->names('client.watcher');
});

// ----------------------------
// Shared Routes (All Authenticated)
// ----------------------------
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
