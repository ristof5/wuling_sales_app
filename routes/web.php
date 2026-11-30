<?php

use App\Http\Controllers\PublicCatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicCatalogController::class, 'index'])->name('catalog.index');
Route::get('/mobil/{carModel:slug}', [PublicCatalogController::class, 'show'])->name('catalog.show');
