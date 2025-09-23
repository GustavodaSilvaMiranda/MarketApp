<?php
use App\Http\Controllers\MarketController;
use Illuminate\Support\Facades\Route;

// 🇬🇧 Route that calls the "search" method in MarketController.
// Used by the Vue frontend to search markets by name.
// 🇪🇸 Ruta que llama al método "search" en MarketController.
// Usada por el frontend Vue para buscar mercados por nombre.
Route::get('/search', [MarketController::class, 'search']);

// 🇬🇧 Route that returns market counts (sales, new listings, rentals, etc.).
// It receives the market {id} as a parameter.
// 🇪🇸 Ruta que devuelve los conteos del mercado (ventas, nuevos anuncios, alquileres, etc.).
// Recibe el {id} del mercado como parámetro.
Route::get('/counts/{id}', [MarketController::class, 'counts']);

// 🇬🇧 Route that returns market prices (historical data, medians, etc.).
// It also receives the market {id} as a parameter.
// 🇪🇸 Ruta que devuelve los precios del mercado (datos históricos, medianas, etc.).
// También recibe el {id} del mercado como parámetro.
Route::get('/prices/{id}', [MarketController::class, 'prices']);