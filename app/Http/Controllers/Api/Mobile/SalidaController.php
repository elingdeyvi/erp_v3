<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\DetalleSalida;
use App\Models\Inventario;
use App\Models\Producto;
use App\Models\Salida;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SalidaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('salidas.view') || $request->user()->can('salidas.manage'), 403);

        $items = Salida::query()
            ->with('usuario:id,name')
            ->when($request->search, fn ($q, $s) => $q->where('observacion', 'like', "%{$s}%")->orWhere('recibe', 'like', "%{$s}%"))
            ->orderByDesc('id_salida')
            ->paginate(20);

        return response()->json(['data' => $items]);
    }

    public function show(Request $request, Salida $salida): JsonResponse
    {
        abort_unless($request->user()->can('salidas.view') || $request->user()->can('salidas.manage'), 403);
        $salida->load(['usuario', 'detalles.producto']);

        return response()->json([
            'data' => $salida,
            'meta' => [
                'can' => [
                    'manage' => $request->user()->can('salidas.manage'),
                ],
            ],
        ]);
    }

    public function formMeta(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('salidas.manage'), 403);

        $productos = Producto::query()
            ->where('status', 1)
            ->orderBy('nombre')
            ->get(['id_producto', 'clv_producto', 'nombre']);

        $stock = Inventario::query()
            ->whereIn('id_producto', $productos->pluck('id_producto'))
            ->get(['id_producto', 'cantidad'])
            ->keyBy('id_producto');

        return response()->json([
            'data' => [
                'productos' => $productos->map(fn ($p) => [
                    'id_producto' => $p->id_producto,
                    'clv_producto' => $p->clv_producto,
                    'nombre' => $p->nombre,
                    'stock' => (float) ($stock[$p->id_producto]->cantidad ?? 0),
                ]),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('salidas.manage'), 403);

        $data = $request->validate([
            'fecha' => 'required|date',
            'envia' => 'nullable|string|max:300',
            'transporta' => 'nullable|string|max:300',
            'recibe' => 'nullable|string|max:300',
            'observacion' => 'nullable|string|max:500',
            'detalles' => 'required|array|min:1',
            'detalles.*.id_producto' => 'required|integer',
            'detalles.*.cantidad' => 'required|numeric|min:0.01',
        ]);

        $salida = DB::transaction(function () use ($request, $data) {
            foreach ($data['detalles'] as $line) {
                $inv = Inventario::query()->firstOrCreate(
                    ['id_producto' => $line['id_producto']],
                    ['cantidad' => 0, 'ubicacion' => 'Almacén', 'status' => 1]
                );
                if ((float) $line['cantidad'] > (float) $inv->cantidad) {
                    throw ValidationException::withMessages([
                        'detalles' => "Stock insuficiente para el producto #{$line['id_producto']} (disponible: {$inv->cantidad}).",
                    ]);
                }
            }

            $salida = Salida::create([
                ...collect($data)->except('detalles')->all(),
                'id_usuario' => $request->user()->id,
                'status' => 1,
            ]);

            foreach ($data['detalles'] as $line) {
                DetalleSalida::create([
                    'id_salida' => $salida->id_salida,
                    'id_producto' => $line['id_producto'],
                    'cantidad' => $line['cantidad'],
                ]);

                $inv = Inventario::query()->where('id_producto', $line['id_producto'])->first();
                $nuevo = max(0, (float) $inv->cantidad - (float) $line['cantidad']);
                $inv->update(['cantidad' => $nuevo]);
            }

            return $salida->load(['detalles.producto', 'usuario']);
        });

        return response()->json([
            'message' => 'Salida registrada.',
            'data' => $salida,
        ], 201);
    }

    public function destroy(Request $request, Salida $salida): JsonResponse
    {
        abort_unless($request->user()->can('salidas.manage'), 403);

        DB::transaction(function () use ($salida) {
            $salida->load('detalles');
            foreach ($salida->detalles as $line) {
                $inv = Inventario::query()->firstOrCreate(
                    ['id_producto' => $line->id_producto],
                    ['cantidad' => 0, 'ubicacion' => 'Almacén', 'status' => 1]
                );
                $inv->increment('cantidad', (float) $line->cantidad);
            }
            $salida->detalles()->delete();
            $salida->delete();
        });

        return response()->json(['message' => 'Salida eliminada y stock revertido.']);
    }
}
