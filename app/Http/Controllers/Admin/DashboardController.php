<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Cotizacion;
use App\Models\Entrada;
use App\Models\Inventario;
use App\Models\OrdenCompra;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Proyecto;
use App\Models\Requisicion;
use App\Models\Salida;
use App\Models\Venta;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'clientes' => Cliente::query()->count(),
                'productos' => Producto::query()->count(),
                'proveedores' => Proveedor::query()->count(),
                'ventas' => Venta::query()->count(),
                'requisiciones' => Requisicion::query()->count(),
                'ordenes_compras' => OrdenCompra::query()->count(),
                'inventario' => Inventario::query()->count(),
                'entradas' => Entrada::query()->count(),
                'salidas' => Salida::query()->count(),
                'req_enviar_compra' => Requisicion::query()
                    ->where('status', 1)
                    ->where(function ($q) {
                        $q->whereNull('enviar_compra')->orWhere('enviar_compra', '!=', 'SI');
                    })
                    ->count(),
                'oc_pendientes_firma' => OrdenCompra::query()
                    ->where('status', 1)
                    ->where(function ($q) {
                        $q->whereNull('firma_autoriza')->orWhere('firma_autoriza', '');
                    })
                    ->count(),
                'ventas_activas' => Venta::query()
                    ->where('status', 1)
                    ->where(function ($q) {
                        $q->whereNull('finalizado')->orWhere('finalizado', '!=', 'SI');
                    })
                    ->count(),
                'stock_bajo' => Inventario::query()->where('cantidad', '<=', 5)->count(),
                'cotizaciones' => Cotizacion::query()->count(),
                'cotizaciones_abiertas' => Cotizacion::query()->whereIn('status', [1, 2])->count(),
                'oc_pago_pendiente' => OrdenCompra::query()
                    ->where('status', 1)
                    ->where(function ($q) {
                        $q->whereNull('estado_pago')->orWhere('estado_pago', '!=', 'pagado');
                    })
                    ->count(),
                'proyectos' => Proyecto::query()->count(),
                'proyectos_activos' => Proyecto::query()->where('status', 1)->count(),
                'avance_promedio' => round((float) Proyecto::query()->where('status', 1)->avg('avance_pct'), 1),
            ],
        ]);
    }
}
