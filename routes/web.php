<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\GunungController as AdminGunungController;
use App\Http\Controllers\User\GunungController as UserGunungController;
use App\Http\Controllers\User\ArtikelUserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman User Publik
|--------------------------------------------------------------------------
*/
Route::get('/', [UserGunungController::class, 'index'])->name('home');
Route::get('/gunung', [UserGunungController::class, 'index'])->name('user.gunung.index');
Route::get('/gunung/{gunung}', [UserGunungController::class, 'show'])->name('user.gunung.show');
Route::get('/eksplorasi', [UserGunungController::class, 'explore'])->name('user.gunung.explore');

Route::get('/artikel', [ArtikelUserController::class, 'index'])->name('user.artikel.index');
Route::get('/artikel/{id}', [ArtikelUserController::class, 'show'])->name('user.artikel.show');

/*
|--------------------------------------------------------------------------
| Auth Admin
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Halaman Admin (Harus Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['admin'])->prefix('admin')->group(function () {

    // Dashboard admin gunung
    Route::get('/', [AdminGunungController::class, 'index'])->name('admin.gunung.index');

    // CRUD Gunung
    Route::prefix('gunung')->name('admin.gunung.')->group(function () {
        Route::get('/create', [AdminGunungController::class, 'create'])->name('create');
        Route::post('/', [AdminGunungController::class, 'store'])->name('store');
        Route::get('/{gunung}/edit', [AdminGunungController::class, 'edit'])->name('edit');
        Route::put('/{gunung}', [AdminGunungController::class, 'update'])->name('update');
        Route::delete('/{gunung}', [AdminGunungController::class, 'destroy'])->name('destroy');
        Route::get('/{gunung}/weather', [AdminGunungController::class, 'weather'])->name('weather');
    });

    // CRUD Artikel Admin
    Route::resource('artikel', ArtikelController::class)->names([
        'index' => 'admin.artikel.index',
        'create' => 'admin.artikel.create',
        'store' => 'admin.artikel.store',
        'edit' => 'admin.artikel.edit',
        'update' => 'admin.artikel.update',
        'destroy' => 'admin.artikel.destroy',
    ]);
});
