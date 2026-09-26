<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Requisicion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RequisicionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Requisicion::class);

        $items = Requisicion::query()
            ->when($request->search, fn ($q, $s) => $q->where('folio', 'like', "%{$s}%")->orWhere('concepto', 'like', "%{$s}%"))
            ->orderByDesc('id_requisicion')
            ->paginate(20);

        return response()->json(['data' => $items]);
    }

    public function show(Requisicion $requisicion): JsonResponse
    {
        $this->authorize('view', $requisicion);
        $requisicion->load(['detalles.producto', 'detalles.unidad', 'usuario']);
        $user = request()->user();

        return response()->json([
            'data' => $requisicion,
            'meta' => [
                'can' => [
                    'cancelar' => $user->can('cancelar', $requisicion),
                    'enviarCompra' => $user->can('enviarCompra', $requisicion),
                    'autorizarProduccion' => $user->can('autorizarProduccion', $requisicion),
                    'firmarSolicita' => $user->can('firmarSolicita', $requisicion),
                ],
            ],
        ]);
    }

    public function cancelar(Requisicion $requisicion): JsonResponse
    {
        $this->authorize('cancelar', $requisicion);
        $requisicion->update(['status' => 0]);

        return response()->json(['message' => 'Requisición cancelada.', 'data' => $requisicion->fresh()]);
    }

    public function enviarCompra(Requisicion $requisicion): JsonResponse
    {
        $this->authorize('enviarCompra', $requisicion);
        $requisicion->update(['enviar_compra' => 'SI']);

        return response()->json(['message' => 'Enviada a compras.', 'data' => $requisicion->fresh()]);
    }

    public function autorizarProduccion(Requisicion $requisicion): JsonResponse
    {
        $this->authorize('autorizarProduccion', $requisicion);
        $requisicion->update(['autoriza_produccion' => 'SI']);

        return response()->json(['message' => 'Producción autorizada.', 'data' => $requisicion->fresh()]);
    }

    public function firmarSolicita(Request $request, Requisicion $requisicion): JsonResponse
    {
        $this->authorize('firmarSolicita', $requisicion);
        $requisicion->update([
            'firma_solicita' => 'firma_'.$request->user()->id.'_'.now()->format('YmdHis').'.png',
        ]);

        return response()->json(['message' => 'Firma registrada.', 'data' => $requisicion->fresh()]);
    }
}
