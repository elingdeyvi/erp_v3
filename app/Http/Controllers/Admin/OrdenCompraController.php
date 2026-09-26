<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CentroCosto;
use App\Models\Departamento;
use App\Models\DetalleOrdenCompra;
use App\Models\DetalleRequisicion;
use App\Models\Iva;
use App\Models\Moneda;
use App\Models\OrdenCompra;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Requisicion;
use App\Models\Unidad;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class OrdenCompraController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', OrdenCompra::class);

        $user = $request->user();
        $query = OrdenCompra::query()->with(['proveedor', 'departamento']);

        if (! $user->superadmin && ! $user->hasAnyRole(['Admin', 'compras', 'contabilidad', 'direccion_general'])) {
            $query->where('id_departamento', $user->departamento_id);
        }

        $ordenes = $query->orderByDesc('id_orden_compra')->paginate(15)->withQueryString();

        $editingOrden = null;
        if ($request->filled('edit')) {
            $editingOrden = OrdenCompra::query()->with('detalles')->findOrFail($request->integer('edit'));
            $this->authorize('update', $editingOrden);
        } elseif ($request->boolean('create')) {
            $this->authorize('create', OrdenCompra::class);
        }

        return Inertia::render('Admin/OrdenesCompra/Index', [
            'ordenes' => $ordenes,
            'openModal' => $request->boolean('create') || (bool) $editingOrden,
            ...$this->formData($editingOrden),
        ]);
    }

    public function create(): RedirectResponse
    {
        $this->authorize('create', OrdenCompra::class);

        return redirect()->route('admin.ordenes-compras.index', ['create' => 1]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', OrdenCompra::class);
        $data = $this->validatedHeader($request);

        DB::transaction(function () use ($request, $data) {
            $header = collect($data)->except('detalles')->all();
            $header['id_usuario'] = $request->user()->id;
            $header['registrado'] = now();
            $header['modificado'] = now();
            $header['status'] = $header['status'] ?? 1;
            $header['autorizacion'] = $header['autorizacion'] ?? '';
            $header['check_flete'] = $header['check_flete'] ?? 'NO';
            $orden = OrdenCompra::create($header);
            $this->syncDetalles($orden, $request->input('detalles', []));
            $this->recalcTotals($orden);
        });

        return redirect()->route('admin.ordenes-compras.index')->with('success', 'Orden de compra creada.');
    }

    public function show(OrdenCompra $ordenCompra): Response
    {
        $orden = $ordenCompra;
        $this->authorize('view', $orden);
        $orden->load(['proveedor', 'departamento', 'detalles', 'ivaRel', 'moneda', 'pagos', 'proyecto', 'cotizacion']);

        return Inertia::render('Admin/OrdenesCompra/Show', [
            'orden' => $orden,
            'canUpdate' => request()->user()->can('update', $orden),
            'canDelete' => request()->user()->can('delete', $orden),
            'canCancelar' => request()->user()->can('cancelar', $orden),
            'canFirmarSolicita' => request()->user()->can('firmarSolicita', $orden),
            'canFirmarAutoriza' => request()->user()->can('firmarAutoriza', $orden),
            'canFirmarGeneral' => request()->user()->can('firmarGeneral', $orden),
            'canPagar' => request()->user()->can('ordenes_compras.manage') || request()->user()->can('pagos.manage'),
        ]);
    }

    public function edit(OrdenCompra $ordenCompra): RedirectResponse
    {
        $orden = $ordenCompra;
        $this->authorize('update', $orden);

        return redirect()->route('admin.ordenes-compras.index', ['edit' => $orden->id_orden_compra]);
    }

    public function update(Request $request, OrdenCompra $ordenCompra): RedirectResponse
    {
        $orden = $ordenCompra;
        $this->authorize('update', $orden);
        $data = $this->validatedHeader($request);

        DB::transaction(function () use ($request, $orden, $data) {
            $header = collect($data)->except('detalles')->all();
            $header['modificado'] = now();
            $orden->update($header);
            $orden->detalles()->delete();
            $this->syncDetalles($orden, $request->input('detalles', []));
            $this->recalcTotals($orden->fresh());
        });

        return redirect()->route('admin.ordenes-compras.show', $orden)->with('success', 'Orden actualizada.');
    }

    public function destroy(OrdenCompra $ordenCompra): RedirectResponse
    {
        $orden = $ordenCompra;
        $this->authorize('delete', $orden);
        DB::transaction(function () use ($orden) {
            $this->rollbackCantidadProcesada($orden);
            $orden->detalles()->delete();
            $orden->delete();
        });

        return redirect()->route('admin.ordenes-compras.index')->with('success', 'Orden eliminada.');
    }

    public function cancelar(Request $request, OrdenCompra $ordenCompra): RedirectResponse
    {
        $this->authorize('cancelar', $ordenCompra);

        DB::transaction(function () use ($ordenCompra) {
            $this->rollbackCantidadProcesada($ordenCompra);
            $ordenCompra->update(['status' => 0]);

            if ($ordenCompra->id_requisicion) {
                $hasActive = OrdenCompra::query()
                    ->where('id_requisicion', $ordenCompra->id_requisicion)
                    ->where('status', '!=', 0)
                    ->where('id_orden_compra', '!=', $ordenCompra->id_orden_compra)
                    ->exists();

                if (! $hasActive) {
                    Requisicion::query()->where('id_requisicion', $ordenCompra->id_requisicion)->update([
                        'status' => 1,
                        'enterado_compra' => 'NO',
                        'enviar_compra' => 'NO',
                        'enviar_produccion' => 'NO',
                        'autoriza_produccion' => 'NO',
                        'firma_responde' => null,
                        'firma_conformidad' => null,
                        'fecha_conformidad' => null,
                        'id_usuario_responde' => null,
                    ]);
                }
            }
        });

        return redirect()->route('admin.ordenes-compras.show', $ordenCompra)->with('success', 'Orden cancelada.');
    }

    public function firmarSolicita(Request $request, OrdenCompra $ordenCompra): RedirectResponse
    {
        $this->authorize('firmarSolicita', $ordenCompra);
        $ordenCompra->update([
            'firma_solicita' => $this->firmaMarker($request),
            'id_usuario_solicita' => $request->user()->id,
        ]);

        return back()->with('success', 'Firma de solicitud registrada.');
    }

    public function firmarAutoriza(Request $request, OrdenCompra $ordenCompra): RedirectResponse
    {
        $this->authorize('firmarAutoriza', $ordenCompra);
        $ordenCompra->update(['firma_autoriza' => $this->firmaMarker($request)]);

        return back()->with('success', 'Firma de autorización registrada.');
    }

    public function firmarGeneral(Request $request, OrdenCompra $ordenCompra): RedirectResponse
    {
        $this->authorize('firmarGeneral', $ordenCompra);
        $ordenCompra->update([
            'firma_general' => $this->firmaMarker($request),
            'id_usuario_general' => $request->user()->id,
        ]);

        return back()->with('success', 'Firma general registrada.');
    }

    public function registrarPago(Request $request, OrdenCompra $ordenCompra): RedirectResponse
    {
        abort_unless(
            $request->user()->can('ordenes_compras.manage') || $request->user()->can('pagos.manage'),
            403
        );

        $data = $request->validate([
            'fecha' => 'required|date',
            'monto' => 'required|numeric|min:0.01',
            'forma_pago' => 'nullable|string|max:100',
            'referencia' => 'nullable|string|max:200',
            'observacion' => 'nullable|string|max:400',
            'status' => 'nullable|integer|in:1,2',
        ]);

        \App\Models\OrdenCompraPago::create([
            ...$data,
            'id_orden_compra' => $ordenCompra->id_orden_compra,
            'id_usuario' => $request->user()->id,
            'status' => $data['status'] ?? 2,
        ]);

        $pagado = (float) $ordenCompra->pagos()->where('status', 2)->sum('monto');
        $total = (float) $ordenCompra->total;
        $estado = $pagado <= 0 ? 'pendiente' : ($pagado + 0.01 >= $total ? 'pagado' : 'parcial');
        $ordenCompra->update([
            'monto_pagado' => $pagado,
            'estado_pago' => $estado,
        ]);

        return back()->with('success', 'Pago registrado.');
    }

    private function firmaMarker(Request $request): string
    {
        return 'firma_'.$request->user()->id.'_'.now()->format('YmdHis').'.png';
    }

    private function rollbackCantidadProcesada(OrdenCompra $orden): void
    {
        if (! $orden->id_requisicion) {
            return;
        }

        $orden->loadMissing('detalles');
        foreach ($orden->detalles as $detalle) {
            $lineas = DetalleRequisicion::query()
                ->where('id_requisicion', $orden->id_requisicion)
                ->where('id_producto', $detalle->id_producto)
                ->orderBy('id')
                ->get();

            $restante = (float) $detalle->cantidad;
            foreach ($lineas as $linea) {
                if ($restante <= 0) {
                    break;
                }
                $restar = min((float) $linea->cantidad_procesada, $restante);
                $linea->update(['cantidad_procesada' => max(0, (float) $linea->cantidad_procesada - $restar)]);
                $restante -= $restar;
            }
        }
    }

    private function formData(?OrdenCompra $orden): array
    {
        return [
            'orden' => $orden,
            'proveedores' => Proveedor::query()->where('status', 1)->orderBy('razon_social')->get(),
            'departamentos' => Departamento::query()->where('status', 1)->orderBy('departamento')->get(),
            'centros' => CentroCosto::query()->where('status', 1)->get(),
            'proyectos' => \App\Models\Proyecto::query()->where('status', 1)->orderBy('nombre')->get(['id_proyecto', 'nombre', 'clave']),
            'ivas' => Iva::query()->where('status', 1)->get(),
            'monedas' => Moneda::query()->where('status', 1)->get(),
            'productos' => Producto::query()->where('status', 1)->orderBy('nombre')->get(),
            'unidades' => Unidad::query()->where('status', 1)->get(),
        ];
    }

    private function validatedHeader(Request $request): array
    {
        return $request->validate([
            'fecha' => 'required|date',
            'id_proveedor' => 'required|integer',
            'id_departamento' => 'required|integer',
            'id_cc' => 'nullable|integer',
            'id_proyecto' => 'nullable|integer',
            'id_iva' => 'nullable|integer',
            'id_moneda' => 'nullable|integer',
            'tipo_pago' => 'nullable|string|max:100',
            'tiempo_entrega' => 'nullable|string|max:500',
            'descuento' => 'nullable|numeric',
            'iva_retenido' => 'nullable|numeric',
            'flete' => 'nullable|numeric',
            'lugar_entrega' => 'nullable|string|max:200',
            'garantia' => 'nullable|string|max:500',
            'observacion' => 'nullable|string|max:500',
            'check_flete' => 'nullable|string|max:50',
            'status' => 'nullable|integer',
            'detalles' => 'nullable|array',
        ]);
    }

    private function syncDetalles(OrdenCompra $orden, array $detalles): void
    {
        foreach ($detalles as $line) {
            if (empty($line['id_producto'])) {
                continue;
            }
            $producto = Producto::find($line['id_producto']);
            $cantidad = (float) ($line['cantidad'] ?? 0);
            $precio = (float) ($line['precio_unitario'] ?? 0);
            DetalleOrdenCompra::create([
                'id_orden_compra' => $orden->id_orden_compra,
                'id_producto' => $producto->id_producto,
                'cantidad' => $cantidad,
                'precio_unitario' => $precio,
                'importe' => $cantidad * $precio,
                'id_unidad' => $line['id_unidad'] ?? ($producto->unidad?->unidad ?? 'PZA'),
                'name' => $line['name'] ?? $producto->nombre,
                'observacion' => $line['observacion'] ?? null,
            ]);
        }
    }

    private function recalcTotals(OrdenCompra $orden): void
    {
        $subtotal = (float) $orden->detalles()->sum('importe');
        $ivaPct = (float) optional($orden->ivaRel)->iva;
        $iva = round($subtotal * ($ivaPct / 100), 2);
        $total = $subtotal + $iva + (float) $orden->flete - (float) $orden->descuento - (float) $orden->iva_retenido;
        $orden->update([
            'subtotal' => $subtotal,
            'iva' => $iva,
            'total' => $total,
        ]);
    }
}
