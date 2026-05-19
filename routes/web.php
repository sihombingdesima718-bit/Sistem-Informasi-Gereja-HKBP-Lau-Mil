<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JemaatController;
use App\Http\Controllers\KeluargaController;
use App\Http\Controllers\SektorController;
use App\Http\Controllers\BaptisanController;
use App\Http\Controllers\SidiController;
use App\Http\Controllers\PernikahanController;
use App\Http\Controllers\KematianController;
use App\Http\Controllers\PendetaController;
use App\Http\Controllers\PersembahanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;

Route::get('/login',[LoginController::class,'index']);
Route::post('/login',[LoginController::class,'login']);
Route::get('/logout',[LoginController::class,'logout']);

Route::get('/dashboard',[DashboardController::class,'index']);

Route::resource('jemaat', JemaatController::class);
Route::resource('keluarga', KeluargaController::class);
Route::resource('sektor', SektorController::class);

Route::resource('baptisan', BaptisanController::class);
Route::resource('sidi', SidiController::class);
Route::resource('pernikahan', PernikahanController::class);
Route::resource('kematian', KematianController::class);
Route::resource('pendeta', PendetaController::class);

Route::resource('persembahan', PersembahanController::class);

Route::get('/', function () {
    return redirect('/login');
});