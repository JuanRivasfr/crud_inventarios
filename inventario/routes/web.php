<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;

Route::resource('productos', ProductoController::class);
Route::resource('ventas', VentaController::class);
