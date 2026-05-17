<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MarketingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MarketingController::class, 'home'])->name('home');
Route::get('/stok-live', [MarketingController::class, 'stockSnapshot'])->name('marketing.stock-snapshot');
Route::view('/solusi', 'marketing.solutions')->name('marketing.solutions');
Route::view('/fitur', 'marketing.features')->name('marketing.features');
Route::view('/tentang', 'marketing.about')->name('marketing.about');
Route::view('/kontak', 'marketing.contact')->name('marketing.contact');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::post('/logout', [SessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/dashboard', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/stok-bahan', [InventoryController::class, 'ingredients'])->name('inventory.ingredients');
    Route::get('/transaksi-stok', [InventoryController::class, 'movements'])->name('inventory.movements');
    Route::get('/laporan', [InventoryController::class, 'reports'])->name('inventory.reports');
    Route::get('/input-data', [InventoryController::class, 'input'])->name('inventory.input');

    Route::post('/ingredients', [InventoryController::class, 'storeIngredient'])->name('ingredients.store');
    Route::post('/stock-movements', [InventoryController::class, 'storeStockMovement'])->name('stock-movements.store');
    Route::post('/daily-revenues', [InventoryController::class, 'storeDailyRevenue'])->name('daily-revenues.store');
});
