<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\BarangController;

// --- HALAMAN PUBLIK ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.auth');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- HALAMAN YANG BUTUH LOGIN ---
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', function () {
        $totalBarang     = \App\Models\Barang::count();
        $totalStok       = \App\Models\Barang::sum('stok');
        $totalTransaksi  = \App\Models\Transaksi::count();
        $sedangDipinjam  = \App\Models\Transaksi::where('status', 'dipinjam')->count();
        $sudahKembali    = \App\Models\Transaksi::where('status', 'dikembalikan')->count();
        $transaksiTerbaru = \App\Models\Transaksi::with('barang')->latest()->take(5)->get();
        return view('dashboard', compact(
            'totalBarang', 'totalStok', 'totalTransaksi',
            'sedangDipinjam', 'sudahKembali', 'transaksiTerbaru'
        ));
    })->name('dashboard');

    // --- BARANG ---
    Route::get('/barang',                      [BarangController::class, 'index']);
    Route::get('/barang/create',               [BarangController::class, 'create']);
    Route::post('/barang/store',               [BarangController::class, 'store']);
    Route::get('/barang/{id}/edit',            [BarangController::class, 'edit']);
    Route::post('/barang/{id}/update',         [BarangController::class, 'update']);
    Route::post('/barang/{id}/delete',         [BarangController::class, 'destroy']);

    // --- TRANSAKSI ---
    Route::get('/transaksi',                         [TransaksiController::class, 'index']);
    Route::get('/transaksi/create',                  [TransaksiController::class, 'create']);
    Route::post('/transaksi/store',                  [TransaksiController::class, 'store']);
    Route::get('/transaksi/{id}/edit',               [TransaksiController::class, 'edit']);
    Route::post('/transaksi/{id}/update',            [TransaksiController::class, 'update']);
    Route::post('/transaksi/{id}/delete',            [TransaksiController::class, 'destroy']);
    Route::post('/transaksi/{id}/kembalikan',        [TransaksiController::class, 'kembalikan']);

});