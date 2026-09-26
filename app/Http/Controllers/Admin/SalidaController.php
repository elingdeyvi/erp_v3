<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetalleSalida;
use App\Models\Inventario;
use App\Models\Producto;
use App\Models\Proyecto;
use App\Models\Salida;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class SalidaController extends Controller
{
    public function index(Request $request): Response
    {
        $openModal = $request->boolean('create');
        if ($openModal) {
            abort_unless($request->user()->can('salidas.manage'), 403);
        }

        return Inertia::render('Admin/Salidas/Index', [
            'salidas' => Salida::query()->with('usuario')->orderByDesc('id_salida')->paginate(15),
            'canManage' => $request->user()->can('salidas.manage'),
            'openModal' => $openModal,
            'productos' => Producto::query()->where('status', 1)->orderBy('nombre')->get(),
            'proyectos' => Proyecto::query()->where('status', 1)->orderBy('nombre')->get(['id_proyecto', 'nombre', 'clave']),
        ]);
    }

    public function create(): RedirectResponse
    {
        abort_unless(request()->user()->can('salidas.manage'), 403);

        return redirect()->route('admin.salidas.index', ['create' => 1]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->can('salidas.manage'), 403);

        $data = $request->validate([
            'fecha' => 'required|date',
            'id_proyecto' => 'nullable|integer',
            'envia' => 'nullable|string|max:300',
            'transporta' => 'nullable|string|max:300',
            'recibe' => 'nullable|string|max:300',
            'observacion' => 'nullable|string|max:500',
            'detalles' => 'nullable|array',
            'detalles.*.id_producto' => 'required|integer',
            'detalles.*.cantidad' => 'required|numeric|min:0.01',
        ]);

        DB::transaction(function () use ($request, $data) {
            foreach ($data['detalles'] ?? [] as $line) {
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

            foreach ($data['detalles'] ?? [] as $line) {
                DetalleSalida::create([
                    'id_salida' => $salida->id_salida,
                    'id_producto' => $line['id_producto'],
                    'cantidad' => $line['cantidad'],
                ]);

                $inv = Inventario::query()->where('id_producto', $line['id_producto'])->first();
                $nuevo = max(0, (float) $inv->cantidad - (float) $line['cantidad']);
                $inv->update(['cantidad' => $nuevo]);
            }
        });

        return redirect()->route('admin.salidas.index')->with('success', 'Salida registrada.');
    }

    public function show(Salida $salida): Response
    {
        $salida->load(['usuario', 'detalles.producto']);

        return Inertia::render('Admin/Salidas/Show', [
            'salida' => $salida,
            'canManage' => request()->user()->can('salidas.manage'),
        ]);
    }

    public function destroy(Request $request, Salida $salida): RedirectResponse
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

        return redirect()->route('admin.salidas.index')->with('success', 'Salida eliminada y stock revertido.');
    }
}
