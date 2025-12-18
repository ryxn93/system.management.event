<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\KehadiranController;
use App\Http\Controllers\Admin\PembayaranController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PesertaController;
use App\Http\Controllers\Controller;

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Route::get('/dashboard', function () {
        //     return view('admin.dashboard');
        // })->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('/search', function (Request $request) {
            $query = $request->input('query');
            return view('partials.navbar-admin');
        })->name('search');

        Route::resource('event', EventController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('peserta', PesertaController::class);
        Route::resource('pembayaran', PembayaranController::class);
        Route::resource('kehadiran', KehadiranController::class);

        // 🔴 INI YANG BELUM ADA
        Route::get('/pengaturan', [PengaturanController::class, 'index'])
            ->name('pengaturan.index');
    });
