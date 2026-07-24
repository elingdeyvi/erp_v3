<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Configuracion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ConfiguracionController extends Controller
{
    public function index(): Response
    {
        $configs = Configuracion::query()->orderByDesc('id_configuracion')->paginate(15);

        return Inertia::render('Admin/Configuracion/Index', compact('configs'));
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Configuracion/Form', ['config' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'clave_config' => 'required|string|max:500',
            'descripcion' => 'nullable|string',
            'valor' => 'required|string',
            'tipo_config' => 'required|string|max:500',
            'estatus' => 'required|string|max:8',
        ]);

        $data['registrado'] = now();
        Configuracion::create($data);

        return redirect()->route('admin.configuracion.index')->with('success', 'Configuración creada.');
    }

    public function edit(Configuracion $configuracion): Response
    {
        return Inertia::render('Admin/Configuracion/Form', ['config' => $configuracion]);
    }

    public function update(Request $request, Configuracion $configuracion): RedirectResponse
    {
        $data = $request->validate([
            'clave_config' => 'required|string|max:500',
            'descripcion' => 'nullable|string',
            'valor' => 'required|string',
            'tipo_config' => 'required|string|max:500',
            'estatus' => 'required|string|max:8',
        ]);

        $configuracion->update($data);

        return redirect()->route('admin.configuracion.index')->with('success', 'Configuración actualizada.');
    }

    public function destroy(Configuracion $configuracion): RedirectResponse
    {
        $configuracion->delete();

        return redirect()->route('admin.configuracion.index')->with('success', 'Configuración eliminada.');
    }
}
