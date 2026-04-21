<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;
use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;

// ambil data untuk di dashboard
Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalJurusan' => Jurusan::count(),
        'totalMahasiswa' => Mahasiswa::count(),
        'totalMatakuliah' => Matakuliah::count(),
    ]);
})->middleware('auth');

// untuk login
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout']);

//untuk protect
Route::middleware('auth')->group(function () {
    Route::resource('jurusan', JurusanController::class);
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('matakuliah', MatakuliahController::class);
});