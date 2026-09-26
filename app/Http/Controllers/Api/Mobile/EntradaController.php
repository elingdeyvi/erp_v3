<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\DetalleEntrada;
use App\Models\Entrada;
use App\Models\Inventario;
use App\Models\Moneda;
use App\Models\Producto;
use App\Models\Proveedor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EntradaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('entradas.view') || $request->user()->can('entradas.manage'), 403);

        $items = Entrada::query()
            ->with('usuario:id,name')
            ->when($request->search, fn ($q, $s) => $q->where('folio_doc', 'like', "%{$s}%")->orWhere('orden_compra', 'like', "%{$s}%"))
            ->orderByDesc('id_entrada')
            ->paginate(20);

        return response()->json(['data' => $items]);
    }

    public function show(Request $request, Entrada $entrada): JsonResponse
    {
        abort_unless($request->user()->can('entradas.view') || $request->user()->can('entradas.manage'), 403);
        $entrada->load(['usuario', 'moneda', 'detalles.producto', 'detalles.proveedor']);

        return response()->json([
            'data' => $entrada,
            'meta' => [
                'can' => [
                    'manage' => $request->user()->can('entradas.manage'),
                ],
            ],
        ]);
    }

    public function formMeta(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('entradas.manage'), 403);

        return response()->json([
            'data' => [
                'productos' => Producto::query()->where('status', 1)->orderBy('nombre')->get(['id_producto', 'clv_producto', 'nombre']),
                'proveedores' => Proveedor::query()->where('status', 1)->orderBy('razon_social')->get(['id_proveedor', 'razon_social']),
                'monedas' => Moneda::query()->where('status', 1)->get(['id_moneda', 'nomenglatura', 'nombre']),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('entradas.manage'), 403);

        $data = $request->validate([
            'fecha' => 'required|date',
            'orden_compra' => 'nullable|string|max:150',
            'tipo_documento' => 'nullable|string|max:100',
            'folio_doc' => 'nullable|string|max:300',
            'id_moneda' => 'nullable|integer',
            'observaciones' => 'nullable|string|max:500',
            'recibe' => 'nullable|string|max:300',
            'transporta' => 'nullable|string|max:300',
            'envia' => 'nullable|string|max:300',
            'detalles' => 'required|array|min:1',
            'detalles.*.id_producto' => 'required|integer',
            'detalles.*.cantidad' => 'required|numeric|min:0.01',
            'detalles.*.id_proveedor' => 'nullable|integer',
        ]);

        $entrada = DB::transaction(function () use ($request, $data) {
            $entrada = Entrada::create([
                ...collect($data)->except('detalles')->all(),
                'id_usuario' => $request->user()->id,
                'status' => 1,
            ]);

            foreach ($data['detalles'] as $line) {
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

            return $entrada->load(['detalles.producto', 'usuario']);
        });

        return response()->json([
            'message' => 'Entrada registrada.',
            'data' => $entrada,
        ], 201);
    }

    public function destroy(Request $request, Entrada $entrada): JsonResponse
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

        return response()->json(['message' => 'Entrada eliminada y stock revertido.']);
    }
}
