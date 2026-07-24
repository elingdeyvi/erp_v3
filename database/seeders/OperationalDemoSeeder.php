<?php

namespace Database\Seeders;

use App\Models\CentroCosto;
use App\Models\Cliente;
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
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Requisicion;
use App\Models\Salida;
use App\Models\Unidad;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Documentos operativos de ejemplo (Ventas, Req, OC, Entradas, Salidas)
 * inspirados en el dump legado dbs8924845.
 */
class OperationalDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (Venta::query()->exists()) {
            return;
        }

        $admin = User::query()->where('email', 'admin@vertab.com')->first();
        $ventasUser = User::query()->where('email', 'ventas@vertab.com')->first() ?? $admin;
        $comprasUser = User::query()->where('email', 'compras@vertab.com')->first() ?? $admin;
        $almacenUser = User::query()->where('email', 'almacen@vertab.com')->first() ?? $admin;
        $produccionUser = User::query()->where('email', 'produccion@vertab.com')->first() ?? $admin;

        $cliente = Cliente::query()->where('name', 'KRAP')->first();
        $productos = Producto::query()->orderBy('id_producto')->take(4)->get();
        $unidad = Unidad::query()->where('unidad', 'SACO')->first();
        $proveedor = Proveedor::query()->where('alias', 'ENERGY INDUSTRY')->first()
            ?? Proveedor::query()->first();
        $depLogistica = Departamento::query()->where('departamento_general', 'logistica')->first();
        $depAlmacen = Departamento::query()->where('departamento_general', 'almacen')->first();
        $depCompras = Departamento::query()->where('departamento_general', 'compras')->first();
        $ccAlmacen = CentroCosto::query()->where('clave', 'almacen')->first();
        $ccLogistica = CentroCosto::query()->where('clave', 'logistica')->first();
        $iva = Iva::query()->where('iva', 16)->first();
        $moneda = Moneda::query()->where('nomenglatura', 'MXN')->first();

        if (! $cliente || $productos->count() < 2 || ! $admin) {
            return;
        }

        DB::transaction(function () use (
            $admin, $ventasUser, $comprasUser, $almacenUser, $produccionUser,
            $cliente, $productos, $unidad, $proveedor,
            $depLogistica, $depAlmacen, $depCompras, $ccAlmacen, $ccLogistica, $iva, $moneda
        ) {
            $venta = Venta::query()->create([
                'fecha' => now()->toDateString(),
                'descripcion' => 'GOMA — requerimiento demo KRAP',
                'status' => 1,
                'id_cliente' => $cliente->id_cliente,
                'observaciones' => 'Ejemplo migrado Fase 1 (estilo VOS-VT-RS-001-23)',
                'oc' => '113',
                'folio' => 'VOS-VT-RS-001-'.now()->format('y'),
                'enviar_produccion' => 'SI',
                'enterado_produccion' => 'SI',
                'enviar_almacen' => 'SI',
                'enviar_laboratorio' => 'NO',
                'enviar_logistica' => 'NO',
                'enviar_contabilidad' => 'NO',
                'finalizado' => 'NO',
                'registrado' => now(),
                'modificado' => now(),
                'id_user_creador' => $ventasUser->id,
            ]);

            foreach ($productos->take(2) as $producto) {
                DetalleVenta::query()->create([
                    'id_venta' => $venta->id,
                    'id_producto' => $producto->id_producto,
                    'clv_producto' => $producto->clv_producto,
                    'name_producto' => $producto->nombre,
                    'cantidad' => 10,
                    'id_unidad' => $unidad?->id_unidad ?? $producto->id_unidad,
                    'name_unidad' => $unidad?->unidad ?? 'SACO',
                ]);
            }

            $req = Requisicion::query()->create([
                'fecha' => now()->toDateString(),
                'id_cc' => $ccAlmacen?->id_cc,
                'id_departamento' => $depAlmacen?->id_departamento ?? $depCompras?->id_departamento,
                'comentarios' => 'Reposición de químicos almacén — demo',
                'urgencia' => 'Alta',
                'id_usuario' => $produccionUser->id,
                'status' => 1,
                'enviar_produccion' => 'NO',
                'autoriza_produccion' => 'NO',
                'enviar_compra' => 'NO',
                'enterado_compra' => 'NO',
                'registrado' => now(),
                'modificado' => now(),
                'anio' => (float) now()->format('Y'),
                'contador' => 1,
                'id_documento' => '001-'.now()->format('y'),
            ]);

            foreach ($productos->take(3) as $i => $producto) {
                DetalleRequisicion::query()->create([
                    'id_requisicion' => $req->id_requisicion,
                    'id_producto' => $producto->id_producto,
                    'producto' => $producto->nombre,
                    'cantidad' => 20 + ($i * 5),
                    'id_unidad' => $producto->id_unidad,
                    'observacion' => 'Stock mínimo',
                    'cantidad_procesada' => 0,
                ]);
            }

            $reqEnviada = Requisicion::query()->create([
                'fecha' => now()->subDays(2)->toDateString(),
                'id_cc' => $ccLogistica?->id_cc,
                'id_departamento' => $depLogistica?->id_departamento ?? $depCompras?->id_departamento,
                'comentarios' => 'Material para logística — ya enviada a compras',
                'urgencia' => 'Media',
                'id_usuario' => $comprasUser->id,
                'status' => 2,
                'enviar_compra' => 'SI',
                'autoriza_produccion' => 'SI',
                'firma_solicita' => 'firma_'.$comprasUser->id.'_demo.png',
                'registrado' => now()->subDays(2),
                'modificado' => now(),
                'anio' => (float) now()->format('Y'),
                'contador' => 2,
                'id_documento' => '002-'.now()->format('y'),
            ]);

            $productoOc = $productos->first();
            DetalleRequisicion::query()->create([
                'id_requisicion' => $reqEnviada->id_requisicion,
                'id_producto' => $productoOc->id_producto,
                'producto' => $productoOc->nombre,
                'cantidad' => 50,
                'id_unidad' => $productoOc->id_unidad,
                'cantidad_procesada' => 20,
            ]);

            $cantidad = 20;
            $precio = 900;
            $subtotal = $cantidad * $precio;
            $ivaPct = (float) ($iva?->iva ?? 16);
            $ivaImporte = round($subtotal * ($ivaPct / 100), 2);

            $oc = OrdenCompra::query()->create([
                'id_requisicion' => $reqEnviada->id_requisicion,
                'fecha' => now()->subDay()->toDateString(),
                'id_proveedor' => $proveedor->id_proveedor,
                'subtotal' => $subtotal,
                'id_iva' => $iva?->id_iva,
                'iva' => $ivaImporte,
                'total' => $subtotal + $ivaImporte,
                'tipo_pago' => 'Contado',
                'tiempo_entrega' => 'inmediato',
                'descuento' => 0,
                'iva_retenido' => 0,
                'id_departamento' => $depLogistica?->id_departamento ?? $depCompras?->id_departamento,
                'id_cc' => $ccLogistica?->id_cc,
                'observacion' => 'OC demo estilo VTB-001',
                'autorizacion' => '',
                'id_usuario' => $comprasUser->id,
                'flete' => 0,
                'lugar_entrega' => 'almacen',
                'garantia' => '1 año',
                'status' => 1,
                'check_flete' => 'NO',
                'enviar_compra' => 'SI',
                'registrado' => now()->subDay(),
                'modificado' => now(),
                'id_moneda' => $moneda?->id_moneda,
                'firma_solicita' => 'firma_solicita_demo.png',
                'anio' => (float) now()->format('y'),
                'contador' => 1,
                'id_documento' => 'VTB-001-'.now()->format('y'),
            ]);

            DetalleOrdenCompra::query()->create([
                'id_orden_compra' => $oc->id_orden_compra,
                'id_producto' => $productoOc->id_producto,
                'cantidad' => $cantidad,
                'precio_unitario' => $precio,
                'importe' => $subtotal,
                'id_unidad' => $unidad?->unidad ?? 'SACO',
                'name' => $productoOc->nombre,
                'autoriza_compra' => 'NO',
            ]);

            $entrada = Entrada::query()->create([
                'fecha' => now()->toDateString(),
                'orden_compra' => $oc->id_documento,
                'tipo_documento' => 'Factura',
                'folio_doc' => 'FAC-DEMO-001',
                'id_moneda' => $moneda?->id_moneda,
                'id_usuario' => $almacenUser->id,
                'observaciones' => 'Entrada demo asociada a OC',
                'recibe' => 'SANTIAGO PEREZ MELO',
                'transporta' => 'Transportes Demo',
                'envia' => $proveedor->razon_social,
                'status' => 1,
            ]);

            $prodEntrada = $productos->get(1) ?? $productoOc;
            DetalleEntrada::query()->create([
                'id_entrada' => $entrada->id_entrada,
                'id_producto' => $prodEntrada->id_producto,
                'cantidad' => 15,
                'id_proveedor' => $proveedor->id_proveedor,
            ]);
            Inventario::query()->where('id_producto', $prodEntrada->id_producto)->increment('cantidad', 15);

            $salida = Salida::query()->create([
                'fecha' => now()->toDateString(),
                'envia' => 'Almacén VERTAB',
                'transporta' => 'Logística interna',
                'recibe' => 'Producción',
                'id_usuario' => $almacenUser->id,
                'observacion' => 'Salida demo a producción',
                'status' => 1,
            ]);

            $prodSalida = $productos->first();
            DetalleSalida::query()->create([
                'id_salida' => $salida->id_salida,
                'id_producto' => $prodSalida->id_producto,
                'cantidad' => 5,
            ]);
            $inv = Inventario::query()->where('id_producto', $prodSalida->id_producto)->first();
            if ($inv) {
                $inv->update(['cantidad' => max(0, (float) $inv->cantidad - 5)]);
            }
        });
    }
}
