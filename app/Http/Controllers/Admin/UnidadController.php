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
    public function index(): Response
    {
        return Inertia::render('Admin/Unidades/Index', [
            'unidades' => Unidad::query()->orderBy('unidad')->paginate(20),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Unidades/Form', ['unidad' => null]);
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

    public function edit(Unidad $unidad): Response
    {
        return Inertia::render('Admin/Unidades/Form', compact('unidad'));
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
