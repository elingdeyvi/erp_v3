<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Iva;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class IvaController extends Controller
{
    public function index(Request $request): Response
    {
        $openModal = $request->boolean('create') || $request->filled('edit');
        $iva = null;
        if ($request->filled('edit')) {
            $iva = Iva::query()->findOrFail($request->integer('edit'));
        }

        return Inertia::render('Admin/Ivas/Index', [
            'ivas' => Iva::query()->orderByDesc('id_iva')->paginate(15),
            'openModal' => $openModal,
            'iva' => $iva,
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.ivas.index', ['create' => 1]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'iva' => 'required|integer|min:0|max:100',
            'status' => 'required|integer',
        ]);

        Iva::create($data);

        return redirect()->route('admin.ivas.index')->with('success', 'IVA creado.');
    }

    public function edit(Iva $iva): RedirectResponse
    {
        return redirect()->route('admin.ivas.index', ['edit' => $iva->id_iva]);
    }

    public function update(Request $request, Iva $iva): RedirectResponse
    {
        $data = $request->validate([
            'iva' => 'required|integer|min:0|max:100',
            'status' => 'required|integer',
        ]);

        $iva->update($data);

        return redirect()->route('admin.ivas.index')->with('success', 'IVA actualizado.');
    }

    public function destroy(Iva $iva): RedirectResponse
    {
        $iva->delete();

        return redirect()->route('admin.ivas.index')->with('success', 'IVA eliminado.');
    }
}
