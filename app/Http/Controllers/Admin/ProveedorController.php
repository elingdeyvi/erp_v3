<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Moneda;
use App\Models\Proveedor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProveedorController extends Controller
{
    public function index(Request $request): Response
    {
        $openModal = $request->boolean('create') || $request->filled('edit');
        $proveedor = null;
        if ($request->filled('edit')) {
            $proveedor = Proveedor::query()->findOrFail($request->integer('edit'));
        }

        $proveedores = Proveedor::query()
            ->when($request->search, fn ($q, $s) => $q->where('razon_social', 'like', "%{$s}%")->orWhere('alias', 'like', "%{$s}%"))
            ->orderByDesc('id_proveedor')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/Proveedores/Index', [
            'proveedores' => $proveedores,
            'monedas' => Moneda::query()->where('status', 1)->get(),
            'openModal' => $openModal,
            'proveedor' => $proveedor,
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.proveedores.index', ['create' => 1]);
    }

    public function store(Request $request): RedirectResponse
    {
        Proveedor::create($this->validated($request));

        return redirect()->route('admin.proveedores.index')->with('success', 'Proveedor creado.');
    }

    public function edit(Proveedor $proveedor): RedirectResponse
    {
        return redirect()->route('admin.proveedores.index', ['edit' => $proveedor->id_proveedor]);
    }

    public function update(Request $request, Proveedor $proveedor): RedirectResponse
    {
        $proveedor->update($this->validated($request));

        return redirect()->route('admin.proveedores.index')->with('success', 'Proveedor actualizado.');
    }

    public function destroy(Proveedor $proveedor): RedirectResponse
    {
        $proveedor->delete();

        return redirect()->route('admin.proveedores.index')->with('success', 'Proveedor eliminado.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'razon_social' => 'required|string|max:300',
            'alias' => 'nullable|string|max:200',
            'RFC' => 'nullable|string|max:100',
            'tipo_pago' => 'nullable|string|max:100',
            'id_moneda' => 'nullable|integer',
            'contacto' => 'nullable|string|max:200',
            'correo' => 'nullable|email|max:200',
            'telefono' => 'nullable|string|max:50',
            'status' => 'nullable|integer',
            'calle' => 'nullable|string|max:400',
            'num_int' => 'nullable|string|max:100',
            'num_ext' => 'nullable|string|max:100',
            'colonia' => 'nullable|string|max:200',
            'municipio' => 'nullable|string|max:200',
            'estado' => 'nullable|string|max:200',
            'cp' => 'nullable|string|max:10',
        ]);
    }
}
