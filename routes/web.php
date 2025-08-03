<?php
use App\Http\Controllers\Auth\SocialiteController;

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController\HomeController;
use App\Http\Controllers\AdminController\EventController;
use App\Http\Controllers\AdminController\TournamentsController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard'); // Untuk user
    })->middleware('verified')->name('dashboard');

    Route::get('/Admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/auth/google', [SocialiteController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [SocialiteController::class, 'handleGoogleCallback']);

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/users', [HomeController::class, 'users'])->name('admin.users');
    Route::get('/events', [HomeController::class, 'events'])->name('admin.events');
    Route::get('/tournaments', [HomeController::class, 'tournaments'])->name('admin.tournaments');
    Route::get('/bazaar', [HomeController::class, 'bazaar'])->name('admin.bazaar');
    Route::get('/tickets', [HomeController::class, 'tickets'])->name('admin.tickets');
      Route::get('/events', [EventController::class, 'index'])->name('admin.events');
    Route::post('/events', [EventController::class, 'store'])->name('admin.events.store');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('admin.events.edit');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('admin.events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('admin.events.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::resource('tournaments', TournamentsController::class)->names([
        'index'   => 'admin.tournaments',
        'create'  => 'admin.tournaments.create',
        'store'   => 'admin.tournaments.store',
        'edit'    => 'admin.tournaments.edit',
        'update'  => 'admin.tournaments.update',
        'destroy' => 'admin.tournaments.destroy',
        'show'    => 'admin.tournaments.show',
    ]);
});
require __DIR__.'/auth.php';
