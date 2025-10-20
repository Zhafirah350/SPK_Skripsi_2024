<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\SubKriteriaController;
use App\Http\Controllers\NilaiPesertaController;
use App\Http\Controllers\PesertaController;
use App\Models\Kriteria;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\UserController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin-only', function () {
        return 'Ini hanya untuk admin';
    });
});

Route::resource('perusahaan', PerusahaanController::class);
Route::resource('kelas', KelasController::class);
Route::get('/kelas/{id}/detail', [KelasController::class, 'detail'])->name('kelas.detail');
Route::get('/kelas/{id}/perusahaan/{id_perusahaan}/smart', [KelasController::class, 'detailSmart'])->name('kelas.detailSmart');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('kriteria', KriteriaController::class);
    Route::resource('sub-kriteria', SubKriteriaController::class);
    Route::get('nilai-peserta/hasil', [NilaiPesertaController::class, 'hasil'])->name('nilai-peserta.hasil');
    Route::resource('nilai-peserta', NilaiPesertaController::class);
});

Route::get('/peserta/{id}/edit', [PesertaController::class, 'edit'])->name('peserta.edit');
Route::put('/peserta/{id}', [PesertaController::class, 'update'])->name('peserta.update');
Route::delete('/peserta/{id}', [PesertaController::class, 'destroy'])->name('peserta.destroy');

Route::resource('kriteria', KriteriaController::class);
Route::put('/kriteria/{id}', [KriteriaController::class, 'update'])->name('kriteria.update');

Route::resource('sub-kriteria', SubKriteriaController::class);
Route::resource('nilai-peserta', NilaiPesertaController::class);
Route::resource('pengguna', UserController::class);
Route::post('/nilai-peserta/hitung/{id_kelas}', [NilaiPesertaController::class, 'hitungUlang'])
    ->name('nilai-peserta.hitung');
Route::get('nilai-peserta/create/{id_kelas}', [NilaiPesertaController::class, 'create'])->name('nilai-peserta.create');
Route::put('nilai-peserta/{id_perusahaan}/{id_kelas}', [NilaiPesertaController::class, 'update'])->name('nilai-peserta.update');
Route::get('nilai-peserta/{id_perusahaan}/{id_kelas}/edit', [NilaiPesertaController::class, 'edit'])->name('nilai-peserta.edit');
Route::get('/nilai-peserta/{id_perusahaan}/{id_kelas}', [NilaiPesertaController::class, 'show'])->name('nilai-peserta.show');
Route::delete('nilai-peserta/{id_perusahaan}/{id_kelas}', [NilaiPesertaController::class, 'destroy'])->name('nilai-peserta.destroy');

