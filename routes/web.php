<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatatanController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\AboutController;


Route::get('/', function () {
    return view('welcome');
});

// auth route
Route::middleware('auth')->group(function () {
    Route::get('/beranda', [ProfileController::class, 'edit'])->name('dashboard');

    // profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //catatan routes
    Route::get('/catatan/arsip', [CatatanController::class, 'arsip']);
    Route::get('/catatan/export', [CatatanController::class, 'export']);
    Route::get('/catatan/import', [CatatanController::class, 'importForm']);
    Route::post('/catatan/import', [CatatanController::class, 'import']);
    Route::resource('catatan', CatatanController::class);
    
    Route::post('/catatan/{id}/archive', [CatatanController::class, 'archive']);
    Route::post('/catatan/{id}/unarchive', [CatatanController::class, 'unarchive']);

    //kontak routes
    Route::resource('kontak', KontakController::class);

    //beranda routes
    Route::resource('beranda', BerandaController::class);

    //about routes
    Route::resource('about', AboutController::class);
});

require __DIR__ . '/auth.php';
