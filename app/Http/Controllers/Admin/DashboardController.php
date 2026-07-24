<?php

namespace App\Http\Controllers\Admin;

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
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'clientes' => Cliente::count(),
                'productos' => Producto::count(),
                'proveedores' => Proveedor::count(),
                'ventas' => Venta::count(),
                'requisiciones' => Requisicion::count(),
                'ordenes_compras' => OrdenCompra::count(),
                'inventario' => Inventario::count(),
                'entradas' => Entrada::count(),
                'salidas' => Salida::count(),
            ],
        ]);
    }
}
