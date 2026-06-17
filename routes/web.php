<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminPropertyController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Nakheel Compound Real Estate
|--------------------------------------------------------------------------
*/

// Language switcher
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/properties/{slug}', [PropertyController::class, 'show'])->name('properties.show');
Route::get('/search', [PropertyController::class, 'search'])->name('properties.search');
Route::get('/price-intelligence', [HomeController::class, 'priceIntelligence'])->name('price.intelligence');

// Compare (session-based, no auth required)
Route::get('/compare', [CompareController::class, 'index'])->name('compare.index');
Route::post('/compare/add/{property}', [CompareController::class, 'add'])->name('compare.add');
Route::delete('/compare/remove/{property}', [CompareController::class, 'remove'])->name('compare.remove');
Route::delete('/compare/clear', [CompareController::class, 'clear'])->name('compare.clear');

// Authenticated user routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Favorites
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/{property}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // Alerts
    Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');
    Route::post('/alerts', [AlertController::class, 'store'])->name('alerts.store');
    Route::delete('/alerts/{alert}', [AlertController::class, 'destroy'])->name('alerts.destroy');

    // Profile
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Properties CRUD
    Route::resource('properties', AdminPropertyController::class);
    Route::post('properties/{property}/toggle-featured', [AdminPropertyController::class, 'toggleFeatured'])->name('properties.toggle-featured');
    Route::delete('properties/{property}/images/{image}', [AdminPropertyController::class, 'destroyImage'])->name('properties.images.destroy');

    // Users
    Route::resource('users', AdminUserController::class)->only(['index', 'show', 'edit', 'update', 'destroy']);
    Route::post('users/{user}/toggle-admin', [AdminUserController::class, 'toggleAdmin'])->name('users.toggle-admin');

    // Stats API for charts
    Route::get('/stats/monthly', [AdminDashboardController::class, 'monthlyStats'])->name('stats.monthly');
});

// API routes for AJAX
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/properties/count', [PropertyController::class, 'count'])->name('properties.count');
    Route::get('/properties/search', [PropertyController::class, 'ajaxSearch'])->name('properties.ajax-search');
    Route::get('/stats', [HomeController::class, 'stats'])->name('stats');
});

require __DIR__ . '/auth.php';
