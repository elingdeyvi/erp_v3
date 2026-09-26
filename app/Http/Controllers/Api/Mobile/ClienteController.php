<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('clientes.view') || $request->user()->can('clientes.manage'), 403);

        $items = Cliente::query()
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('rfc', 'like', "%{$s}%"))
            ->orderBy('name')
            ->paginate(30);

        return response()->json(['data' => $items]);
    }
}
