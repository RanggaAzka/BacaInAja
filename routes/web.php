<?php

use App\Http\Controllers\GuruController;
use App\Http\Controllers\KuisController;
use App\Http\Controllers\KuistwoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/',WelcomeController::class );

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

Route::middleware(['auth', 'verified', 'role:siswa'])->group( function() {
Route::get('/artikel/{artikel}', [ArtikelController::class, 'show'])->name('artikel.show');
 Route::resource('kuissiswa', KuistwoController::class);
 Route::resource('siswa', ArtikelController::class);
});

Route::middleware(['auth', 'verified', 'role:guru'])->group( function() {
   Route::resource('kuis', KuisController::class);
    Route::resource('guru', GuruController::class);
    Route::get('/guru/create', [ArtikelController::class, 'create'])->name('guru.create');
    Route::get('/challenge/create', [KuisController::class, 'create'])->name('guru.kuis.create');
Route::get('/challenge/{kuis}', [KuisController::class, 'show'])->name('guru.kuis.show');
});

require __DIR__.'/auth.php';
