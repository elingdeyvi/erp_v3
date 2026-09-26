<?php

namespace App\Support;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class PublicStorageLink
{
    /**
     * @return array{
     *     linked: bool,
     *     link_path: string,
     *     target_path: string,
     *     target_exists: bool,
     *     url_prefix: string
     * }
     */
    public static function status(): array
    {
        $link = public_path('storage');
        $target = storage_path('app/public');

        return [
            'linked' => self::isLinked($link),
            'link_path' => $link,
            'target_path' => $target,
            'target_exists' => is_dir($target),
            'url_prefix' => rtrim(asset('storage'), '/'),
        ];
    }

    /**
     * Crea directorios públicos y ejecuta `php artisan storage:link` si falta el enlace.
     *
     * @return array{linked: bool, link_path: string, target_path: string, target_exists: bool, url_prefix: string, created: bool, message: string}
     */
    public static function ensure(): array
    {
        $target = storage_path('app/public');
        if (! is_dir($target)) {
            File::makeDirectory($target, 0755, true);
        }

        foreach (['logos', 'favicons', 'documents', 'temp'] as $directory) {
            $path = $target.DIRECTORY_SEPARATOR.$directory;
            if (! is_dir($path)) {
                File::makeDirectory($path, 0755, true);
            }
        }

        $before = self::isLinked(public_path('storage'));
        $created = false;

        if (! $before) {
            Artisan::call('storage:link');
            $created = self::isLinked(public_path('storage'));
        }

        $status = self::status();

        return [
            ...$status,
            'created' => $created,
            'message' => $status['linked']
                ? ($created
                    ? 'Enlace público de storage creado (storage:link).'
                    : 'El enlace público de storage ya estaba activo.')
                : 'No se pudo crear el enlace. Ejecute: php artisan storage:link',
        ];
    }

    private static function isLinked(string $link): bool
    {
        if (! file_exists($link)) {
            return false;
        }

        // Unix symlink o junction/directorio en Windows (artisan storage:link).
        return is_link($link) || is_dir($link);
    }
}
