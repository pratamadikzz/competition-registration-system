<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PendaftaranController;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
Route::get('/cek-status', [
    PendaftaranController::class,
    'cek_status'
])->name('cek_status');


Route::get('/pendaftarans', [PendaftaranController::class, 'adminIndex'])->name('admin.pendaftaran.index');
Route::put('/pendaftarans/{id}/status', [PendaftaranController::class, 'updateStatus'])->name('updateStatus');


Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/pendaftaran', function () {
    return view('pendaftaran');
})->name('pendaftaran');
