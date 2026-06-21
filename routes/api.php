<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Di sini kita mendefinisikan semua route API untuk aplikasi.
| Pastikan controller dan model sudah dibuat agar endpoint bisa diakses.
*/

Route::middleware('auth:sanctum')->group(function () {
    // Jika nanti kamu pakai autentikasi Sanctum, route di sini akan dilindungi token
});

// 🔹 CRUD Transaksi
Route::get('/transaksi', [TransaksiController::class, 'index']);      // Menampilkan semua transaksi
Route::post('/transaksi', [TransaksiController::class, 'store']);     // Menambah transaksi baru
Route::put('/transaksi/{id}', [TransaksiController::class, 'update']); // Mengubah transaksi
Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy']); // Menghapus transaksi
