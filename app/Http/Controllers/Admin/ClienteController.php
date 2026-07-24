<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ClienteController extends Controller
{
    public function index(Request $request): Response
    {
        $clientes = Cliente::query()
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->orderByDesc('id_cliente')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/Clientes/Index', compact('clientes'));
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Clientes/Form', ['cliente' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:200',
            'contacto' => 'nullable|string|max:200',
            'correo' => 'nullable|email|max:100',
            'direccion' => 'nullable|string|max:500',
            'telefono' => 'nullable|string|max:50',
        ]);

        $data['registrado'] = now();
        $data['modificado'] = now();
        $data['id_user_creador'] = $request->user()->id;

        Cliente::create($data);

        return redirect()->route('admin.clientes.index')->with('success', 'Cliente creado.');
    }

    public function edit(Cliente $cliente): Response
    {
        return Inertia::render('Admin/Clientes/Form', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:200',
            'contacto' => 'nullable|string|max:200',
            'correo' => 'nullable|email|max:100',
            'direccion' => 'nullable|string|max:500',
            'telefono' => 'nullable|string|max:50',
        ]);

        $data['modificado'] = now();
        $data['id_user_modificador'] = $request->user()->id;
        $cliente->update($data);

        return redirect()->route('admin.clientes.index')->with('success', 'Cliente actualizado.');
    }

    public function destroy(Cliente $cliente): RedirectResponse
    {
        $cliente->delete();

        return redirect()->route('admin.clientes.index')->with('success', 'Cliente eliminado.');
    }
}
