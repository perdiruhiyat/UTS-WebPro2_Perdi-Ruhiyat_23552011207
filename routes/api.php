<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaApi;
use App\Http\Controllers\JurusanApi;
use App\HTTP\Controllers\AuthController;

Route::apiResource('mahasiswa', MahasiswaApi::class);
Route::apiResource('jurusan', JurusanApi::class);