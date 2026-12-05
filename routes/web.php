<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\PemasokController;
use App\Http\Controllers\PemilikController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\ReturController;
use App\Models\Barang;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::middleware('peran:pemilik,admin_gudang')->group(function () {
        Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
        Route::get('/barang/tambah', [BarangController::class, 'create'])->name('barang.create');
        Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
        Route::get('/barang/{barang}/ubah', [BarangController::class, 'edit'])->name('barang.edit');
        Route::put('/barang/{barang}', [BarangController::class, 'update'])->name('barang.update');
        Route::patch('/barang/{barang}/nonaktifkan', [BarangController::class, 'nonaktifkan'])->name('barang.nonaktifkan');

        Route::get('/penerimaan', [PenerimaanController::class, 'index'])->name('penerimaan.index');
        Route::get('/penerimaan/tambah', [PenerimaanController::class, 'create'])->name('penerimaan.create');
        Route::post('/penerimaan', [PenerimaanController::class, 'store'])->name('penerimaan.store');

        Route::get('/restok/tambah', function () {
            $pemasoks = class_exists(\App\Models\Pemasok::class)
                ? \App\Models\Pemasok::all()
                : User::where('peran', 'pemasok')->get();
            $barangs = Barang::all();

            return view('restok.create', compact('pemasoks', 'barangs'));
        })->name('restok.create');
    });

    Route::middleware('peran:pemilik,kasir')->group(function () {
        Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
        Route::get('/shift', [KasirController::class, 'index'])->name('shift.index');
        Route::post('/shift/buka', [KasirController::class, 'bukaShift'])->name('shift.buka');
        Route::patch('/shift/{shift}/tutup', [KasirController::class, 'tutupShift'])->name('shift.tutup');
        Route::post('/transaksi', [KasirController::class, 'simpanTransaksi'])->name('transaksi.simpan');

        Route::get('/retur', [ReturController::class, 'index'])->name('retur.index');
        Route::post('/retur', [ReturController::class, 'store'])->name('retur.store');
    });

    Route::middleware('peran:pemilik')->group(function () {
        Route::get('/dashboard', [PemilikController::class, 'dashboard'])->name('dashboard');
        Route::patch('/penerimaan/{penerimaan}/verifikasi', [PemilikController::class, 'verifikasiPenerimaan'])->name('penerimaan.verifikasi');
        Route::patch('/penerimaan/{penerimaan}/lunasi', [PemilikController::class, 'lunasiPenerimaan'])->name('penerimaan.lunasi');
        Route::get('/transaksi', [PemilikController::class, 'transaksi'])->name('transaksi.index');
        Route::patch('/transaksi/{transaksi}/status', [PemilikController::class, 'updateStatusTransaksi'])->name('transaksi.status');
        Route::patch('/retur/{retur}/proses', [PemilikController::class, 'prosesRetur'])->name('retur.proses');
        Route::get('/laporan', [PemilikController::class, 'laporan'])->name('laporan.index');
        Route::get('/jejak-perubahan', [PemilikController::class, 'jejak'])->name('laporan.jejak');
    });

    Route::middleware('peran:pemasok')->prefix('pemasok')->name('pemasok.')->group(function () {
        Route::get('/dashboard', [PemasokController::class, 'dashboard'])->name('dashboard');
        Route::get('/pesanan-penerimaan', [PemasokController::class, 'penerimaan'])->name('penerimaan.index');
        Route::get('/pesanan-penerimaan/{penerimaan}', [PemasokController::class, 'detailPenerimaan'])->name('penerimaan.show');
        Route::get('/pembayaran', [PemasokController::class, 'pembayaran'])->name('pembayaran.index');
    });
});