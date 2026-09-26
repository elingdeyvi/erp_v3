<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CentroCosto;
use App\Models\Departamento;
use App\Models\DetalleRequisicion;
use App\Models\Producto;
use App\Models\Requisicion;
use App\Models\Unidad;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class RequisicionController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Requisicion::class);

        $user = $request->user();
        $query = Requisicion::query()->with(['departamento', 'usuario']);

        if (! $user->superadmin && ! $user->hasAnyRole(['Admin', 'compras', 'direccion_general'])) {
            $query->where('id_departamento', $user->departamento_id);
        }

        $requisiciones = $query->orderByDesc('id_requisicion')->paginate(15)->withQueryString();

        $editingRequisicion = null;
        if ($request->filled('edit')) {
            $editingRequisicion = Requisicion::query()->with('detalles')->findOrFail($request->integer('edit'));
            $this->authorize('update', $editingRequisicion);
        } elseif ($request->boolean('create')) {
            $this->authorize('create', Requisicion::class);
        }

        return Inertia::render('Admin/Requisiciones/Index', [
            'requisiciones' => $requisiciones,
            'openModal' => $request->boolean('create') || (bool) $editingRequisicion,
            ...$this->formData($editingRequisicion),
        ]);
    }

    public function create(): RedirectResponse
    {
        $this->authorize('create', Requisicion::class);

        return redirect()->route('admin.requisiciones.index', ['create' => 1]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Requisicion::class);
        $data = $this->validatedHeader($request);

        DB::transaction(function () use ($request, $data) {
            $header = collect($data)->except('detalles')->all();
            $header['id_usuario'] = $request->user()->id;
            $header['registrado'] = now();
            $header['modificado'] = now();
            $header['status'] = $header['status'] ?? 1;
            $req = Requisicion::create($header);
            $this->syncDetalles($req, $request->input('detalles', []));
        });

        return redirect()->route('admin.requisiciones.index')->with('success', 'Requisición creada.');
    }

    public function show(Requisicion $requisicion): Response
    {
        $this->authorize('view', $requisicion);
        $requisicion->load(['departamento', 'centroCosto', 'detalles.productoRel', 'detalles.unidad', 'usuario']);

        return Inertia::render('Admin/Requisiciones/Show', [
            'requisicion' => $requisicion,
            'canUpdate' => request()->user()->can('update', $requisicion),
            'canDelete' => request()->user()->can('delete', $requisicion),
            'canCancelar' => request()->user()->can('cancelar', $requisicion),
            'canEnviarCompra' => request()->user()->can('enviarCompra', $requisicion),
            'canAutorizarProduccion' => request()->user()->can('autorizarProduccion', $requisicion),
            'canFirmarSolicita' => request()->user()->can('firmarSolicita', $requisicion),
        ]);
    }

    public function edit(Requisicion $requisicion): RedirectResponse
    {
        $this->authorize('update', $requisicion);

        return redirect()->route('admin.requisiciones.index', ['edit' => $requisicion->id_requisicion]);
    }

    public function update(Request $request, Requisicion $requisicion): RedirectResponse
    {
        $this->authorize('update', $requisicion);
        $data = $this->validatedHeader($request);

        DB::transaction(function () use ($request, $requisicion, $data) {
            $header = collect($data)->except('detalles')->all();
            $header['modificado'] = now();
            $requisicion->update($header);
            $requisicion->detalles()->delete();
            $this->syncDetalles($requisicion, $request->input('detalles', []));
        });

        return redirect()->route('admin.requisiciones.show', $requisicion)->with('success', 'Requisición actualizada.');
    }

    public function destroy(Requisicion $requisicion): RedirectResponse
    {
        $this->authorize('delete', $requisicion);
        DB::transaction(function () use ($requisicion) {
            $requisicion->detalles()->delete();
            $requisicion->delete();
        });

        return redirect()->route('admin.requisiciones.index')->with('success', 'Requisición eliminada.');
    }

    public function cancelar(Requisicion $requisicion): RedirectResponse
    {
        $this->authorize('cancelar', $requisicion);
        $requisicion->update(['status' => 0]);

        return redirect()->route('admin.requisiciones.show', $requisicion)->with('success', 'Requisición cancelada.');
    }

    public function enviarCompra(Requisicion $requisicion): RedirectResponse
    {
        $this->authorize('enviarCompra', $requisicion);
        $requisicion->update(['enviar_compra' => 'SI', 'status' => 2]);

        return back()->with('success', 'Requisición enviada a compras.');
    }

    public function autorizarProduccion(Requisicion $requisicion): RedirectResponse
    {
        $this->authorize('autorizarProduccion', $requisicion);
        $requisicion->update(['autoriza_produccion' => 'SI']);

        return back()->with('success', 'Producción autorizada.');
    }

    public function firmarSolicita(Request $request, Requisicion $requisicion): RedirectResponse
    {
        $this->authorize('firmarSolicita', $requisicion);
        $requisicion->update([
            'firma_solicita' => 'firma_'.$request->user()->id.'_'.now()->format('YmdHis').'.png',
        ]);

        return back()->with('success', 'Firma de solicitud registrada.');
    }

    private function formData(?Requisicion $requisicion): array
    {
        return [
            'requisicion' => $requisicion,
            'departamentos' => Departamento::query()->where('status', 1)->orderBy('departamento')->get(),
            'centros' => CentroCosto::query()->where('status', 1)->orderBy('descripcion')->get(),
            'proyectos' => \App\Models\Proyecto::query()->where('status', 1)->orderBy('nombre')->get(['id_proyecto', 'nombre', 'clave']),
            'productos' => Producto::query()->where('status', 1)->orderBy('nombre')->get(['id_producto', 'nombre', 'id_unidad']),
            'unidades' => Unidad::query()->where('status', 1)->orderBy('unidad')->get(),
        ];
    }

    private function validatedHeader(Request $request): array
    {
        return $request->validate([
            'fecha' => 'required|date',
            'id_cc' => 'nullable|integer',
            'id_proyecto' => 'nullable|integer',
            'id_departamento' => 'required|integer',
            'comentarios' => 'nullable|string|max:400',
            'urgencia' => 'nullable|string|max:100',
            'status' => 'nullable|integer',
            'observacion' => 'nullable|string',
            'detalles' => 'nullable|array',
        ]);
    }

    private function syncDetalles(Requisicion $requisicion, array $detalles): void
    {
        foreach ($detalles as $line) {
            if (empty($line['id_producto']) && empty($line['producto'])) {
                continue;
            }
            $producto = Producto::find($line['id_producto'] ?? null);
            DetalleRequisicion::create([
                'id_requisicion' => $requisicion->id_requisicion,
                'id_producto' => $producto?->id_producto,
                'producto' => $line['producto'] ?? $producto?->nombre,
                'cantidad' => $line['cantidad'] ?? 0,
                'id_unidad' => $line['id_unidad'] ?? $producto?->id_unidad,
                'observacion' => $line['observacion'] ?? null,
            ]);
        }
    }
}
