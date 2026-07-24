<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetalleEntrada;
use App\Models\Entrada;
use App\Models\Inventario;
use App\Models\Moneda;
use App\Models\Producto;
use App\Models\Proveedor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class EntradaController extends Controller
{
    public function index(Request $request): Response
    {
        $entradas = Entrada::query()->with('usuario')->orderByDesc('id_entrada')->paginate(15);

        return Inertia::render('Admin/Entradas/Index', [
            'entradas' => $entradas,
            'canManage' => $request->user()->can('entradas.manage'),
        ]);
    }

    public function create(): Response
    {
        abort_unless(request()->user()->can('entradas.manage'), 403);

        return Inertia::render('Admin/Entradas/Form', [
            'entrada' => null,
            'productos' => Producto::query()->where('status', 1)->orderBy('nombre')->get(),
            'proveedores' => Proveedor::query()->where('status', 1)->orderBy('razon_social')->get(),
            'monedas' => Moneda::query()->where('status', 1)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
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
            'detalles' => 'nullable|array',
            'detalles.*.id_producto' => 'required|integer',
            'detalles.*.cantidad' => 'required|numeric|min:0.01',
            'detalles.*.id_proveedor' => 'nullable|integer',
        ]);

        DB::transaction(function () use ($request, $data) {
            $entrada = Entrada::create([
                ...collect($data)->except('detalles')->all(),
                'id_usuario' => $request->user()->id,
                'status' => 1,
            ]);

            foreach ($data['detalles'] ?? [] as $line) {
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
        });

        return redirect()->route('admin.entradas.index')->with('success', 'Entrada registrada.');
    }

    public function show(Entrada $entrada): Response
    {
        $entrada->load(['usuario', 'moneda', 'detalles.producto', 'detalles.proveedor']);

        return Inertia::render('Admin/Entradas/Show', [
            'entrada' => $entrada,
            'canManage' => request()->user()->can('entradas.manage'),
        ]);
    }

    public function destroy(Request $request, Entrada $entrada): RedirectResponse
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

        return redirect()->route('admin.entradas.index')->with('success', 'Entrada eliminada y stock revertido.');
    }
}
