<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Proveedor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('proveedores.view') || $request->user()->can('proveedores.manage') || $request->user()->can('proveedores.*'), 403);

        $items = Proveedor::query()
            ->when($request->search, fn ($q, $s) => $q->where('razon_social', 'like', "%{$s}%")->orWhere('alias', 'like', "%{$s}%")->orWhere('RFC', 'like', "%{$s}%"))
            ->orderBy('razon_social')
            ->paginate(30);

        return response()->json(['data' => $items]);
    }

    public function show(Request $request, Proveedor $proveedor): JsonResponse
    {
        abort_unless($request->user()->can('proveedores.view') || $request->user()->can('proveedores.manage') || $request->user()->can('proveedores.*'), 403);
        $proveedor->load('moneda');

        return response()->json(['data' => $proveedor]);
    }
}
