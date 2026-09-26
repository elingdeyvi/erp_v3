<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Departamento;
use App\Models\Moneda;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Unidad;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProductoController extends Controller
{
    public function index(Request $request): Response
    {
        $openModal = $request->boolean('create') || $request->filled('edit');
        $producto = null;
        if ($request->filled('edit')) {
            $producto = Producto::query()->findOrFail($request->integer('edit'));
        }

        $productos = Producto::query()
            ->with(['unidad', 'proveedor', 'moneda'])
            ->when($request->search, fn ($q, $s) => $q->where('nombre', 'like', "%{$s}%")->orWhere('clv_producto', 'like', "%{$s}%"))
            ->orderByDesc('id_producto')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/Productos/Index', [
            'productos' => $productos,
            'unidades' => Unidad::query()->where('status', 1)->orderBy('unidad')->get(),
            'proveedores' => Proveedor::query()->where('status', 1)->orderBy('razon_social')->get(),
            'monedas' => Moneda::query()->where('status', 1)->orderBy('tipo_moneda')->get(),
            'departamentos' => Departamento::query()->where('status', 1)->orderBy('departamento')->get(),
            'openModal' => $openModal,
            'producto' => $producto,
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.productos.index', ['create' => 1]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['id_tipo_producto'] = $data['id_tipo_producto'] ?? 1;
        $data['registrado'] = now();
        $data['modificado'] = now();
        $data['id_user_creador'] = $request->user()->id;
        Producto::create($data);

        return redirect()->route('admin.productos.index')->with('success', 'Producto creado.');
    }

    public function edit(Producto $producto): RedirectResponse
    {
        return redirect()->route('admin.productos.index', ['edit' => $producto->id_producto]);
    }

    public function update(Request $request, Producto $producto): RedirectResponse
    {
        $data = $this->validated($request, $producto);
        $data['modificado'] = now();
        $data['id_user_modificador'] = $request->user()->id;
        $producto->update($data);

        return redirect()->route('admin.productos.index')->with('success', 'Producto actualizado.');
    }

    public function destroy(Producto $producto): RedirectResponse
    {
        $producto->delete();

        return redirect()->route('admin.productos.index')->with('success', 'Producto eliminado.');
    }

    private function validated(Request $request, ?Producto $producto = null): array
    {
        return $request->validate([
            'clv_producto' => [
                'required',
                'string',
                'max:200',
                Rule::unique('productos', 'clv_producto')->ignore($producto?->id_producto, 'id_producto'),
            ],
            'nombre' => 'required|string|max:300',
            'id_unidad' => 'nullable|integer',
            'id_proveedor' => 'nullable|integer',
            'id_moneda' => 'nullable|integer',
            'departamento' => 'nullable|string|max:10',
            'presentacion' => 'nullable|string|max:200',
            'costo' => 'nullable|numeric',
            'p_u' => 'nullable|numeric',
            'status' => 'nullable|integer',
        ]);
    }
}
