<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminComplaintController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUpdateController;
use App\Http\Controllers\AdvanceSearchController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\Gulberg360Controller;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UpdateController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public pages
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/gulberg360', [Gulberg360Controller::class, 'index'])->name('gulberg360');
Route::get('/advance-search', [AdvanceSearchController::class, 'index'])->name('advance-search');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::view('/federal-b-area-block-map', 'block-map')->name('block-map');

Route::get('/complaint', [ComplaintController::class, 'create'])->name('complaint.create');
Route::get('/complaint-centre', [ComplaintController::class, 'create'])->name('complaint.centre');
Route::post('/complaint', [ComplaintController::class, 'store'])->name('complaint.store');
Route::post('/complaint/track', [ComplaintController::class, 'track'])->name('complaint.track');

Route::get('/category/{slug}', [CategoryController::class, 'show'])
    ->where('slug', '[a-z0-9\-]+')
    ->name('category.show');

/*
|--------------------------------------------------------------------------
| Admin panel
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('updates', AdminUpdateController::class);

        Route::get('/complaints', [AdminComplaintController::class, 'index'])->name('complaints.index');
        Route::get('/complaints/{complaint}', [AdminComplaintController::class, 'show'])->name('complaints.show');
        Route::patch('/complaints/{complaint}/status', [AdminComplaintController::class, 'updateStatus'])->name('complaints.status');

        Route::resource('categories', AdminCategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    });
});

/*
|--------------------------------------------------------------------------
| Update detail — catch-all slug route (must stay last)
|--------------------------------------------------------------------------
*/

Route::get('/{slug}', [UpdateController::class, 'show'])
    ->where('slug', '[a-z0-9\-]+')
    ->name('updates.show');
