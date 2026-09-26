<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('productos.view') || $request->user()->can('productos.manage'), 403);

        $items = Producto::query()
            ->when($request->search, fn ($q, $s) => $q->where('nombre', 'like', "%{$s}%")->orWhere('clv_producto', 'like', "%{$s}%"))
            ->orderBy('nombre')
            ->paginate(30);

        return response()->json(['data' => $items]);
    }
}
