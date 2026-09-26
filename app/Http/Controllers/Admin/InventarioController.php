<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InventarioController extends Controller
{
    public function index(Request $request): Response
    {
        $openModal = $request->filled('edit');
        $item = null;
        if ($openModal) {
            abort_unless($request->user()->can('inventario.manage'), 403);
            $item = Inventario::query()->with('producto.unidad')->findOrFail($request->integer('edit'));
        }

        $inventario = Inventario::query()
            ->with('producto.unidad')
            ->when($request->search, function ($q, $s) {
                $q->whereHas('producto', fn ($pq) => $pq->where('nombre', 'like', "%{$s}%")->orWhere('clv_producto', 'like', "%{$s}%"));
            })
            ->orderByDesc('id_inventario')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Inventario/Index', [
            'inventario' => $inventario,
            'canManage' => $request->user()->can('inventario.manage'),
            'openModal' => $openModal,
            'item' => $item,
        ]);
    }

    public function edit(Inventario $inventario): RedirectResponse
    {
        abort_unless(request()->user()->can('inventario.manage'), 403);

        return redirect()->route('admin.inventario.index', ['edit' => $inventario->id_inventario]);
    }

    public function update(Request $request, Inventario $inventario): RedirectResponse
    {
        abort_unless($request->user()->can('inventario.manage'), 403);

        $data = $request->validate([
            'cantidad' => 'required|numeric|min:0',
            'ubicacion' => 'nullable|string|max:200',
            'status' => 'required|integer',
        ]);

        $inventario->update($data);

        return redirect()->route('admin.inventario.index')->with('success', 'Inventario actualizado.');
    }
}
