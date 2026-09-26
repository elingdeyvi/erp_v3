<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Venta::class);

        $items = Venta::query()
            ->with('cliente:id_cliente,name')
            ->when($request->search, fn ($q, $s) => $q->where('folio', 'like', "%{$s}%")->orWhere('oc', 'like', "%{$s}%"))
            ->orderByDesc('id')
            ->paginate(20);

        return response()->json(['data' => $items]);
    }

    public function show(Venta $venta): JsonResponse
    {
        $this->authorize('view', $venta);
        $venta->load(['cliente', 'detalles.producto', 'detalles.unidad']);
        $user = request()->user();

        return response()->json([
            'data' => $venta,
            'meta' => [
                'can' => [
                    'enviarProduccion' => $user->can('enviarProduccion', $venta),
                    'enviarAlmacen' => $user->can('enviarAlmacen', $venta),
                    'enviarLaboratorio' => $user->can('enviarLaboratorio', $venta),
                    'enviarLogistica' => $user->can('enviarLogistica', $venta),
                    'enviarContabilidad' => $user->can('enviarContabilidad', $venta),
                    'finalizar' => $user->can('finalizar', $venta),
                ],
            ],
        ]);
    }

    public function enviarProduccion(Venta $venta): JsonResponse
    {
        $this->authorize('enviarProduccion', $venta);
        $venta->update(['enviar_produccion' => 'SI']);

        return response()->json(['message' => 'Enviado a producción.', 'data' => $venta->fresh()]);
    }

    public function enviarAlmacen(Venta $venta): JsonResponse
    {
        $this->authorize('enviarAlmacen', $venta);
        $venta->update(['enviar_almacen' => 'SI']);

        return response()->json(['message' => 'Enviado a almacén.', 'data' => $venta->fresh()]);
    }

    public function enviarLaboratorio(Venta $venta): JsonResponse
    {
        $this->authorize('enviarLaboratorio', $venta);
        $venta->update(['enviar_laboratorio' => 'SI']);

        return response()->json(['message' => 'Enviado a laboratorio.', 'data' => $venta->fresh()]);
    }

    public function enviarLogistica(Venta $venta): JsonResponse
    {
        $this->authorize('enviarLogistica', $venta);
        $venta->update(['enviar_logistica' => 'SI']);

        return response()->json(['message' => 'Enviado a logística.', 'data' => $venta->fresh()]);
    }

    public function enviarContabilidad(Venta $venta): JsonResponse
    {
        $this->authorize('enviarContabilidad', $venta);
        $venta->update(['enviar_contabilidad' => 'SI']);

        return response()->json(['message' => 'Enviado a contabilidad.', 'data' => $venta->fresh()]);
    }

    public function finalizar(Venta $venta): JsonResponse
    {
        $this->authorize('finalizar', $venta);
        $venta->update(['finalizado' => 'SI']);

        return response()->json(['message' => 'Requerimiento finalizado.', 'data' => $venta->fresh()]);
    }
}
