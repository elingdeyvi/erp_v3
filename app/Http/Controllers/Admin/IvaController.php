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
    public function index(): Response
    {
        $ivas = Iva::query()->orderByDesc('id_iva')->paginate(15);

        return Inertia::render('Admin/Ivas/Index', compact('ivas'));
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Ivas/Form', ['iva' => null]);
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

    public function edit(Iva $iva): Response
    {
        return Inertia::render('Admin/Ivas/Form', compact('iva'));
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
