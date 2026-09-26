<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cotizacion;
use App\Models\CotizacionDetalle;
use App\Models\DetalleOrdenCompra;
use App\Models\Iva;
use App\Models\Moneda;
use App\Models\OrdenCompra;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Proyecto;
use App\Models\Requisicion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class CotizacionController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($request->user()->can('cotizaciones.view') || $request->user()->can('cotizaciones.manage'), 403);

        $editing = null;
        if ($request->filled('edit')) {
            $editing = Cotizacion::query()->with('detalles')->findOrFail($request->integer('edit'));
            abort_unless($request->user()->can('cotizaciones.manage'), 403);
        } elseif ($request->boolean('create')) {
            abort_unless($request->user()->can('cotizaciones.manage'), 403);
        }

        $cotizaciones = Cotizacion::query()
            ->with(['proveedor:id_proveedor,razon_social', 'proyecto:id_proyecto,nombre,clave', 'requisicion:id_requisicion'])
            ->when($request->search, function ($q, $s) {
                $q->whereHas('proveedor', fn ($p) => $p->where('razon_social', 'like', "%{$s}%"));
            })
            ->orderByDesc('id_cotizacion')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/Cotizaciones/Index', [
            'cotizaciones' => $cotizaciones,
            'openModal' => $request->boolean('create') || (bool) $editing,
            'cotizacion' => $editing,
            'canManage' => $request->user()->can('cotizaciones.manage'),
            ...$this->formData(),
        ]);
    }

    public function create(): RedirectResponse
    {
        abort_unless(request()->user()->can('cotizaciones.manage'), 403);

        return redirect()->route('admin.cotizaciones.index', ['create' => 1]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->can('cotizaciones.manage'), 403);
        $data = $this->validated($request);

        DB::transaction(function () use ($request, $data) {
            $cot = Cotizacion::create([
                ...collect($data)->except('detalles')->all(),
                'id_usuario' => $request->user()->id,
                'status' => $data['status'] ?? Cotizacion::STATUS_BORRADOR,
            ]);
            $this->syncDetalles($cot, $data['detalles'] ?? []);
            $this->recalc($cot);
        });

        return redirect()->route('admin.cotizaciones.index')->with('success', 'Cotización registrada.');
    }

    public function edit(Cotizacion $cotizacion): RedirectResponse
    {
        abort_unless(request()->user()->can('cotizaciones.manage'), 403);

        return redirect()->route('admin.cotizaciones.index', ['edit' => $cotizacion->id_cotizacion]);
    }

    public function update(Request $request, Cotizacion $cotizacion): RedirectResponse
    {
        abort_unless($request->user()->can('cotizaciones.manage'), 403);
        abort_if((int) $cotizacion->status === Cotizacion::STATUS_SELECCIONADA, 403, 'Cotización ya convertida a OC.');

        $data = $this->validated($request);

        DB::transaction(function () use ($cotizacion, $data) {
            $cotizacion->update(collect($data)->except('detalles')->all());
            $cotizacion->detalles()->delete();
            $this->syncDetalles($cotizacion, $data['detalles'] ?? []);
            $this->recalc($cotizacion);
        });

        return redirect()->route('admin.cotizaciones.index')->with('success', 'Cotización actualizada.');
    }

    public function destroy(Request $request, Cotizacion $cotizacion): RedirectResponse
    {
        abort_unless($request->user()->can('cotizaciones.manage'), 403);
        abort_if((int) $cotizacion->status === Cotizacion::STATUS_SELECCIONADA, 403);

        DB::transaction(function () use ($cotizacion) {
            $cotizacion->detalles()->delete();
            $cotizacion->delete();
        });

        return redirect()->route('admin.cotizaciones.index')->with('success', 'Cotización eliminada.');
    }

    public function seleccionar(Request $request, Cotizacion $cotizacion): RedirectResponse
    {
        abort_unless($request->user()->can('cotizaciones.manage') || $request->user()->can('ordenes_compras.manage'), 403);
        abort_if((int) $cotizacion->status === Cotizacion::STATUS_SELECCIONADA, 422, 'Ya seleccionada.');

        $cotizacion->load('detalles');

        $orden = DB::transaction(function () use ($request, $cotizacion) {
            $orden = OrdenCompra::create([
                'fecha' => now()->toDateString(),
                'id_proveedor' => $cotizacion->id_proveedor,
                'id_requisicion' => $cotizacion->id_requisicion,
                'id_proyecto' => $cotizacion->id_proyecto,
                'id_cotizacion' => $cotizacion->id_cotizacion,
                'id_iva' => $cotizacion->id_iva,
                'id_moneda' => $cotizacion->id_moneda,
                'subtotal' => $cotizacion->subtotal,
                'iva' => $cotizacion->iva,
                'total' => $cotizacion->total,
                'id_usuario' => $request->user()->id,
                'status' => 1,
                'estado_pago' => 'pendiente',
                'monto_pagado' => 0,
                'registrado' => now(),
                'modificado' => now(),
            ]);

            foreach ($cotizacion->detalles as $line) {
                DetalleOrdenCompra::create([
                    'id_orden_compra' => $orden->id_orden_compra,
                    'id_producto' => $line->id_producto,
                    'cantidad' => $line->cantidad,
                    'precio_unitario' => $line->precio_unitario,
                    'importe' => $line->importe,
                    'id_unidad' => $line->id_unidad,
                    'name' => $line->name,
                    'observacion' => $line->observacion,
                ]);
            }

            $cotizacion->update(['status' => Cotizacion::STATUS_SELECCIONADA]);

            if ($cotizacion->id_requisicion) {
                Cotizacion::query()
                    ->where('id_requisicion', $cotizacion->id_requisicion)
                    ->where('id_cotizacion', '!=', $cotizacion->id_cotizacion)
                    ->where('status', '!=', Cotizacion::STATUS_SELECCIONADA)
                    ->update(['status' => Cotizacion::STATUS_DESCARTADA]);
            }

            return $orden;
        });

        return redirect()
            ->route('admin.ordenes-compras.show', $orden)
            ->with('success', 'Cotización seleccionada: se generó la orden de compra.');
    }

    private function formData(): array
    {
        return [
            'proveedores' => Proveedor::query()->where('status', 1)->orderBy('razon_social')->get(['id_proveedor', 'razon_social']),
            'proyectos' => Proyecto::query()->where('status', 1)->orderBy('nombre')->get(['id_proyecto', 'nombre', 'clave']),
            'requisiciones' => Requisicion::query()->where('status', 1)->orderByDesc('id_requisicion')->limit(100)->get(['id_requisicion', 'id_proyecto', 'fecha']),
            'productos' => Producto::query()->where('status', 1)->orderBy('nombre')->get(['id_producto', 'clv_producto', 'nombre', 'id_unidad']),
            'ivas' => Iva::query()->where('status', 1)->get(['id_iva', 'iva', 'descripcion']),
            'monedas' => Moneda::query()->where('status', 1)->get(['id_moneda', 'nomenglatura', 'nombre']),
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'id_requisicion' => 'nullable|integer',
            'id_proyecto' => 'nullable|integer',
            'id_proveedor' => 'required|integer',
            'fecha' => 'required|date',
            'vigencia' => 'nullable|date',
            'id_iva' => 'nullable|integer',
            'id_moneda' => 'nullable|integer',
            'status' => 'nullable|integer|in:0,1,2,3',
            'observacion' => 'nullable|string|max:500',
            'detalles' => 'required|array|min:1',
            'detalles.*.id_producto' => 'required|integer',
            'detalles.*.cantidad' => 'required|numeric|min:0.01',
            'detalles.*.precio_unitario' => 'required|numeric|min:0',
            'detalles.*.id_unidad' => 'nullable|string|max:50',
            'detalles.*.name' => 'nullable|string|max:300',
        ]);
    }

    private function syncDetalles(Cotizacion $cot, array $detalles): void
    {
        foreach ($detalles as $line) {
            if (empty($line['id_producto'])) {
                continue;
            }
            $producto = Producto::find($line['id_producto']);
            $cantidad = (float) ($line['cantidad'] ?? 0);
            $precio = (float) ($line['precio_unitario'] ?? 0);
            CotizacionDetalle::create([
                'id_cotizacion' => $cot->id_cotizacion,
                'id_producto' => $line['id_producto'],
                'cantidad' => $cantidad,
                'precio_unitario' => $precio,
                'importe' => round($cantidad * $precio, 2),
                'id_unidad' => $line['id_unidad'] ?? $producto?->id_unidad,
                'name' => $line['name'] ?? $producto?->nombre,
                'observacion' => $line['observacion'] ?? null,
            ]);
        }
    }

    private function recalc(Cotizacion $cot): void
    {
        $cot->load('ivaRel');
        $subtotal = (float) $cot->detalles()->sum('importe');
        $ivaPct = (float) optional($cot->ivaRel)->iva;
        $iva = round($subtotal * ($ivaPct / 100), 2);
        $cot->update([
            'subtotal' => $subtotal,
            'iva' => $iva,
            'total' => $subtotal + $iva,
        ]);
    }
}
