<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\StatisticController;
use App\Http\Controllers\Admin\MahallaChairmanController;
use App\Http\Controllers\Admin\GalleryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/lang/{lang}', [HomeController::class, 'switchLanguage'])->name('lang.switch');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// Public News Detail
Route::get('/news/{news}', [NewsController::class, 'show'])->name('news.show');

Route::get('admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    
    // News Routes
    Route::resource('news', NewsController::class)->names([
        'index' => 'admin.news.index',
        'create' => 'admin.news.create',
        'store' => 'admin.news.store',
        'edit' => 'admin.news.edit',
        'update' => 'admin.news.update',
        'destroy' => 'admin.news.destroy',
    ]);
    
    // Announcements Routes
    Route::resource('announcements', AnnouncementController::class)->names([
        'index' => 'admin.announcements.index',
        'create' => 'admin.announcements.create',
        'store' => 'admin.announcements.store',
        'edit' => 'admin.announcements.edit',
        'update' => 'admin.announcements.update',
        'destroy' => 'admin.announcements.destroy',
    ]);
    
    // Statistics Routes
    Route::get('statistics', [StatisticController::class, 'index'])->name('admin.statistics.index');
    Route::put('statistics', [StatisticController::class, 'update'])->name('admin.statistics.update');
    
    // Mahalla Chairman Routes
    Route::resource('mahalla-chairman', MahallaChairmanController::class)->names([
        'index' => 'admin.mahalla-chairman.index',
        'create' => 'admin.mahalla-chairman.create',
        'store' => 'admin.mahalla-chairman.store',
        'edit' => 'admin.mahalla-chairman.edit',
        'update' => 'admin.mahalla-chairman.update',
        'destroy' => 'admin.mahalla-chairman.destroy',
    ]);
    
    // Gallery Routes
    Route::resource('gallery', GalleryController::class)->names([
        'index' => 'admin.gallery.index',
        'create' => 'admin.gallery.create',
        'store' => 'admin.gallery.store',
        'edit' => 'admin.gallery.edit',
        'update' => 'admin.gallery.update',
        'destroy' => 'admin.gallery.destroy',
    ]);
});

require __DIR__.'/auth.php';
