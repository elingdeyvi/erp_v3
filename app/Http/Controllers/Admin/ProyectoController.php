<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CentroCosto;
use App\Models\Cliente;
use App\Models\Proyecto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProyectoController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($request->user()->can('proyectos.view') || $request->user()->can('proyectos.manage'), 403);

        $editing = null;
        if ($request->filled('edit')) {
            $editing = Proyecto::query()->findOrFail($request->integer('edit'));
            abort_unless($request->user()->can('proyectos.manage'), 403);
        } elseif ($request->boolean('create')) {
            abort_unless($request->user()->can('proyectos.manage'), 403);
        }

        $proyectos = Proyecto::query()
            ->with(['cliente:id_cliente,name', 'centroCosto:id_cc,centro_costo'])
            ->when($request->search, function ($q, $s) {
                $q->where(function ($inner) use ($s) {
                    $inner->where('nombre', 'like', "%{$s}%")
                        ->orWhere('clave', 'like', "%{$s}%");
                });
            })
            ->orderByDesc('id_proyecto')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/Proyectos/Index', [
            'proyectos' => $proyectos,
            'openModal' => $request->boolean('create') || (bool) $editing,
            'proyecto' => $editing,
            'clientes' => Cliente::query()->orderBy('name')->get(['id_cliente', 'name']),
            'centros' => CentroCosto::query()->where('status', 1)->orderBy('centro_costo')->get(['id_cc', 'centro_costo', 'clave']),
            'canManage' => $request->user()->can('proyectos.manage'),
        ]);
    }

    public function create(): RedirectResponse
    {
        abort_unless(request()->user()->can('proyectos.manage'), 403);

        return redirect()->route('admin.proyectos.index', ['create' => 1]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->can('proyectos.manage'), 403);
        $data = $this->validated($request);
        $data['id_usuario'] = $request->user()->id;
        $data['status'] = $data['status'] ?? 1;
        $data['avance_pct'] = $data['avance_pct'] ?? 0;

        Proyecto::create($data);

        return redirect()->route('admin.proyectos.index')->with('success', 'Proyecto creado.');
    }

    public function edit(Proyecto $proyecto): RedirectResponse
    {
        abort_unless(request()->user()->can('proyectos.manage'), 403);

        return redirect()->route('admin.proyectos.index', ['edit' => $proyecto->id_proyecto]);
    }

    public function update(Request $request, Proyecto $proyecto): RedirectResponse
    {
        abort_unless($request->user()->can('proyectos.manage'), 403);
        $proyecto->update($this->validated($request, $proyecto));

        return redirect()->route('admin.proyectos.index')->with('success', 'Proyecto actualizado.');
    }

    public function destroy(Request $request, Proyecto $proyecto): RedirectResponse
    {
        abort_unless($request->user()->can('proyectos.manage'), 403);
        $proyecto->delete();

        return redirect()->route('admin.proyectos.index')->with('success', 'Proyecto eliminado.');
    }

    private function validated(Request $request, ?Proyecto $proyecto = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:300'],
            'clave' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('proyectos', 'clave')->ignore($proyecto?->id_proyecto, 'id_proyecto'),
            ],
            'id_cliente' => ['nullable', 'integer'],
            'id_cc' => ['nullable', 'integer'],
            'fecha_inicio' => ['nullable', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
            'avance_pct' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'ubicacion' => ['nullable', 'string', 'max:400'],
            'descripcion' => ['nullable', 'string'],
            'status' => ['nullable', 'integer', 'in:0,1'],
        ]);
    }
}
