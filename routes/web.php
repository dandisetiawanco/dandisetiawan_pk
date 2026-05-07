<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;
use App\Http\Controllers\LaporanController;

Route::get('/', [WebController::class, 'login'])->name('login');
Route::get('/dashboard', [WebController::class, 'dashboard'])->name('dashboard');
Route::get('/karyawan', [WebController::class, 'karyawanIndex'])->name('karyawan.index');
Route::get('/karyawan/tambah', [WebController::class, 'karyawanCreate'])->name('karyawan.create');
Route::get('/karyawan/edit/{id}', [WebController::class, 'karyawanEdit'])->name('karyawan.edit');
Route::get('/laporan', [WebController::class, 'laporan'])->name('laporan');
Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
