<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetalleEntrada;
use App\Models\Entrada;
use App\Models\Inventario;
use App\Models\Moneda;
use App\Models\OrdenCompra;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Proyecto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class EntradaController extends Controller
{
    public function index(Request $request): Response
    {
        $openModal = $request->boolean('create');
        if ($openModal) {
            abort_unless($request->user()->can('entradas.manage'), 403);
        }

        return Inertia::render('Admin/Entradas/Index', [
            'entradas' => Entrada::query()->with('usuario')->orderByDesc('id_entrada')->paginate(15),
            'canManage' => $request->user()->can('entradas.manage'),
            'openModal' => $openModal,
            'productos' => Producto::query()->where('status', 1)->orderBy('nombre')->get(),
            'proveedores' => Proveedor::query()->where('status', 1)->orderBy('razon_social')->get(),
            'monedas' => Moneda::query()->where('status', 1)->get(),
            'proyectos' => Proyecto::query()->where('status', 1)->orderBy('nombre')->get(['id_proyecto', 'nombre', 'clave']),
            'ordenes' => OrdenCompra::query()->where('status', 1)->orderByDesc('id_orden_compra')->limit(100)->get(['id_orden_compra', 'id_proveedor', 'total']),
        ]);
    }

    public function create(): RedirectResponse
    {
        abort_unless(request()->user()->can('entradas.manage'), 403);

        return redirect()->route('admin.entradas.index', ['create' => 1]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->can('entradas.manage'), 403);

        $data = $request->validate([
            'fecha' => 'required|date',
            'orden_compra' => 'nullable|string|max:150',
            'id_orden_compra' => 'nullable|integer',
            'id_proyecto' => 'nullable|integer',
            'tipo_documento' => 'nullable|string|max:100',
            'folio_doc' => 'nullable|string|max:300',
            'id_moneda' => 'nullable|integer',
            'observaciones' => 'nullable|string|max:500',
            'recibe' => 'nullable|string|max:300',
            'transporta' => 'nullable|string|max:300',
            'envia' => 'nullable|string|max:300',
            'detalles' => 'nullable|array',
            'detalles.*.id_producto' => 'required|integer',
            'detalles.*.cantidad' => 'required|numeric|min:0.01',
            'detalles.*.id_proveedor' => 'nullable|integer',
        ]);

        DB::transaction(function () use ($request, $data) {
            $validada = false;
            if (! empty($data['id_orden_compra'])) {
                $orden = OrdenCompra::query()->with('detalles')->findOrFail($data['id_orden_compra']);
                foreach ($data['detalles'] ?? [] as $line) {
                    $pedido = $orden->detalles->firstWhere('id_producto', (int) $line['id_producto']);
                    if (! $pedido) {
                        throw ValidationException::withMessages([
                            'detalles' => "El producto #{$line['id_producto']} no está en la OC #{$orden->id_orden_compra}.",
                        ]);
                    }
                    $yaRecibido = DetalleEntrada::query()
                        ->whereHas('entrada', fn ($q) => $q->where('id_orden_compra', $orden->id_orden_compra))
                        ->where('id_producto', $line['id_producto'])
                        ->sum('cantidad');
                    $nuevoTotal = (float) $yaRecibido + (float) $line['cantidad'];
                    if ($nuevoTotal > ((float) $pedido->cantidad) + 0.0001) {
                        throw ValidationException::withMessages([
                            'detalles' => "Cantidad excede lo pedido en OC para producto #{$line['id_producto']} (pedido: {$pedido->cantidad}, ya recibido: {$yaRecibido}).",
                        ]);
                    }
                }
                $validada = true;
                $data['orden_compra'] = $data['orden_compra'] ?: (string) $orden->id_orden_compra;
                if (empty($data['id_proyecto']) && $orden->id_proyecto) {
                    $data['id_proyecto'] = $orden->id_proyecto;
                }
            }

            $entrada = Entrada::create([
                ...collect($data)->except('detalles')->all(),
                'id_usuario' => $request->user()->id,
                'status' => 1,
                'validada_vs_oc' => $validada,
            ]);

            foreach ($data['detalles'] ?? [] as $line) {
                DetalleEntrada::create([
                    'id_entrada' => $entrada->id_entrada,
                    'id_producto' => $line['id_producto'],
                    'cantidad' => $line['cantidad'],
                    'id_proveedor' => $line['id_proveedor'] ?? null,
                ]);

                $inv = Inventario::query()->firstOrCreate(
                    ['id_producto' => $line['id_producto']],
                    ['cantidad' => 0, 'ubicacion' => 'Almacén', 'status' => 1]
                );
                $inv->increment('cantidad', (float) $line['cantidad']);
            }
        });

        return redirect()->route('admin.entradas.index')->with('success', 'Entrada registrada.');
    }

    public function show(Entrada $entrada): Response
    {
        $entrada->load(['usuario', 'moneda', 'detalles.producto', 'detalles.proveedor']);

        return Inertia::render('Admin/Entradas/Show', [
            'entrada' => $entrada,
            'canManage' => request()->user()->can('entradas.manage'),
        ]);
    }

    public function destroy(Request $request, Entrada $entrada): RedirectResponse
    {
        abort_unless($request->user()->can('entradas.manage'), 403);

        DB::transaction(function () use ($entrada) {
            $entrada->load('detalles');
            foreach ($entrada->detalles as $line) {
                $inv = Inventario::query()->where('id_producto', $line->id_producto)->first();
                if ($inv) {
                    $nuevo = max(0, (float) $inv->cantidad - (float) $line->cantidad);
                    $inv->update(['cantidad' => $nuevo]);
                }
            }
            $entrada->detalles()->delete();
            $entrada->delete();
        });

        return redirect()->route('admin.entradas.index')->with('success', 'Entrada eliminada y stock revertido.');
    }
}
