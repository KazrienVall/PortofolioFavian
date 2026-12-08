<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.home');
Route::get('/proyek/{slug}', [PortfolioController::class, 'show'])->name('portfolio.project');
Route::post('/kontak', [PortfolioController::class, 'storeInquiry'])->name('portfolio.contact.store');
Route::get('/api/server-status', [PortfolioController::class, 'serverStatus'])->name('portfolio.server-status');
