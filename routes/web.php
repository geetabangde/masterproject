<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Admin\PackingTypeController;
use App\Http\Controllers\Admin\LedgerMasterController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\BagController;
use App\Http\Controllers\Admin\DynamicModulesController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\ModuleRecordController;

// Home route
Route::get('/', fn() => view('welcome'));

// ================= LOGIN / LOGOUT ================= //
Route::prefix('admin')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('admin.login')->middleware('admin.guest');
    Route::get('/register', [LoginController::class, 'userRegister'])->name('admin.UserRegister')->middleware('admin.guest');
    Route::post('/add-register', [LoginController::class, 'store'])->name('admin.newUserRegister');
    Route::post('/login', [LoginController::class, 'login'])->name('admin.login.submit');
    Route::get('/logout', [LoginController::class, 'logout'])->name('admin.logout');

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard')->middleware('auth.admin');

    Route::get('packing-type', [PackingTypeController::class, 'index'])->name('admin.packingType');

    // Ledger Master
    Route::prefix('ledger-master')->name('admin.ledgerMaster.')->group(function () {
        Route::get('/', [LedgerMasterController::class, 'index'])->name('index');
        Route::get('create', [LedgerMasterController::class, 'create'])->name('create');
        Route::post('store', [LedgerMasterController::class, 'store'])->name('store');
        Route::get('edit/{id}', [LedgerMasterController::class, 'edit'])->name('edit');
        Route::post('update/{id}', [LedgerMasterController::class, 'update'])->name('update');
        Route::get('delete/{id}', [LedgerMasterController::class, 'destroy'])->name('delete');
        Route::get('view/{id}', [LedgerMasterController::class, 'show'])->name('view');
    });

    // Purchase
    Route::prefix('purchase')->name('admin.purchase.')->group(function () {
        Route::get('/', [PurchaseController::class, 'index'])->name('index');
        Route::get('create', [PurchaseController::class, 'create'])->name('create');
        Route::get('edit/{id}', [PurchaseController::class, 'edit'])->name('edit');
        Route::get('view/{id}', [PurchaseController::class, 'show'])->name('view');
        Route::get('delete/{id}', [PurchaseController::class, 'destroy'])->name('delete');
        Route::post('store', [PurchaseController::class, 'store'])->name('store');
        Route::post('update/{id}', [PurchaseController::class, 'update'])->name('update');
    });

    // Bags
    Route::prefix('bags')->name('admin.bags.')->group(function () {
        Route::get('/', [BagController::class, 'index'])->name('index');
        Route::get('create', [BagController::class, 'create'])->name('create');
        Route::get('edit/{id}', [BagController::class, 'edit'])->name('edit');
        Route::get('view/{id}', [BagController::class, 'show'])->name('view');
        Route::get('delete/{id}', [BagController::class, 'destroy'])->name('delete');
        Route::post('store', [BagController::class, 'store'])->name('store');
        Route::post('update/{id}', [BagController::class, 'update'])->name('update');
    });

    // Dynamic Modules
    Route::prefix('dynamic-modules')->name('admin.dynamicmodules.')->group(function () {
        Route::get('/', [DynamicModulesController::class, 'index'])->name('index');
        Route::get('create', [DynamicModulesController::class, 'create'])->name('create');
          Route::get('edit/{module}', [DynamicModulesController::class, 'edit'])->name('edit');
          Route::get('delete/{module}', [DynamicModulesController::class, 'destroy'])->name('delete');
 
         Route::post('update/{module}', [DynamicModulesController::class, 'update'])->name('update');
          Route::post('store', [DynamicModulesController::class, 'store'])->name('store');
    });

    // Modules + Records (nested)
    Route::prefix('modules')->name('admin.modules.')->group(function () {
        Route::resource('/', DynamicModulesController::class)->parameters(['' => 'module']);

        Route::prefix('{module}/records')->name('records.')->group(function () {
            Route::get('/', [ModuleRecordController::class, 'index'])->name('index');
            Route::get('create', [ModuleRecordController::class, 'create'])->name('create');
            Route::post('/', [ModuleRecordController::class, 'store'])->name('store');
            Route::get('{record}/edit', [ModuleRecordController::class, 'edit'])->name('edit');
            Route::put('{record}', [ModuleRecordController::class, 'update'])->name('update');
            Route::delete('{record}', [ModuleRecordController::class, 'destroy'])->name('destroy');
        });
    });
});
