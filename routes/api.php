<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PedidoController;

// Rotas RESTful para pedidos (sem autenticação por enquanto)
Route::apiResource('api-pedidos', PedidoController::class);
