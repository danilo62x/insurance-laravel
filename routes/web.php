<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AppInsuranceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Public site (insurance products + quote) ────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/produtos', [SiteController::class, 'products'])->name('products');
Route::get('/produtos/{slug}', [SiteController::class, 'productDetail'])->name('product.detail');
Route::get('/cotacao', [SiteController::class, 'quote'])->name('quote');
Route::get('/sobre', [SiteController::class, 'about'])->name('about');
Route::get('/contato', [SiteController::class, 'contact'])->name('contact');

// ─── Auth (guest only) ───────────────────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── App (broker — auth-gated, mock) ─────────────────────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/apolices', [AppInsuranceController::class, 'policies'])->name('app.policies');
    Route::get('/app/cotacoes', [AppInsuranceController::class, 'quotes'])->name('app.quotes');
    Route::get('/app/sinistros', [AppInsuranceController::class, 'claims'])->name('app.claims');
    Route::get('/app/clientes', [AppInsuranceController::class, 'clients'])->name('app.clients');
    Route::get('/app/financeiro', [AppInsuranceController::class, 'finance'])->name('app.finance');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
