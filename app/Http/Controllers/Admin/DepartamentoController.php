<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Departamento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DepartamentoController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Departamentos/Index', [
            'departamentos' => Departamento::query()->orderBy('departamento')->paginate(20),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Departamentos/Form', ['departamento' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'departamento' => 'required|string|max:200',
            'jefe_departamento' => 'nullable|string|max:200',
            'status' => 'nullable|integer',
            'departamento_general' => 'nullable|string|max:255',
        ]);
        Departamento::create($data);

        return redirect()->route('admin.departamentos.index')->with('success', 'Departamento creado.');
    }

    public function edit(Departamento $departamento): Response
    {
        return Inertia::render('Admin/Departamentos/Form', compact('departamento'));
    }

    public function update(Request $request, Departamento $departamento): RedirectResponse
    {
        $data = $request->validate([
            'departamento' => 'required|string|max:200',
            'jefe_departamento' => 'nullable|string|max:200',
            'status' => 'nullable|integer',
            'departamento_general' => 'nullable|string|max:255',
        ]);
        $departamento->update($data);

        return redirect()->route('admin.departamentos.index')->with('success', 'Departamento actualizado.');
    }

    public function destroy(Departamento $departamento): RedirectResponse
    {
        $departamento->delete();

        return redirect()->route('admin.departamentos.index')->with('success', 'Departamento eliminado.');
    }
}
