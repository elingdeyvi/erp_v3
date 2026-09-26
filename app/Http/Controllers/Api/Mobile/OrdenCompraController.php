<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\DetalleRequisicion;
use App\Models\OrdenCompra;
use App\Models\Requisicion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrdenCompraController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', OrdenCompra::class);

        $items = OrdenCompra::query()
            ->with('proveedor:id_proveedor,razon_social')
            ->when($request->search, fn ($q, $s) => $q->where('folio', 'like', "%{$s}%"))
            ->orderByDesc('id_orden_compra')
            ->paginate(20);

        return response()->json(['data' => $items]);
    }

    public function show(OrdenCompra $ordenCompra): JsonResponse
    {
        $this->authorize('view', $ordenCompra);
        $ordenCompra->load(['proveedor', 'detalles.producto', 'detalles.unidad']);
        $user = request()->user();

        return response()->json([
            'data' => $ordenCompra,
            'meta' => [
                'can' => [
                    'cancelar' => $user->can('cancelar', $ordenCompra),
                    'firmarSolicita' => $user->can('firmarSolicita', $ordenCompra),
                    'firmarAutoriza' => $user->can('firmarAutoriza', $ordenCompra),
                    'firmarGeneral' => $user->can('firmarGeneral', $ordenCompra),
                ],
            ],
        ]);
    }

    public function cancelar(Request $request, OrdenCompra $ordenCompra): JsonResponse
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
                    ]);
                }
            }
        });

        return response()->json(['message' => 'Orden cancelada.', 'data' => $ordenCompra->fresh()]);
    }

    public function firmarSolicita(Request $request, OrdenCompra $ordenCompra): JsonResponse
    {
        $this->authorize('firmarSolicita', $ordenCompra);
        $ordenCompra->update([
            'firma_solicita' => $this->firmaMarker($request),
            'id_usuario_solicita' => $request->user()->id,
        ]);

        return response()->json(['message' => 'Firma de solicitud registrada.', 'data' => $ordenCompra->fresh()]);
    }

    public function firmarAutoriza(Request $request, OrdenCompra $ordenCompra): JsonResponse
    {
        $this->authorize('firmarAutoriza', $ordenCompra);
        $ordenCompra->update(['firma_autoriza' => $this->firmaMarker($request)]);

        return response()->json(['message' => 'Firma de autorización registrada.', 'data' => $ordenCompra->fresh()]);
    }

    public function firmarGeneral(Request $request, OrdenCompra $ordenCompra): JsonResponse
    {
        $this->authorize('firmarGeneral', $ordenCompra);
        $ordenCompra->update([
            'firma_general' => $this->firmaMarker($request),
            'id_usuario_general' => $request->user()->id,
        ]);

        return response()->json(['message' => 'Firma general registrada.', 'data' => $ordenCompra->fresh()]);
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
}
