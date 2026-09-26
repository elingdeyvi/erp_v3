<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Entrada;
use App\Models\Inventario;
use App\Models\OrdenCompra;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Requisicion;
use App\Models\Salida;
use App\Models\Venta;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BootstrapController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'roles' => $user->getRoleNames('web')->values(),
                ],
                'permissions' => $user->getAllPermissions()->pluck('name')->values(),
                'dashboard' => [
                    'clientes' => Cliente::query()->count(),
                    'productos' => Producto::query()->count(),
                    'proveedores' => Proveedor::query()->count(),
                    'ventas' => Venta::query()->count(),
                    'requisiciones' => Requisicion::query()->count(),
                    'ordenes_compras' => OrdenCompra::query()->count(),
                    'inventario' => Inventario::query()->count(),
                    'entradas' => Entrada::query()->count(),
                    'salidas' => Salida::query()->count(),
                    'ventas_activas' => Venta::query()->where('status', 1)->where(function ($q) {
                        $q->whereNull('finalizado')->orWhere('finalizado', '!=', 'SI');
                    })->count(),
                    'oc_activas' => OrdenCompra::query()->where('status', 1)->count(),
                    'req_activas' => Requisicion::query()->where('status', 1)->count(),
                    'entradas_mes' => Entrada::query()->whereMonth('fecha', now()->month)->whereYear('fecha', now()->year)->count(),
                    'salidas_mes' => Salida::query()->whereMonth('fecha', now()->month)->whereYear('fecha', now()->year)->count(),
                ],
            ],
        ]);
    }
}
