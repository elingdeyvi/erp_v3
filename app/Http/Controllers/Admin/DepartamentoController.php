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
    public function index(Request $request): Response
    {
        $openModal = $request->boolean('create') || $request->filled('edit');
        $departamento = null;
        if ($request->filled('edit')) {
            $departamento = Departamento::query()->findOrFail($request->integer('edit'));
        }

        return Inertia::render('Admin/Departamentos/Index', [
            'departamentos' => Departamento::query()->orderBy('departamento')->paginate(20),
            'openModal' => $openModal,
            'departamento' => $departamento,
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.departamentos.index', ['create' => 1]);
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

    public function edit(Departamento $departamento): RedirectResponse
    {
        return redirect()->route('admin.departamentos.index', ['edit' => $departamento->id_departamento]);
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
