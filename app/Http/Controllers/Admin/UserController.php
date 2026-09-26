<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Departamento;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($request->user()->can('admin.users'), 403);

        $editing = null;
        if ($request->filled('edit')) {
            $editing = User::query()->with('roles', 'departamento')->findOrFail($request->integer('edit'));
        } elseif ($request->boolean('create')) {
            // open empty modal
        }

        $users = User::query()
            ->with(['roles', 'departamento'])
            ->when($request->search, function ($q, $s) {
                $q->where(function ($inner) use ($s) {
                    $inner->where('name', 'like', "%{$s}%")
                        ->orWhere('email', 'like', "%{$s}%");
                });
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Usuarios/Index', [
            'users' => $users,
            'roles' => Role::query()->where('guard_name', 'web')->orderBy('name')->get(['id', 'name']),
            'departamentos' => Departamento::query()->where('status', 1)->orderBy('departamento')->get(['id_departamento', 'departamento']),
            'openModal' => $request->boolean('create') || (bool) $editing,
            'editingUser' => $editing ? [
                'id' => $editing->id,
                'name' => $editing->name,
                'email' => $editing->email,
                'departamento_id' => $editing->departamento_id,
                'status' => $editing->status,
                'superadmin' => $editing->superadmin,
                'roles' => $editing->getRoleNames('web')->values()->all(),
            ] : null,
        ]);
    }

    public function create(): RedirectResponse
    {
        abort_unless(request()->user()->can('admin.users'), 403);

        return redirect()->route('admin.usuarios.index', ['create' => 1]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->can('admin.users'), 403);

        $data = $this->validated($request, null);
        $roles = $data['roles'] ?? [];
        unset($data['roles']);

        $data['status'] = $data['status'] ?? 1;

        $user = User::create($data);
        $user->syncRoles($roles);

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario creado.');
    }

    public function edit(User $usuario): RedirectResponse
    {
        abort_unless(request()->user()->can('admin.users'), 403);

        return redirect()->route('admin.usuarios.index', ['edit' => $usuario->id]);
    }

    public function update(Request $request, User $usuario): RedirectResponse
    {
        abort_unless($request->user()->can('admin.users'), 403);

        $data = $this->validated($request, $usuario);
        $roles = $data['roles'] ?? [];
        unset($data['roles']);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $usuario->update($data);
        $usuario->syncRoles($roles);

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario actualizado.');
    }

    public function destroy(Request $request, User $usuario): RedirectResponse
    {
        abort_unless($request->user()->can('admin.users'), 403);

        if ($usuario->id === $request->user()->id) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta desde aquí.');
        }

        $usuario->syncRoles([]);
        $usuario->delete();

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario eliminado.');
    }

    private function validated(Request $request, ?User $user): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'password' => [
                $user ? 'nullable' : 'required',
                'confirmed',
                Password::defaults(),
            ],
            'departamento_id' => ['nullable', 'integer'],
            'status' => ['nullable', 'integer', 'in:0,1'],
            'superadmin' => ['sometimes', 'boolean'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', Rule::exists('roles', 'name')->where('guard_name', 'web')],
        ]);
    }
}
