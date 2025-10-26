<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Back\DashboardController;
use App\Http\Controllers\Back\LogController;
use App\Http\Controllers\Back\SantriController;
use App\Http\Controllers\Back\ScanController;
use App\Http\Controllers\Back\UserController;
use App\Http\Controllers\Back\WaliController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/scan/log', [ScanController::class, 'log'])->name('user.scan.log');
Route::post('/scan/manual', [ScanController::class, 'manualScan'])->name('scan.manual');
Route::get('/scan/logs', [ScanController::class, 'fetchRecentLogs'])->name('log.fetch');

//Route Login
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'index'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->name('login.store');
});



Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard.admin');
    Route::resource('user', UserController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('santri', SantriController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/santri/template', [SantriController::class, 'template'])->name('santri.template');
    Route::post('/santri/import', [SantriController::class, 'import'])->name('santri.import');
    Route::resource('wali', WaliController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::post('/wali/import', [WaliController::class, 'import'])->name('wali.import');
    Route::get('/wali-santri/template', [WaliController::class, 'exportTemplate'])->name('wali.template');
    Route::get('/wali/qr/{token}', [WaliController::class, 'showByQr'])->name('wali.qr.show');
    Route::get('/wali/santri/{id}', [WaliController::class, 'showBySantri'])->name('wali.showBySantri');
    Route::resource('scan', ScanController::class)->only(['index']);
    Route::get('/scan/log/{token}', [ScanController::class, 'showLogPage'])->name('scan.log');
    Route::get('/log-kehadiran', [LogController::class, 'index'])->name('log.index');
    Route::get('/log-summary', [LogController::class, 'fetchSummary'])->name('log.summary');
    Route::post('/scan/log', [ScanController::class, 'log'])->name('user.scan.log');

});
