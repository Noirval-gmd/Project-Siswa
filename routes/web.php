<?php

use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('siswa.index'));

Route::get('siswa/trash', [SiswaController::class, 'trash'])->name('siswa.trash');
Route::post('siswa/mass-action', [SiswaController::class, 'massAction'])->name('siswa.mass');
Route::patch('siswa/{id}/restore', [SiswaController::class, 'restore'])->name('siswa.restore');
Route::delete('siswa/{id}/force-delete', [SiswaController::class, 'forceDelete'])->name('siswa.force-delete');

Route::post('siswa/{siswa}/kartu-pelajar', [SiswaController::class, 'simpanKartu'])->name('siswa.kartu');
Route::get('relasi', [SiswaController::class, 'relasi'])->name('siswa.relasi');
Route::post('kelas', [SiswaController::class, 'storeKelas'])->name('kelas.store');
Route::post('ekstrakurikuler', [SiswaController::class, 'storeEkskul'])->name('ekskul.store');

Route::resource('siswa', SiswaController::class);
