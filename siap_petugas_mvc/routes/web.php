<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ControlController;
use App\Http\Controllers\PublikController;
use App\Http\Controllers\AsesmenController;

Route::get('/', [PublikController::class, 'index'])->name('home');
Route::post('/akses-kegiatan', [PublikController::class, 'akses'])->name('publik.akses');
Route::get('/asesmen/mulai', [AsesmenController::class, 'mulai'])->name('asesmen.mulai');
Route::post('/asesmen/submit', [AsesmenController::class, 'submit'])->name('asesmen.submit');
Route::get('/asesmen/hasil/{hasil}', [AsesmenController::class, 'hasil'])->name('asesmen.hasil');

Route::get('/admin/login', [AuthController::class, 'adminForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');
Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/kegiatan', [AdminController::class, 'index'])->name('kegiatan.index');
    Route::post('/kegiatan', [AdminController::class, 'store'])->name('kegiatan.store');
    Route::put('/kegiatan/{kegiatan}', [AdminController::class, 'update'])->name('kegiatan.update');
    Route::delete('/kegiatan/{kegiatan}', [AdminController::class, 'destroy'])->name('kegiatan.destroy');
});

Route::get('/control/login', [AuthController::class, 'controlForm'])->name('control.login');
Route::post('/control/login', [AuthController::class, 'controlLogin'])->name('control.login.post');
Route::middleware(['role:control'])->prefix('control')->name('control.')->group(function () {
    Route::get('/dashboard', [ControlController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
