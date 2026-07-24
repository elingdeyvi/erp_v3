<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CentroCosto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CentroCostoController extends Controller
{
    public function index(): Response
    {
        $centros = CentroCosto::query()->orderByDesc('id_cc')->paginate(15);

        return Inertia::render('Admin/CentroCostos/Index', compact('centros'));
    }

    public function create(): Response
    {
        return Inertia::render('Admin/CentroCostos/Form', ['centro' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'centro_costo' => 'required|string|max:200',
            'clave' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'status' => 'required|integer',
        ]);

        CentroCosto::create($data);

        return redirect()->route('admin.centro-costos.index')->with('success', 'Centro de costo creado.');
    }

    public function edit(CentroCosto $centroCosto): Response
    {
        return Inertia::render('Admin/CentroCostos/Form', ['centro' => $centroCosto]);
    }

    public function update(Request $request, CentroCosto $centroCosto): RedirectResponse
    {
        $data = $request->validate([
            'centro_costo' => 'required|string|max:200',
            'clave' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'status' => 'required|integer',
        ]);

        $centroCosto->update($data);

        return redirect()->route('admin.centro-costos.index')->with('success', 'Centro de costo actualizado.');
    }

    public function destroy(CentroCosto $centroCosto): RedirectResponse
    {
        $centroCosto->delete();

        return redirect()->route('admin.centro-costos.index')->with('success', 'Centro de costo eliminado.');
    }
}
