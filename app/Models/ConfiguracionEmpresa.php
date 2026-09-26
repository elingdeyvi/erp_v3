<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ConfiguracionEmpresa extends Model
{
    protected $table = 'configuracion_empresa';

    protected $fillable = [
        'nombre_empresa',
        'nombre_corto',
        'nombre_largo',
        'rfc',
        'descripcion',
        'telefono',
        'email',
        'direccion',
        'ciudad',
        'estado',
        'pais',
        'sitio_web',
        'color_primario',
        'color_secundario',
        'tema_modo',
        'logo_path',
        'favicon_path',
        'activo',
    ];

    protected $appends = ['logo_url', 'favicon_url'];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public static function obtener(): self
    {
        $row = static::query()->where('activo', true)->latest('id')->first();

        if ($row) {
            return $row;
        }

        return static::query()->create([
            'nombre_empresa' => 'ObraLink Construcciones S.A. de C.V.',
            'nombre_corto' => 'ObraLink',
            'nombre_largo' => 'ObraLink ERP',
            'email' => 'contacto@obralink.demo',
            'telefono' => '(993) 359 0674',
            'direccion' => 'Sector Campestre, Ranchería Gonzalez 3era sección, centro, Tabasco',
            'ciudad' => 'Centro',
            'estado' => 'Tabasco',
            'pais' => 'México',
            'color_primario' => '#0d9488',
            'color_secundario' => '#1e293b',
            'tema_modo' => 'claro',
            'activo' => true,
        ]);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->publicUrl($this->logo_path, '/branding/logo.png');
    }

    public function getFaviconUrlAttribute(): ?string
    {
        return $this->publicUrl($this->favicon_path, '/branding/favicon.png');
    }

    public function toSharedArray(): array
    {
        return [
            'nombre_empresa' => $this->nombre_empresa,
            'nombre_corto' => $this->nombre_corto,
            'nombre_largo' => $this->nombre_largo,
            'rfc' => $this->rfc,
            'descripcion' => $this->descripcion,
            'telefono' => $this->telefono,
            'email' => $this->email,
            'direccion' => $this->direccion,
            'ciudad' => $this->ciudad,
            'estado' => $this->estado,
            'pais' => $this->pais,
            'sitio_web' => $this->sitio_web,
            'color_primario' => $this->color_primario,
            'color_secundario' => $this->color_secundario,
            'tema_modo' => $this->tema_modo,
            'logo_url' => $this->logo_url,
            'favicon_url' => $this->favicon_url,
            'logo_path' => $this->logo_path,
            'favicon_path' => $this->favicon_path,
        ];
    }

    private function publicUrl(?string $path, string $fallback): string
    {
        if (! $path) {
            return $fallback;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }

        return $fallback;
    }
}
