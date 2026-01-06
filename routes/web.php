<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanKerjaController;
use App\Http\Controllers\PengambilanMaterialController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {

    Route::get('/laporan', [LaporanKerjaController::class,'index']);
    Route::get('/laporan/create', [LaporanKerjaController::class,'create']);
    Route::post('/laporan', [LaporanKerjaController::class,'store']);

    Route::get('/material', [PengambilanMaterialController::class,'index']);
    Route::get('/material/create', [PengambilanMaterialController::class,'create']);
    Route::post('/material', [PengambilanMaterialController::class,'store']);

});
