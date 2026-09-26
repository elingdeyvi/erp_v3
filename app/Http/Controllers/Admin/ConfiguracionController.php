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
    public function index(Request $request): Response
    {
        $openModal = $request->boolean('create') || $request->filled('edit');
        $config = null;
        if ($request->filled('edit')) {
            $config = Configuracion::query()->findOrFail($request->integer('edit'));
        }

        return Inertia::render('Admin/Configuracion/Index', [
            'configs' => Configuracion::query()->orderByDesc('id_configuracion')->paginate(15),
            'openModal' => $openModal,
            'config' => $config,
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.configuracion.index', ['create' => 1]);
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

    public function edit(Configuracion $configuracion): RedirectResponse
    {
        return redirect()->route('admin.configuracion.index', ['edit' => $configuracion->id_configuracion]);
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
