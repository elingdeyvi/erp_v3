<?php

use App\Http\Controllers\Api\Mobile\BootstrapController;
use App\Http\Controllers\Api\Mobile\ClienteController;
use App\Http\Controllers\Api\Mobile\EntradaController;
use App\Http\Controllers\Api\Mobile\InventarioController;
use App\Http\Controllers\Api\Mobile\OrdenCompraController;
use App\Http\Controllers\Api\Mobile\ProductoController;
use App\Http\Controllers\Api\Mobile\ProfileController;
use App\Http\Controllers\Api\Mobile\ProveedorController;
use App\Http\Controllers\Api\Mobile\RequisicionController;
use App\Http\Controllers\Api\Mobile\SalidaController;
use App\Http\Controllers\Api\Mobile\VentaController;
use App\Http\Controllers\Api\StorageController;
use App\Http\Controllers\Api\TokenController;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'app' => config('app.name'),
        'env' => app()->environment(),
        'time' => now()->toIso8601String(),
    ]);
});

// Storage público: sin login, para habilitar desde el navegador.
Route::get('/storage', [StorageController::class, 'status']);
Route::get('/storage/link', [StorageController::class, 'link'])->middleware('throttle:10,1');
Route::post('/storage/link', [StorageController::class, 'link'])->middleware('throttle:10,1');

Route::prefix('/tokens')->group(function (): void {
    Route::post('/create', [TokenController::class, 'create'])->middleware('throttle:10,1');
});

Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('/tokens/logout', [TokenController::class, 'logout']);

    Route::get('/mobile/bootstrap', BootstrapController::class);
    Route::get('/mobile/profile', [ProfileController::class, 'show']);
    Route::put('/mobile/profile', [ProfileController::class, 'update']);
    Route::put('/mobile/profile/password', [ProfileController::class, 'updatePassword']);

    Route::get('/mobile/ventas', [VentaController::class, 'index']);
    Route::get('/mobile/ventas/{venta}', [VentaController::class, 'show']);
    Route::post('/mobile/ventas/{venta}/enviar-produccion', [VentaController::class, 'enviarProduccion']);
    Route::post('/mobile/ventas/{venta}/enviar-almacen', [VentaController::class, 'enviarAlmacen']);
    Route::post('/mobile/ventas/{venta}/enviar-laboratorio', [VentaController::class, 'enviarLaboratorio']);
    Route::post('/mobile/ventas/{venta}/enviar-logistica', [VentaController::class, 'enviarLogistica']);
    Route::post('/mobile/ventas/{venta}/enviar-contabilidad', [VentaController::class, 'enviarContabilidad']);
    Route::post('/mobile/ventas/{venta}/finalizar', [VentaController::class, 'finalizar']);

    Route::get('/mobile/requisiciones', [RequisicionController::class, 'index']);
    Route::get('/mobile/requisiciones/{requisicion}', [RequisicionController::class, 'show']);
    Route::post('/mobile/requisiciones/{requisicion}/cancelar', [RequisicionController::class, 'cancelar']);
    Route::post('/mobile/requisiciones/{requisicion}/enviar-compra', [RequisicionController::class, 'enviarCompra']);
    Route::post('/mobile/requisiciones/{requisicion}/autorizar-produccion', [RequisicionController::class, 'autorizarProduccion']);
    Route::post('/mobile/requisiciones/{requisicion}/firmar-solicita', [RequisicionController::class, 'firmarSolicita']);

    Route::get('/mobile/ordenes-compras', [OrdenCompraController::class, 'index']);
    Route::get('/mobile/ordenes-compras/{ordenCompra}', [OrdenCompraController::class, 'show']);
    Route::post('/mobile/ordenes-compras/{ordenCompra}/cancelar', [OrdenCompraController::class, 'cancelar']);
    Route::post('/mobile/ordenes-compras/{ordenCompra}/firmar-solicita', [OrdenCompraController::class, 'firmarSolicita']);
    Route::post('/mobile/ordenes-compras/{ordenCompra}/firmar-autoriza', [OrdenCompraController::class, 'firmarAutoriza']);
    Route::post('/mobile/ordenes-compras/{ordenCompra}/firmar-general', [OrdenCompraController::class, 'firmarGeneral']);

    Route::get('/mobile/inventario', [InventarioController::class, 'index']);
    Route::get('/mobile/clientes', [ClienteController::class, 'index']);
    Route::get('/mobile/productos', [ProductoController::class, 'index']);

    Route::get('/mobile/proveedores', [ProveedorController::class, 'index']);
    Route::get('/mobile/proveedores/{proveedor}', [ProveedorController::class, 'show']);

    Route::get('/mobile/entradas', [EntradaController::class, 'index']);
    Route::get('/mobile/entradas/meta', [EntradaController::class, 'formMeta']);
    Route::post('/mobile/entradas', [EntradaController::class, 'store']);
    Route::get('/mobile/entradas/{entrada}', [EntradaController::class, 'show']);
    Route::delete('/mobile/entradas/{entrada}', [EntradaController::class, 'destroy']);

    Route::get('/mobile/salidas', [SalidaController::class, 'index']);
    Route::get('/mobile/salidas/meta', [SalidaController::class, 'formMeta']);
    Route::post('/mobile/salidas', [SalidaController::class, 'store']);
    Route::get('/mobile/salidas/{salida}', [SalidaController::class, 'show']);
    Route::delete('/mobile/salidas/{salida}', [SalidaController::class, 'destroy']);
});
