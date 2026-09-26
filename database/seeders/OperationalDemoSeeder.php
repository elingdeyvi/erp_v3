<?php

namespace Database\Seeders;

use App\Models\CentroCosto;
use App\Models\Cliente;
use App\Models\Cotizacion;
use App\Models\CotizacionDetalle;
use App\Models\Departamento;
use App\Models\DetalleEntrada;
use App\Models\DetalleOrdenCompra;
use App\Models\DetalleRequisicion;
use App\Models\DetalleSalida;
use App\Models\DetalleVenta;
use App\Models\Entrada;
use App\Models\Inventario;
use App\Models\Iva;
use App\Models\Moneda;
use App\Models\OrdenCompra;
use App\Models\OrdenCompraPago;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Proyecto;
use App\Models\Requisicion;
use App\Models\Salida;
use App\Models\Unidad;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Historia demo coherente ObraLink — un solo proyecto atraviesa toda la cadena:
 * Proyecto → Venta → Req → Cotizaciones → OC → Pago → Entrada → Salida.
 */
class OperationalDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@obralink.demo')->first()
            ?? User::query()->where('email', 'admin@vertab.com')->first();
        $ventasUser = User::query()->where('email', 'ventas@obralink.demo')->first()
            ?? User::query()->where('email', 'ventas@vertab.com')->first()
            ?? $admin;
        $comprasUser = User::query()->where('email', 'compras@obralink.demo')->first()
            ?? User::query()->where('email', 'compras@vertab.com')->first()
            ?? $admin;
        $almacenUser = User::query()->where('email', 'almacen@obralink.demo')->first()
            ?? User::query()->where('email', 'almacen@vertab.com')->first()
            ?? $admin;
        $produccionUser = User::query()->where('email', 'produccion@obralink.demo')->first()
            ?? User::query()->where('email', 'produccion@vertab.com')->first()
            ?? $admin;

        if (! $admin) {
            return;
        }

        $cliente = Cliente::query()->where('name', 'Constructora Golfo del Sur')->first()
            ?? Cliente::query()->where('name', 'KRAP')->first()
            ?? Cliente::query()->first();

        $proveedorA = Proveedor::query()->where('alias', 'ACERO DEL SURESTE')->first()
            ?? Proveedor::query()->where('alias', 'ENERGY INDUSTRY')->first()
            ?? Proveedor::query()->first();
        $proveedorB = Proveedor::query()->where('alias', 'MATERIALES TABASCO')->first()
            ?? Proveedor::query()->orderBy('id_proveedor')->skip(1)->first()
            ?? $proveedorA;

        $productos = Producto::query()->orderBy('id_producto')->take(4)->get();
        $unidad = Unidad::query()->where('unidad', 'SACO')->first()
            ?? Unidad::query()->first();
        $depAlmacen = Departamento::query()->where('departamento_general', 'almacen')->first();
        $depCompras = Departamento::query()->where('departamento_general', 'compras')->first();
        $depProduccion = Departamento::query()->where('departamento_general', 'produccion')->first();
        $ccAlmacen = CentroCosto::query()->where('clave', 'almacen')->first();
        $iva = Iva::query()->where('iva', 16)->first();
        $moneda = Moneda::query()->where('nomenglatura', 'MXN')->first();

        if (! $cliente || $productos->count() < 2 || ! $proveedorA) {
            return;
        }

        // Evita duplicar la historia demo si ya existe el proyecto clave.
        if (Proyecto::query()->where('clave', 'OL-CORREDOR-SUR')->exists()) {
            return;
        }

        DB::transaction(function () use (
            $admin, $ventasUser, $comprasUser, $almacenUser, $produccionUser,
            $cliente, $proveedorA, $proveedorB, $productos, $unidad,
            $depAlmacen, $depCompras, $depProduccion, $ccAlmacen, $iva, $moneda
        ) {
            $p1 = $productos[0];
            $p2 = $productos[1];
            $p3 = $productos[2] ?? $p1;

            $proyecto = Proyecto::query()->create([
                'nombre' => 'Corredor Sur — Tramo 2 (demo)',
                'clave' => 'OL-CORREDOR-SUR',
                'id_cliente' => $cliente->id_cliente,
                'id_cc' => $ccAlmacen?->id_cc,
                'fecha_inicio' => now()->subMonths(2)->toDateString(),
                'fecha_fin' => now()->addMonths(4)->toDateString(),
                'avance_pct' => 35,
                'ubicacion' => 'Comalcalco, Tabasco',
                'descripcion' => 'Obra demo ObraLink: cadena completa Req→Cot→OC→Recepción→Pago→Salida→Venta.',
                'status' => 1,
                'id_usuario' => $admin->id,
            ]);

            $proyectoB = Proyecto::query()->create([
                'nombre' => 'Planta Norte — Ampliación (demo)',
                'clave' => 'OL-PLANTA-NORTE',
                'id_cliente' => $cliente->id_cliente,
                'fecha_inicio' => now()->subMonth()->toDateString(),
                'avance_pct' => 12,
                'ubicacion' => 'Cárdenas, Tabasco',
                'descripcion' => 'Segundo proyecto demo (menos avanzado).',
                'status' => 1,
                'id_usuario' => $admin->id,
            ]);

            // 7. Cliente — venta ligada al proyecto
            $venta = Venta::query()->create([
                'fecha' => now()->subDays(20)->toDateString(),
                'descripcion' => 'RS Corredor Sur — suministro y avance de obra',
                'status' => 1,
                'id_cliente' => $cliente->id_cliente,
                'id_proyecto' => $proyecto->id_proyecto,
                'observaciones' => 'Demo ObraLink: venta del mismo proyecto que la cadena de compras',
                'oc' => 'OG-2026-088',
                'folio' => 'OL-RS-001-'.now()->format('y'),
                'enviar_produccion' => 'SI',
                'enterado_produccion' => 'SI',
                'enviar_almacen' => 'SI',
                'enviar_laboratorio' => 'NO',
                'enviar_logistica' => 'NO',
                'enviar_contabilidad' => 'NO',
                'finalizado' => 'NO',
                'registrado' => now()->subDays(20),
                'modificado' => now(),
                'id_user_creador' => $ventasUser->id,
            ]);

            foreach ([$p1, $p2] as $prod) {
                DetalleVenta::query()->create([
                    'id_venta' => $venta->id,
                    'id_producto' => $prod->id_producto,
                    'clv_producto' => $prod->clv_producto,
                    'name_producto' => $prod->nombre,
                    'cantidad' => 10,
                    'id_unidad' => $unidad?->id_unidad ?? $prod->id_unidad,
                    'name_unidad' => $unidad?->unidad ?? 'SACO',
                ]);
            }

            // 2. Compras — requisición del proyecto
            $req = Requisicion::query()->create([
                'fecha' => now()->subDays(15)->toDateString(),
                'id_cc' => $ccAlmacen?->id_cc,
                'id_proyecto' => $proyecto->id_proyecto,
                'id_departamento' => $depProduccion?->id_departamento ?? $depAlmacen?->id_departamento,
                'comentarios' => 'Material para frente Corredor Sur — Tramo 2',
                'urgencia' => 'Alta',
                'id_usuario' => $produccionUser->id,
                'status' => 1,
                'enviar_compra' => 'SI',
                'enterado_compra' => 'SI',
                'autoriza_produccion' => 'SI',
                'firma_solicita' => 'firma_demo_solicita.png',
                'registrado' => now()->subDays(15),
                'modificado' => now(),
                'anio' => (float) now()->format('Y'),
                'contador' => 1,
                'id_documento' => 'OL-REQ-001-'.now()->format('y'),
            ]);

            $lineasReq = [
                [$p1, 50, 0],
                [$p2, 30, 0],
                [$p3, 20, 0],
            ];
            foreach ($lineasReq as [$prod, $cant, $proc]) {
                DetalleRequisicion::query()->create([
                    'id_requisicion' => $req->id_requisicion,
                    'id_producto' => $prod->id_producto,
                    'producto' => $prod->nombre,
                    'cantidad' => $cant,
                    'id_unidad' => $prod->id_unidad,
                    'observacion' => 'Para proyecto '.$proyecto->clave,
                    'cantidad_procesada' => $proc,
                ]);
            }

            // Cotización A (seleccionada) y B (descartada) — mismo req/proyecto
            $cotA = $this->crearCotizacion(
                $req, $proyecto, $proveedorA, $comprasUser, $iva, $moneda,
                [
                    [$p1, 50, 850],
                    [$p2, 30, 420],
                    [$p3, 20, 180],
                ],
                Cotizacion::STATUS_SELECCIONADA,
                now()->subDays(10)
            );

            $this->crearCotizacion(
                $req, $proyecto, $proveedorB, $comprasUser, $iva, $moneda,
                [
                    [$p1, 50, 920],
                    [$p2, 30, 450],
                    [$p3, 20, 195],
                ],
                Cotizacion::STATUS_DESCARTADA,
                now()->subDays(10)
            );

            // Cotización abierta en segundo proyecto (sin OC aún)
            $reqB = Requisicion::query()->create([
                'fecha' => now()->subDays(3)->toDateString(),
                'id_proyecto' => $proyectoB->id_proyecto,
                'id_departamento' => $depCompras?->id_departamento,
                'comentarios' => 'Insumos Planta Norte — en cotización',
                'urgencia' => 'Media',
                'id_usuario' => $produccionUser->id,
                'status' => 1,
                'enviar_compra' => 'SI',
                'registrado' => now()->subDays(3),
                'modificado' => now(),
                'anio' => (float) now()->format('Y'),
                'contador' => 2,
                'id_documento' => 'OL-REQ-002-'.now()->format('y'),
            ]);
            DetalleRequisicion::query()->create([
                'id_requisicion' => $reqB->id_requisicion,
                'id_producto' => $p1->id_producto,
                'producto' => $p1->nombre,
                'cantidad' => 15,
                'id_unidad' => $p1->id_unidad,
                'cantidad_procesada' => 0,
            ]);
            $this->crearCotizacion(
                $reqB, $proyectoB, $proveedorA, $comprasUser, $iva, $moneda,
                [[$p1, 15, 880]],
                Cotizacion::STATUS_ENVIADA,
                now()->subDays(2)
            );

            // OC generada desde cotización A
            $oc = OrdenCompra::query()->create([
                'id_requisicion' => $req->id_requisicion,
                'id_cotizacion' => $cotA->id_cotizacion,
                'id_proyecto' => $proyecto->id_proyecto,
                'fecha' => now()->subDays(8)->toDateString(),
                'id_proveedor' => $proveedorA->id_proveedor,
                'subtotal' => $cotA->subtotal,
                'id_iva' => $iva?->id_iva,
                'iva' => $cotA->iva,
                'total' => $cotA->total,
                'monto_pagado' => 0,
                'estado_pago' => 'pendiente',
                'tipo_pago' => 'Crédito 30 días',
                'tiempo_entrega' => '5 días hábiles',
                'descuento' => 0,
                'iva_retenido' => 0,
                'id_departamento' => $depCompras?->id_departamento,
                'id_cc' => $ccAlmacen?->id_cc,
                'observacion' => 'OC demo Corredor Sur (desde cotización seleccionada)',
                'id_usuario' => $comprasUser->id,
                'flete' => 0,
                'lugar_entrega' => 'Almacén Central ObraLink',
                'garantia' => '6 meses',
                'status' => 1,
                'check_flete' => 'NO',
                'enviar_compra' => 'SI',
                'registrado' => now()->subDays(8),
                'modificado' => now(),
                'id_moneda' => $moneda?->id_moneda,
                'firma_solicita' => 'firma_solicita_demo.png',
                'firma_autoriza' => 'firma_autoriza_demo.png',
                'anio' => (float) now()->format('y'),
                'contador' => 1,
                'id_documento' => 'OL-OC-001-'.now()->format('y'),
            ]);

            foreach ($cotA->detalles as $line) {
                DetalleOrdenCompra::query()->create([
                    'id_orden_compra' => $oc->id_orden_compra,
                    'id_producto' => $line->id_producto,
                    'cantidad' => $line->cantidad,
                    'precio_unitario' => $line->precio_unitario,
                    'importe' => $line->importe,
                    'id_unidad' => $line->id_unidad,
                    'name' => $line->name,
                    'autoriza_compra' => 'SI',
                ]);
            }

            // Pago parcial (50%)
            $anticipo = round(((float) $oc->total) * 0.5, 2);
            OrdenCompraPago::query()->create([
                'id_orden_compra' => $oc->id_orden_compra,
                'fecha' => now()->subDays(5)->toDateString(),
                'monto' => $anticipo,
                'forma_pago' => 'Transferencia',
                'referencia' => 'SPEI-OL-DEMO-001',
                'status' => 2,
                'id_usuario' => $comprasUser->id,
                'observacion' => 'Anticipo 50% Corredor Sur',
            ]);
            $oc->update([
                'monto_pagado' => $anticipo,
                'estado_pago' => 'parcial',
            ]);

            // 4. Almacén — entrada validada vs OC (parcial: solo p1 y p2)
            $entrada = Entrada::query()->create([
                'fecha' => now()->subDays(4)->toDateString(),
                'orden_compra' => (string) $oc->id_orden_compra,
                'id_orden_compra' => $oc->id_orden_compra,
                'id_proyecto' => $proyecto->id_proyecto,
                'tipo_documento' => 'Factura',
                'folio_doc' => 'FAC-OL-4481',
                'id_moneda' => $moneda?->id_moneda,
                'id_usuario' => $almacenUser->id,
                'observaciones' => 'Recepción parcial validada vs OC Corredor Sur',
                'recibe' => 'Almacén ObraLink',
                'transporta' => 'Fletes del Sureste',
                'envia' => $proveedorA->razon_social,
                'status' => 1,
                'validada_vs_oc' => true,
            ]);

            $recibidos = [
                [$p1, 40],
                [$p2, 30],
            ];
            foreach ($recibidos as [$prod, $cant]) {
                DetalleEntrada::query()->create([
                    'id_entrada' => $entrada->id_entrada,
                    'id_producto' => $prod->id_producto,
                    'cantidad' => $cant,
                    'id_proveedor' => $proveedorA->id_proveedor,
                ]);
                $inv = Inventario::query()->firstOrCreate(
                    ['id_producto' => $prod->id_producto],
                    ['cantidad' => 0, 'ubicacion' => 'Almacén Central', 'status' => 1]
                );
                $inv->increment('cantidad', $cant);
            }

            // Salida a frente del mismo proyecto
            $salida = Salida::query()->create([
                'fecha' => now()->subDays(2)->toDateString(),
                'envia' => 'Almacén ObraLink',
                'transporta' => 'Logística interna',
                'recibe' => 'Frente Corredor Sur',
                'id_usuario' => $almacenUser->id,
                'id_proyecto' => $proyecto->id_proyecto,
                'observacion' => 'Despacho a obra '.$proyecto->clave,
                'status' => 1,
            ]);
            DetalleSalida::query()->create([
                'id_salida' => $salida->id_salida,
                'id_producto' => $p1->id_producto,
                'cantidad' => 15,
            ]);
            Inventario::query()->where('id_producto', $p1->id_producto)->decrement('cantidad', 15);

            DetalleRequisicion::query()
                ->where('id_requisicion', $req->id_requisicion)
                ->where('id_producto', $p1->id_producto)
                ->update(['cantidad_procesada' => 50]);
            DetalleRequisicion::query()
                ->where('id_requisicion', $req->id_requisicion)
                ->where('id_producto', $p2->id_producto)
                ->update(['cantidad_procesada' => 30]);
        });
    }

    private function crearCotizacion(
        Requisicion $req,
        Proyecto $proyecto,
        Proveedor $proveedor,
        User $user,
        ?Iva $iva,
        ?Moneda $moneda,
        array $lineas,
        int $status,
        $fecha
    ): Cotizacion {
        $cot = Cotizacion::query()->create([
            'id_requisicion' => $req->id_requisicion,
            'id_proyecto' => $proyecto->id_proyecto,
            'id_proveedor' => $proveedor->id_proveedor,
            'fecha' => $fecha->toDateString(),
            'vigencia' => $fecha->copy()->addDays(15)->toDateString(),
            'subtotal' => 0,
            'id_iva' => $iva?->id_iva,
            'iva' => 0,
            'total' => 0,
            'id_moneda' => $moneda?->id_moneda,
            'status' => $status,
            'id_usuario' => $user->id,
            'observacion' => 'Cotización demo '.$proveedor->alias.' / '.$proyecto->clave,
        ]);

        $subtotal = 0;
        foreach ($lineas as [$prod, $cant, $precio]) {
            $importe = round($cant * $precio, 2);
            $subtotal += $importe;
            CotizacionDetalle::query()->create([
                'id_cotizacion' => $cot->id_cotizacion,
                'id_producto' => $prod->id_producto,
                'cantidad' => $cant,
                'precio_unitario' => $precio,
                'importe' => $importe,
                'id_unidad' => $prod->id_unidad,
                'name' => $prod->nombre,
            ]);
        }

        $ivaPct = (float) ($iva?->iva ?? 16);
        $ivaImporte = round($subtotal * ($ivaPct / 100), 2);
        $cot->update([
            'subtotal' => $subtotal,
            'iva' => $ivaImporte,
            'total' => $subtotal + $ivaImporte,
        ]);

        return $cot->fresh('detalles');
    }
}
