<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\DaftarTugasController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoriController;
use App\Http\Controllers\LandingPageController;

Route::get('/', [LandingPageController::class, 'index'])->name('welcome');

Route::middleware('isLogin')->group(function(){
    // Login 
    Route::get('login',[AuthController::class,'login'])->name ('login');
    Route::post('login',[AuthController::class,'loginProses'])->name ('loginProses');


// Register 
    Route::get('register',[AuthController::class,'register'])->name ('register');
    Route::get('registeradmin',[AuthController::class,'registeradmin'])->name ('registeradmin');
    Route::post('register',[AuthController::class,'registerProses'])->name ('registerProses');
});

 // Logout
 Route::get('logout',[AuthController::class,'logout'])->name ('logout');

Route::middleware('checkLogin')->group(function(){

        // Dashboard
    Route::get('dashboard',[DashboardController::class,'index'])->name('dashboard');
    Route::get('tugas',[TugasController::class,'index'])->name ('tugas'); 
    Route::put('updatestatus/{id}',[TugasController::class,'updatestatus'])->name ('updatestatus');
    Route::get('tugas/karyawan/pdf',[TugasController::class,'pdf'])->name ('tugasPdfKaryawan');
    Route::get('histori',[HistoriController::class,'index'])->name('histori');
    Route::put('histori/{id}/updateSudah',[HistoriController::class,'updateSudah'])->name('updateSudah');


    Route::middleware('isAdmin')->group(function(){
        // User 
        Route::get('user',[UserController::class,'index'])->name ('user');
        Route::get('user/create',[UserController::class,'create'])->name ('userCreate');
        Route::post('user/store',[UserController::class,'store'])->name ('userStore');
        Route::get('user/edit/{id}',[UserController::class,'edit'])->name ('userEdit');
        Route::post('user/update/{id}',[UserController::class,'update'])->name ('userUpdate');
        Route::delete('user/destroy/{id}',[UserController::class,'destroy'])->name ('userDestroy');
        Route::get('user/excel',[UserController::class,'excel'])->name ('userExcel');
        Route::get('user/pdf',[UserController::class,'pdf'])->name ('userPdf');
        
        // Tugas 
        Route::get('tugas/pdf',[TugasController::class,'pdf'])->name ('tugasPdf');
        Route::get('tugas/create',[TugasController::class,'create'])->name ('tugasCreate'); 
        Route::post('tugas/store',[TugasController::class,'store'])->name ('tugasStore'); 
        Route::get('tugas/edit/{id}',[TugasController::class,'edit'])->name ('tugasEdit'); 
        Route::post('tugas/update/{id}',[TugasController::class,'update'])->name ('tugasUpdate'); 
        Route::delete('tugas/destroy/{id}',[TugasController::class,'destroy'])->name ('tugasDestroy'); 
        Route::get('tugas/excel',[TugasController::class,'excel'])->name ('tugasExcel');

        //DaftarTugas
        Route::get('daftartugas',[DaftarTugasController::class,'index'])->name ('daftartugas'); 
        Route::get('daftartugas/create',[DaftarTugasController::class,'create'])->name ('daftartugasCreate');
        Route::post('daftartugas/store',[DaftarTugasController::class,'store'])->name ('daftartugasStore'); 
        // Route::get('daftartugas/edit/{id}',[DaftarTugasController::class,'edit'])->name ('daftartugasEdit'); 
        // Route::post('daftartugas/update/{id}',[DaftarTugasController::class,'update'])->name ('daftartugasUpdate'); 
        // Route::delete('daftartugas/destroy/{id}',[DaftarTugasController::class,'destroy'])->name ('daftartugasDestroy');
    });
});






