<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MasjidController;
use App\Http\Controllers\UstadzController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\GalleryController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [PublicController::class, 'index'])->name('public.schedule');
Route::get('/masjids', [PublicController::class, 'masjidList'])->name('public.masjids');
Route::get('/masjid/{id}', [PublicController::class, 'showMasjid'])
    ->whereNumber('id')
    ->name('public.masjid.show');
Route::get('/ustadzs', [PublicController::class, 'ustadzList'])->name('public.ustadzs');
Route::get('/ustadz/{id}', [PublicController::class, 'showUstadz'])
    ->whereNumber('id')
    ->name('public.ustadz.show');
Route::get('/masjid/{id}/schedule', [PublicController::class, 'masjidSchedule'])->name('public.masjid.schedule');
Route::get('/ustadz/{id}/availability', [PublicController::class, 'ustadzAvailability'])->name('public.ustadz.availability');
Route::get('/ustadz/{id}/availability/load-more-scheduled', [PublicController::class, 'loadMoreScheduled'])->name('public.ustadz.availability.load-more-scheduled');
Route::get('/ustadz/{id}/availability/load-more-availabilities', [PublicController::class, 'loadMoreAvailabilities'])->name('public.ustadz.availability.load-more-availabilities');
Route::get('/refresh-csrf', function() {
    return response()->json(['token' => csrf_token()]);
})->name('refresh-csrf');

// Hard debug routes (no middleware) to isolate 404 causes
Route::get('/debug-dashboard', function () {
    return 'ROUTE OK';
});

Route::get('/masjid/dashboard-test', function () {
    return 'MASJID OK';
});

// Authentication routes with rate limiting
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1'); // Increased from 5 to 10
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1'); // Increased from 3 to 5
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{id}/verify', [AdminController::class, 'verifyUser'])->name('users.verify');
    Route::delete('/users/{id}/reject', [AdminController::class, 'rejectUser'])->name('users.reject');
    Route::get('/jadwals', [AdminController::class, 'jadwals'])->name('jadwals');
    Route::get('/profiles', [AdminController::class, 'profiles'])->name('profiles');

    // Master data management
    Route::resource('kategoris', KategoriController::class);
    Route::resource('masjids', MasjidController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    Route::resource('ustadzs', UstadzController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
});

// Masjid routes
Route::middleware(['auth', 'role:masjid'])->prefix('masjid')->name('masjid.')->group(function () {
    Route::get('/dashboard', [MasjidController::class, 'dashboard'])->name('dashboard');
    Route::get('/ustadzs', [MasjidController::class, 'ustadzs'])->name('ustadzs');
    Route::get('/ustadzs/{id}', [MasjidController::class, 'showUstadz'])->name('ustadzs.show');
    Route::get('/profile', [MasjidController::class, 'showProfile'])->name('profile');
    Route::put('/profile', [MasjidController::class, 'updateProfile'])->name('profile.update');
    Route::get('/public-schedule', [MasjidController::class, 'publicSchedule'])->name('public-schedule');

    // Jadwal management
    Route::resource('jadwals', JadwalController::class);
    Route::post('/jadwals/check-availability', [JadwalController::class, 'checkAvailability'])->name('jadwals.check-availability');

    // Gallery management
    Route::get('/gallery', [GalleryController::class, 'masjidIndex'])->name('gallery.index');
    Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
    Route::delete('/gallery/{id}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
});

// Ustadz routes
Route::middleware(['auth', 'role:ustadz'])->prefix('ustadz')->name('ustadz.')->group(function () {
    Route::get('/dashboard', [UstadzController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [UstadzController::class, 'showProfile'])->name('profile');
    Route::put('/profile', [UstadzController::class, 'updateProfile'])->name('profile.update');
    Route::get('/jadwals', [UstadzController::class, 'jadwals'])->name('jadwals');
    Route::get('/jadwals/{id}', [UstadzController::class, 'showJadwal'])->name('jadwals.show');
    Route::get('/ketersediaan', [UstadzController::class, 'ketersediaan'])->name('ketersediaan');
    Route::post('/ketersediaan', [UstadzController::class, 'storeKetersediaan'])->name('ketersediaan.store');
    Route::put('/ketersediaan/{id}', [UstadzController::class, 'updateKetersediaan'])->name('ketersediaan.update');
    Route::delete('/ketersediaan/{id}', [UstadzController::class, 'deleteKetersediaan'])->name('ketersediaan.delete');
    Route::post('/jadwals/{id}/confirm', [UstadzController::class, 'confirmJadwal'])->name('jadwals.confirm');
    Route::get('/masjid/{id}/detail', [UstadzController::class, 'showMasjidDetail'])->name('masjid.detail');

    // Gallery management
    Route::get('/gallery', [GalleryController::class, 'ustadzIndex'])->name('gallery.index');
    Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
    Route::delete('/gallery/{id}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
});
