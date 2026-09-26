<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Moneda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MonedaController extends Controller
{
    public function index(Request $request): Response
    {
        $openModal = $request->boolean('create') || $request->filled('edit');
        $moneda = null;
        if ($request->filled('edit')) {
            $moneda = Moneda::query()->findOrFail($request->integer('edit'));
        }

        return Inertia::render('Admin/Monedas/Index', [
            'monedas' => Moneda::query()->orderByDesc('id_moneda')->paginate(15),
            'openModal' => $openModal,
            'moneda' => $moneda,
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.monedas.index', ['create' => 1]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tipo_moneda' => 'required|string|max:100',
            'nomenglatura' => 'required|string|max:10',
            'status' => 'required|integer',
        ]);

        Moneda::create($data);

        return redirect()->route('admin.monedas.index')->with('success', 'Moneda creada.');
    }

    public function edit(Moneda $moneda): RedirectResponse
    {
        return redirect()->route('admin.monedas.index', ['edit' => $moneda->id_moneda]);
    }

    public function update(Request $request, Moneda $moneda): RedirectResponse
    {
        $data = $request->validate([
            'tipo_moneda' => 'required|string|max:100',
            'nomenglatura' => 'required|string|max:10',
            'status' => 'required|integer',
        ]);

        $moneda->update($data);

        return redirect()->route('admin.monedas.index')->with('success', 'Moneda actualizada.');
    }

    public function destroy(Moneda $moneda): RedirectResponse
    {
        $moneda->delete();

        return redirect()->route('admin.monedas.index')->with('success', 'Moneda eliminada.');
    }
}
