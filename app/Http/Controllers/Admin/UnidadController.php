<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Unidad;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UnidadController extends Controller
{
    public function index(Request $request): Response
    {
        $openModal = $request->boolean('create') || $request->filled('edit');
        $unidad = null;
        if ($request->filled('edit')) {
            $unidad = Unidad::query()->findOrFail($request->integer('edit'));
        }

        return Inertia::render('Admin/Unidades/Index', [
            'unidades' => Unidad::query()->orderBy('unidad')->paginate(20),
            'openModal' => $openModal,
            'unidad' => $unidad,
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.unidades.index', ['create' => 1]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'unidad' => 'required|string|max:200',
            'status' => 'nullable|integer',
        ]);
        Unidad::create($data);

        return redirect()->route('admin.unidades.index')->with('success', 'Unidad creada.');
    }

    public function edit(Unidad $unidad): RedirectResponse
    {
        return redirect()->route('admin.unidades.index', ['edit' => $unidad->id_unidad]);
    }

    public function update(Request $request, Unidad $unidad): RedirectResponse
    {
        $data = $request->validate([
            'unidad' => 'required|string|max:200',
            'status' => 'nullable|integer',
        ]);
        $unidad->update($data);

        return redirect()->route('admin.unidades.index')->with('success', 'Unidad actualizada.');
    }

    public function destroy(Unidad $unidad): RedirectResponse
    {
        $unidad->delete();

        return redirect()->route('admin.unidades.index')->with('success', 'Unidad eliminada.');
    }
}
