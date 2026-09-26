<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Configuracion;
use App\Models\ConfiguracionEmpresa;
use App\Support\PublicStorageLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class EmpresaController extends Controller
{
    public function edit(Request $request): Response
    {
        $this->authorizeEmpresa($request);

        return Inertia::render('Admin/Empresa/Index', [
            'configuracion' => ConfiguracionEmpresa::obtener()->toSharedArray(),
            'palettes' => $this->palettes(),
            'storage' => PublicStorageLink::status(),
        ]);
    }

    public function enableStorage(Request $request): RedirectResponse
    {
        $this->authorizeEmpresa($request);
        $result = PublicStorageLink::ensure();

        return back()->with(
            $result['linked'] ? 'success' : 'error',
            $result['message']
        );
    }

    public function update(Request $request): RedirectResponse
    {
        $this->authorizeEmpresa($request);
        $empresa = ConfiguracionEmpresa::obtener();

        $data = $request->validate([
            'nombre_empresa' => 'required|string|max:200',
            'nombre_corto' => 'required|string|max:80',
            'nombre_largo' => 'nullable|string|max:255',
            'rfc' => 'nullable|string|max:20',
            'descripcion' => 'nullable|string',
            'telefono' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:120',
            'direccion' => 'nullable|string|max:400',
            'ciudad' => 'nullable|string|max:100',
            'estado' => 'nullable|string|max:100',
            'pais' => 'nullable|string|max:80',
            'sitio_web' => 'nullable|string|max:200',
            'color_primario' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'color_secundario' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'tema_modo' => 'required|in:claro,oscuro,sistema',
        ]);

        $empresa->update($data);
        $this->syncLegacyConfig($empresa);

        return back()->with('success', 'Apariencia y datos de empresa guardados.');
    }

    public function uploadLogo(Request $request): RedirectResponse
    {
        $this->authorizeEmpresa($request);
        $request->validate([
            'logo' => 'required|file|mimes:jpeg,jpg,png,gif,svg,webp|max:2048',
        ]);

        $empresa = ConfiguracionEmpresa::obtener();
        if ($empresa->logo_path && Storage::disk('public')->exists($empresa->logo_path)) {
            Storage::disk('public')->delete($empresa->logo_path);
        }

        $path = $request->file('logo')->store('logos', 'public');
        $empresa->update(['logo_path' => $path]);
        $this->syncLegacyConfig($empresa->fresh());

        return back()->with('success', 'Logotipo actualizado.');
    }

    public function uploadFavicon(Request $request): RedirectResponse
    {
        $this->authorizeEmpresa($request);
        $request->validate([
            'favicon' => 'required|file|mimes:ico,png,jpg,jpeg,gif,svg,webp|max:1024',
        ]);

        $empresa = ConfiguracionEmpresa::obtener();
        if ($empresa->favicon_path && Storage::disk('public')->exists($empresa->favicon_path)) {
            Storage::disk('public')->delete($empresa->favicon_path);
        }

        $path = $request->file('favicon')->store('favicons', 'public');
        $empresa->update(['favicon_path' => $path]);

        return back()->with('success', 'Icono del navegador actualizado.');
    }

    public function deleteLogo(Request $request): RedirectResponse
    {
        $this->authorizeEmpresa($request);
        $empresa = ConfiguracionEmpresa::obtener();
        if ($empresa->logo_path && Storage::disk('public')->exists($empresa->logo_path)) {
            Storage::disk('public')->delete($empresa->logo_path);
        }
        $empresa->update(['logo_path' => null]);
        $this->syncLegacyConfig($empresa->fresh());

        return back()->with('success', 'Logotipo eliminado.');
    }

    public function deleteFavicon(Request $request): RedirectResponse
    {
        $this->authorizeEmpresa($request);
        $empresa = ConfiguracionEmpresa::obtener();
        if ($empresa->favicon_path && Storage::disk('public')->exists($empresa->favicon_path)) {
            Storage::disk('public')->delete($empresa->favicon_path);
        }
        $empresa->update(['favicon_path' => null]);

        return back()->with('success', 'Icono del navegador eliminado.');
    }

    private function authorizeEmpresa(Request $request): void
    {
        abort_unless($request->user()?->canManageEmpresa(), 403, 'Solo Admin o Superadmin pueden gestionar la apariencia.');
    }

    private function syncLegacyConfig(ConfiguracionEmpresa $empresa): void
    {
        $map = [
            'nom_empresa' => [$empresa->nombre_empresa, 'Nombre Empresa', '1'],
            'nom_cort_empresa' => [$empresa->nombre_corto, 'Nombre corto empresa', '2'],
            'rfc_empresa' => [$empresa->rfc, 'RFC empresa', '3'],
            'direc_empresa' => [$empresa->direccion, 'Dirección Empresa', '4'],
            'estado_empresa' => [$empresa->estado, 'Estado Empresa', '5'],
            'correo_empresa' => [$empresa->email, 'Correo de la empresa', '13'],
            'telefono_empresa' => [$empresa->telefono, 'Telefono', '14'],
            'link_logo_general' => [$empresa->logo_url, 'link del logo de la empresa', '12'],
            'color_primario' => [$empresa->color_primario, 'Color primario', '20'],
            'color_secundario' => [$empresa->color_secundario, 'Color secundario', '21'],
            'tema_modo' => [$empresa->tema_modo, 'Modo de tema', '22'],
        ];

        foreach ($map as $tipo => [$valor, $desc, $clave]) {
            if ($valor === null || $valor === '') {
                continue;
            }
            Configuracion::query()->updateOrCreate(
                ['tipo_config' => $tipo],
                [
                    'clave_config' => $clave,
                    'descripcion' => $desc,
                    'valor' => $valor,
                    'registrado' => now(),
                    'estatus' => 'Activo',
                ]
            );
        }
    }

    private function palettes(): array
    {
        return [
            ['id' => 'teal', 'nombre' => 'Teal ObraLink', 'color_primario' => '#0d9488', 'color_secundario' => '#1e293b'],
            ['id' => 'azul', 'nombre' => 'Azul corporativo', 'color_primario' => '#0070c0', 'color_secundario' => '#1e293b'],
            ['id' => 'slate', 'nombre' => 'Slate profesional', 'color_primario' => '#334155', 'color_secundario' => '#0f172a'],
            ['id' => 'verde', 'nombre' => 'Verde negocio', 'color_primario' => '#0f766e', 'color_secundario' => '#134e4a'],
            ['id' => 'indigo', 'nombre' => 'Índigo', 'color_primario' => '#4f46e5', 'color_secundario' => '#1e1b4b'],
            ['id' => 'granate', 'nombre' => 'Granate', 'color_primario' => '#b91c1c', 'color_secundario' => '#450a0a'],
            ['id' => 'ambar', 'nombre' => 'Ámbar', 'color_primario' => '#d97706', 'color_secundario' => '#1c1917'],
        ];
    }
}
