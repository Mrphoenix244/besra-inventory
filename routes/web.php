<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login',[AuthController::class,'create'])->name('login');
    Route::post('/login',[AuthController::class,'store'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware(['auth','active'])->group(function () {
    Route::post('/logout',[AuthController::class,'destroy'])->name('logout');
    Route::get('/',DashboardController::class)->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::resource('users',UserController::class)->except(['show']);
    });

    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/master/{resource}',[MasterDataController::class,'index'])->name('master.index');
        Route::get('/master/{resource}/create',[MasterDataController::class,'create'])->name('master.create');
        Route::post('/master/{resource}',[MasterDataController::class,'store'])->name('master.store');
        Route::get('/master/{resource}/{id}/edit',[MasterDataController::class,'edit'])->name('master.edit');
        Route::put('/master/{resource}/{id}',[MasterDataController::class,'update'])->name('master.update');
        Route::delete('/master/{resource}/{id}',[MasterDataController::class,'destroy'])->name('master.destroy');

        Route::get('/transactions/{type}/create',[TransactionController::class,'create'])->name('transactions.create');
        Route::post('/transactions/{type}',[TransactionController::class,'store'])->name('transactions.store');
        Route::get('/stock-opnames/create',[StockOpnameController::class,'create'])->name('stock-opnames.create');
        Route::post('/stock-opnames',[StockOpnameController::class,'store'])->name('stock-opnames.store');
    });

    Route::get('/transactions/{type}',[TransactionController::class,'index'])->name('transactions.index');
    Route::get('/transactions/{type}/{id}',[TransactionController::class,'show'])->name('transactions.show');
    Route::get('/stock-opnames',[StockOpnameController::class,'index'])->name('stock-opnames.index');
    Route::get('/stock-opnames/{id}',[StockOpnameController::class,'show'])->name('stock-opnames.show');
    Route::get('/stock-movements',MovementController::class)->name('movements.index');
    Route::get('/reports/stock',[ReportController::class,'stock'])->name('reports.stock');
    Route::get('/reports/stock/csv',[ReportController::class,'stockCsv'])->name('reports.stock.csv');
    Route::get('/reports/{type}',[ReportController::class,'transaction'])->whereIn('type',['incoming','outgoing'])->name('reports.transactions');
});
