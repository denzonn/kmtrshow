<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', [BerandaController::class, 'index'])->name('home');

Route::post('/kursi/lock', [BerandaController::class, 'lockSeat'])->name('kursi.lock');
Route::get('/kursi/status', [BerandaController::class, 'seatStatus'])->name('kursi.status');
Route::post('/pemesanan', [BerandaController::class, 'store'])->name('pemesanan.store');

Route::get('/konfirmasi/{token}', [BerandaController::class, 'konfirmasi'])->name('pemesanan.konfirmasi');
Route::get('/list', [BerandaController::class, 'list'])->name('list');
Route::get('/tiket/cek', [BerandaController::class, 'cek'])->name('tiket.cek');

Route::get('/listing', [BerandaController::class, 'listing'])->name('listing');
Route::delete('/listing/{id}', [BerandaController::class, 'listingDestroy'])->name('listing.destroy');

require __DIR__ . '/auth.php';
