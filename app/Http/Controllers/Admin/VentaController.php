<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\DetalleVenta;
use App\Models\Producto;
use App\Models\Unidad;
use App\Models\Venta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class VentaController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Venta::class);

        $ventas = Venta::query()
            ->with('cliente')
            ->when($request->search, fn ($q, $s) => $q->where('folio', 'like', "%{$s}%")->orWhere('oc', 'like', "%{$s}%"))
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $editingVenta = null;
        if ($request->filled('edit')) {
            $editingVenta = Venta::query()->with('detalles')->findOrFail($request->integer('edit'));
            $this->authorize('update', $editingVenta);
        } elseif ($request->boolean('create')) {
            $this->authorize('create', Venta::class);
        }

        return Inertia::render('Admin/Ventas/Index', [
            'ventas' => $ventas,
            'openModal' => $request->boolean('create') || (bool) $editingVenta,
            ...$this->formData($editingVenta),
        ]);
    }

    public function create(): RedirectResponse
    {
        $this->authorize('create', Venta::class);

        return redirect()->route('admin.ventas.index', ['create' => 1]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Venta::class);
        $data = $this->validatedHeader($request);

        DB::transaction(function () use ($request, $data) {
            $header = collect($data)->except('detalles')->all();
            $header['registrado'] = now();
            $header['modificado'] = now();
            $header['id_user_creador'] = $request->user()->id;
            $header['status'] = $header['status'] ?? 1;
            $venta = Venta::create($header);
            $this->syncDetalles($venta, $request->input('detalles', []));
        });

        return redirect()->route('admin.ventas.index')->with('success', 'Requerimiento de venta creado.');
    }

    public function show(Venta $venta): Response
    {
        $this->authorize('view', $venta);
        $venta->load(['cliente', 'detalles.producto', 'detalles.unidad']);

        return Inertia::render('Admin/Ventas/Show', [
            'venta' => $venta,
            'canUpdate' => request()->user()->can('update', $venta),
            'canDelete' => request()->user()->can('delete', $venta),
            'canEnviarProduccion' => request()->user()->can('enviarProduccion', $venta),
            'canEnviarAlmacen' => request()->user()->can('enviarAlmacen', $venta),
            'canEnviarLaboratorio' => request()->user()->can('enviarLaboratorio', $venta),
            'canEnviarLogistica' => request()->user()->can('enviarLogistica', $venta),
            'canEnviarContabilidad' => request()->user()->can('enviarContabilidad', $venta),
            'canFinalizar' => request()->user()->can('finalizar', $venta),
        ]);
    }

    public function edit(Venta $venta): RedirectResponse
    {
        $this->authorize('update', $venta);

        return redirect()->route('admin.ventas.index', ['edit' => $venta->id]);
    }

    public function update(Request $request, Venta $venta): RedirectResponse
    {
        $this->authorize('update', $venta);
        $data = $this->validatedHeader($request);

        DB::transaction(function () use ($request, $venta, $data) {
            $header = collect($data)->except('detalles')->all();
            $header['modificado'] = now();
            $header['id_user_modificador'] = $request->user()->id;
            $venta->update($header);
            $venta->detalles()->delete();
            $this->syncDetalles($venta, $request->input('detalles', []));
        });

        return redirect()->route('admin.ventas.show', $venta)->with('success', 'Venta actualizada.');
    }

    public function destroy(Venta $venta): RedirectResponse
    {
        $this->authorize('delete', $venta);
        DB::transaction(function () use ($venta) {
            $venta->detalles()->delete();
            $venta->delete();
        });

        return redirect()->route('admin.ventas.index')->with('success', 'Venta eliminada.');
    }

    public function enviarProduccion(Venta $venta): RedirectResponse
    {
        $this->authorize('enviarProduccion', $venta);
        $venta->update(['enviar_produccion' => 'SI']);

        return back()->with('success', 'Enviado a producción.');
    }

    public function enviarAlmacen(Venta $venta): RedirectResponse
    {
        $this->authorize('enviarAlmacen', $venta);
        $venta->update(['enviar_almacen' => 'SI']);

        return back()->with('success', 'Enviado a almacén.');
    }

    public function enviarLaboratorio(Venta $venta): RedirectResponse
    {
        $this->authorize('enviarLaboratorio', $venta);
        $venta->update(['enviar_laboratorio' => 'SI']);

        return back()->with('success', 'Enviado a laboratorio.');
    }

    public function enviarLogistica(Venta $venta): RedirectResponse
    {
        $this->authorize('enviarLogistica', $venta);
        $venta->update(['enviar_logistica' => 'SI']);

        return back()->with('success', 'Enviado a logística.');
    }

    public function enviarContabilidad(Venta $venta): RedirectResponse
    {
        $this->authorize('enviarContabilidad', $venta);
        $venta->update(['enviar_contabilidad' => 'SI']);

        return back()->with('success', 'Enviado a contabilidad.');
    }

    public function finalizar(Venta $venta): RedirectResponse
    {
        $this->authorize('finalizar', $venta);
        $venta->update(['finalizado' => 'SI']);

        return back()->with('success', 'Requerimiento finalizado.');
    }

    private function formData(?Venta $venta): array
    {
        return [
            'venta' => $venta,
            'clientes' => Cliente::query()->orderBy('name')->get(['id_cliente', 'name']),
            'proyectos' => \App\Models\Proyecto::query()->where('status', 1)->orderBy('nombre')->get(['id_proyecto', 'nombre', 'clave']),
            'productos' => Producto::query()->where('status', 1)->orderBy('nombre')->get(['id_producto', 'clv_producto', 'nombre', 'id_unidad']),
            'unidades' => Unidad::query()->where('status', 1)->orderBy('unidad')->get(['id_unidad', 'unidad']),
        ];
    }

    private function validatedHeader(Request $request): array
    {
        return $request->validate([
            'fecha' => 'required|date',
            'descripcion' => 'nullable|string',
            'id_cliente' => 'required|integer',
            'id_proyecto' => 'nullable|integer',
            'observaciones' => 'nullable|string|max:500',
            'oc' => 'nullable|string|max:100',
            'folio' => 'nullable|string|max:500',
            'status' => 'nullable|integer',
            'detalles' => 'nullable|array',
            'detalles.*.id_producto' => 'nullable|integer',
            'detalles.*.cantidad' => 'nullable|numeric',
            'detalles.*.id_unidad' => 'nullable|integer',
        ]);
    }

    private function syncDetalles(Venta $venta, array $detalles): void
    {
        foreach ($detalles as $line) {
            if (empty($line['id_producto']) && empty($line['cantidad'])) {
                continue;
            }
            $producto = Producto::find($line['id_producto'] ?? null);
            $unidad = Unidad::find($line['id_unidad'] ?? $producto?->id_unidad);
            DetalleVenta::create([
                'id_venta' => $venta->id,
                'id_producto' => $producto?->id_producto,
                'clv_producto' => $producto?->clv_producto,
                'name_producto' => $producto?->nombre,
                'cantidad' => $line['cantidad'] ?? 0,
                'id_unidad' => $unidad?->id_unidad,
                'name_unidad' => $unidad?->unidad,
            ]);
        }
    }
}
