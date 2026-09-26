<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Inventario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('inventario.view') || $request->user()->can('inventario.manage'), 403);

        $items = Inventario::query()
            ->with('producto:id_producto,clv_producto,nombre')
            ->when($request->search, function ($q, $s) {
                $q->whereHas('producto', fn ($p) => $p->where('nombre', 'like', "%{$s}%")->orWhere('clv_producto', 'like', "%{$s}%"));
            })
            ->orderByDesc('id_inventario')
            ->paginate(30);

        return response()->json(['data' => $items]);
    }
}
