<?php

use App\Http\Controllers\Admin\AdminBeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\CompanyController;
use App\Http\Middleware\EnsureAdministrator;
use Illuminate\Support\Facades\Route;

Route::get('/', [CompanyController::class, 'home'])->name('home');
Route::get('/about', [CompanyController::class, 'about'])->name('about');
Route::get('/kontak', [CompanyController::class, 'contact'])->name('contact');
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{berita}', [BeritaController::class, 'show'])->whereNumber('berita')->name('berita.show');

Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->middleware('guest')->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware(['guest', 'throttle:8,1'])->name('admin.login');

    Route::name('admin.')->middleware(['auth', EnsureAdministrator::class])->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/berita/pdf', [AdminBeritaController::class, 'cetakPdf'])->name('berita.pdf');
        Route::pattern('record', '[0-9]+');

        Route::resource('berita', AdminBeritaController::class)->except('show')->parameters(['berita' => 'record']);
    });
});
