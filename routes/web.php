<?php

use App\Http\Controllers\QueueController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PackageController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Company Profile
Route::view('/', 'home')->name('home');

// Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// Halaman setelah login
Route::middleware('auth')->group(function () {

    // ADMIN
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // Dashboard
            Route::get('/dashboard', function () {
                $totalPelanggan = DB::table('customers')->count();
                $totalAntrean = DB::table('wash_queues')->count();
                $totalTransaksi = DB::table('transactions')->count();

                return view('admin.dashboard', compact(
                    'totalPelanggan',
                    'totalAntrean',
                    'totalTransaksi'
                ));
            })->name('dashboard');

            // Data Paket
           Route::get('/paket', [PackageController::class, 'index'])
    ->name('paket');

Route::post('/paket', [PackageController::class, 'store'])
    ->name('paket.store');

Route::get('/paket/{package}/edit', [PackageController::class, 'edit'])
    ->name('paket.edit');

Route::put('/paket/{package}', [PackageController::class, 'update'])
    ->name('paket.update');

Route::delete('/paket/{package}', [PackageController::class, 'destroy'])
    ->name('paket.destroy');

            // Data Pelanggan
            // Data Pelanggan
Route::get('/pelanggan', [CustomerController::class, 'index'])
    ->name('pelanggan');

Route::post('/pelanggan', [CustomerController::class, 'store'])
    ->name('pelanggan.store');

Route::put('/pelanggan/{id}', [CustomerController::class, 'update'])
    ->name('pelanggan.update');

Route::delete('/pelanggan/{id}', [CustomerController::class, 'destroy'])
    ->name('pelanggan.destroy');

            // Antrean Cuci
            // Antrean Cuci
Route::get('/antrean', [QueueController::class, 'index'])
    ->name('antrean');

Route::post('/antrean', [QueueController::class, 'store'])
    ->name('antrean.store');

Route::put('/antrean/{id}/status', [QueueController::class, 'updateStatus'])
    ->name('antrean.status');

            // Transaksi
            Route::view('/transaksi', 'admin.transaksi')
                ->name('transaksi');

            // Laporan
            Route::view('/laporan', 'admin.laporan')
                ->name('laporan');
        });

    // KASIR
    Route::middleware('role:staff')
        ->prefix('staff')
        ->name('staff.')
        ->group(function () {

            Route::get('/dashboard', function () {
                $totalPelanggan = DB::table('customers')->count();
                $totalAntrean = DB::table('wash_queues')->count();
                $totalTransaksi = DB::table('transactions')->count();

                return view('staff.dashboard', compact(
                    'totalPelanggan',
                    'totalAntrean',
                    'totalTransaksi'
                ));
            })->name('dashboard');
        });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
