<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaPengaduanController;
use App\Http\Controllers\AdminPengaduanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});


// ======================
// AUTH
// ======================
Route::get('/register', [AuthController::class, 'register']);
Route::post('/register', [AuthController::class, 'registerPost']);
Route::get('/login', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'loginPost']);
Route::get('/logout', [AuthController::class, 'logout']);


// ======================
// SISWA
// ======================
Route::middleware(['loginManual', 'roleManual:siswa'])->group(function () {
    
    Route::get('/siswa/pengaduan', [SiswaPengaduanController::class, 'index'])
        ->name('siswa.pengaduan.index');

    Route::get('/siswa/pengaduan/create', [SiswaPengaduanController::class, 'create'])
        ->name('siswa.pengaduan.create');

    Route::post('/siswa/pengaduan/store', [SiswaPengaduanController::class, 'store'])
        ->name('siswa.pengaduan.store');

    Route::get('/siswa/pengaduan/{id}', [SiswaPengaduanController::class, 'show'])
        ->name('siswa.pengaduan.show');

    Route::get('/siswa/pengaduan/{id}/edit', [SiswaPengaduanController::class, 'edit']);

    Route::post('/siswa/pengaduan/{id}/update', [SiswaPengaduanController::class, 'update']);

    Route::delete('/siswa/pengaduan/{id}', [SiswaPengaduanController::class, 'destroy'])
        ->name('siswa.pengaduan.destroy');
});



// ======================
// ADMIN
// ======================
Route::middleware(['loginManual', 'roleManual:admin'])->group(function () {

    Route::get('/admin/pengaduan', [AdminPengaduanController::class, 'index']);
    Route::get('/admin/pengaduan/{id}', [AdminPengaduanController::class, 'show']);
    Route::post('/admin/pengaduan/update/{id}', [AdminPengaduanController::class, 'update'])
        ->name('admin.pengaduan.update');

});