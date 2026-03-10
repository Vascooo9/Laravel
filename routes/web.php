<?php

use App\Http\Controllers\PerhitunganController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});
//get = untuk melihat data atau menampilkannya
//post = mengirim data
//put/patch = merubah atau mengedit data
//delete = menghapus data
Route::get('navbar', function (){
    return view('inc.navbar');
});

//tampilan form volume llimas
// Route::get('volumelimas', [App\Http\Controllers\VolumeLimasController::class, 'indexVlmLimas'])->name('volumelimas.index');
// Route::get('volumelimas/create', [App\Http\Controllers\VolumeLimasController::class, 'create'])->name('volumelimas.create');
// Route::get('volumelimas/edit/{id}', [App\Http\Controllers\VolumeLimasController::class, 'edit'])->name('volumelimas.edit');
//tampilam form luas permukaan tabung
Route::get('luaspermukaantabung', [PerhitunganController::class, 'indexLpTabung'])->name('luaspermukaantabung.index');

//tampilan form volume Kubus
Route::get('volumekubus', [PerhitunganController::class, 'indexVlmKubus'])->name('volumekubus.index');

//tampilan form Volume tabung
Route::get('volumetabung', [PerhitunganController::class, 'indexVlmTabung'])->name('volumetabung.index');

//tampilan form Luas Permukaan Kubus
Route::get('luaspermukaankubus', [PerhitunganController::class, 'index'])->name('luaspermukaankubus.index');

Route::get('perhitungan', function () {
    return view('perhitungan.index');
})->name('perhitungan.index');

Route::post('perhitungan', [PerhitunganController::class, 'store'])->name('perhitungan.store');

//Aksi Perhitungan Lp Kubus
Route::post('luaspermukaankubus', [PerhitunganController::class, 'storeLpKubus'])->name('luaspermukaankubus.store');

//Aksi perhitungan Volume Kubus
Route::post('volumekubus', [PerhitunganController::class, 'storeVlmKubus'])->name('volumekubus.store');

//Aksi Perhitungan Volume Tabung
Route::post('volumetabung', [PerhitunganController::class, 'storeVlmTabung'])->name('volumetabung.store');

//Aksi Perhitungan Luas Tabung
Route::post('luaspermukaantabung', [PerhitunganController::class, 'storeLpTabung'])->name('luaspermukaantabung.store');

//Aksi Perhitungan Volume Limas
// Route::post('volumelimas/store', [App\Http\Controllers\VolumeLimasController::class, 'storeVlmLimas'])->name('volumelimas.store');

// //Route Put untuk update
// Route::put('volumelimas/update/{id}', [App\Http\Controllers\VolumeLimasController::class, 'update'])->name('volumelimas.update');

// Route::delete('volumelimas/delete/{id}', [App\Http\Controllers\VolumeLimasController::class, 'destroy'])->name('volumelimas.destroy');

Route::resource('volumelimas', App\Http\Controllers\VolumeLimasController::class);
Route::resource('pesertapelatihan', App\Http\Controllers\PesertaController::class);
// Route::resource('belajar', App\Http\Controllers\BelajarController::class);
Route::get('belajar-laravel',[App\Http\Controllers\BelajarController::class, 'indexBelajar'])->name('belajar.index');
Route::get('siswa', [App\Http\Controllers\BelajarController::class, 'getSiswa'])->name('siswa');

Route::get('create', [App\Http\Controllers\BelajarController::class, 'createSiswa'])->name('siswa.create');
Route::post('store', [App\Http\Controllers\BelajarController::class, 'storeSiswa']);

Route::get('/', [App\Http\Controllers\LoginController::class, 'index']);
Route::post('action-login', [\App\Http\Controllers\LoginController::class, 'actionLogin'])->name('action-login');
Route::post('logout', [App\Http\Controllers\LoginController::class, 'logout'])->name('logout');

Route::resource('user', App\Http\Controllers\UserController::class);
Route::get('dashboard', [App\Http\Controllers\DashboardController::class, 'index']);
Route::resource('role', App\Http\Controllers\RoleController::class);
Route::resource('student', App\Http\Controllers\StudentController::class);


// Route::get('/login', 'function' );
