<?php

use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $jumlahJurusan = Jurusan::count();
        $jumlahMahasiswa = Mahasiswa::count();
        $jumlahMatakuliah = Matakuliah::count();

        return view('dashboard', compact(
            'jumlahJurusan',
            'jumlahMahasiswa',
            'jumlahMatakuliah'
        ));
    })->name('dashboard');

    Route::resource('jurusan', JurusanController::class);
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('matakuliah', MatakuliahController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// proteksi halaman mahasiswa
Route::middleware(['auth'])->group(function () {
    
   Route::get('/mahasiswa/export-csv', [MahasiswaController::class, 'exportCSV'])->name('mahasiswa.export.csv');
   Route::get('/mahasiswa/print', [MahasiswaController::class, 'print'])->name('mahasiswa.print');
   Route::reource('mahasiswa', MahasiswaController::class);
});