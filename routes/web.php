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
    // Jurusan
    Route::resource('jurusan', JurusanController::class);

    // Mahasiswa
    Route::get('/mahasiswa/print', [MahasiswaController::class, 'print'])
        ->name('mahasiswa.print');

    Route::get('/mahasiswa/excel', [MahasiswaController::class, 'printExcel'])
        ->name('mahasiswa.excel');

    Route::get('/mahasiswa/csv', [MahasiswaController::class, 'exportCsv'])
        ->name('mahasiswa.csv');

    Route::resource('mahasiswa', MahasiswaController::class);

    // Matakuliah
    Route::resource('matakuliah', MatakuliahController::class);
});