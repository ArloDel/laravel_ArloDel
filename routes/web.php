<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\RumahSakitController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login',[AuthController::class,'loginForm'])->name('login');
Route::post('/login',[AuthController::class,'login']);
Route::get('/logout',[AuthController::class,'logout'])->name('logout');

Route::middleware('auth')->group(function(){
    Route::resource('rumahsakit',RumahSakitController::class)->except(['create','edit','show']);
    Route::resource('pasien',PasienController::class)->except(['create','edit','show']);
});
