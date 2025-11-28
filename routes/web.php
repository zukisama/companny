<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\ServiceController;
use App\Http\Controllers\Front\ProjectController;
use App\Http\Controllers\Front\ContactController;
use App\Http\Controllers\LayananController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');

// Alias biar aman kalau menu kamu terlanjur /project atau /proyek
Route::get('/project', fn() => redirect()->route('projects.index'));
Route::get('/proyek',  fn() => redirect()->route('projects.index'));

Route::get('/contact', [ContactController::class, 'index'])->name('contact');

// (opsional) alias biar URL lama ikut masuk
Route::permanentRedirect('/kontak', '/contact');
Route::permanentRedirect('/contact-us', '/contact');

Route::prefix('admin')->group(function () {
    Route::resource('layanan', LayananController::class);
});

