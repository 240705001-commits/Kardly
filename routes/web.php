<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BioLinkController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BioLinkController::class, 'landing'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/auth/firebase', [AuthController::class, 'firebaseLogin'])->name('auth.firebase');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [BioLinkController::class, 'dashboard'])->name('dashboard');
    Route::post('/dashboard/profile', [BioLinkController::class, 'updateProfile'])->name('dashboard.profile.update');
    Route::post('/dashboard/links', [BioLinkController::class, 'storeLink'])->name('dashboard.links.store');
    Route::put('/dashboard/links/{link}', [BioLinkController::class, 'updateLink'])->name('dashboard.links.update');
    Route::delete('/dashboard/links/{link}', [BioLinkController::class, 'destroyLink'])->name('dashboard.links.destroy');
});

Route::get('/go/{link}', [BioLinkController::class, 'redirectLink'])->name('links.go');
Route::get('/{slug}/vcard', [BioLinkController::class, 'vcard'])->name('profile.vcard');
Route::get('/{slug}', [BioLinkController::class, 'show'])->name('profile.show');
