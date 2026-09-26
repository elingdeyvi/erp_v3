<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        @php
            $empresaBoot = \App\Models\ConfiguracionEmpresa::obtener();
            $bootPrimary = $empresaBoot->color_primario ?: '#0d9488';
            $bootSecondary = $empresaBoot->color_secundario ?: '#1e293b';
            $bootFavicon = $empresaBoot->favicon_url ?: '/branding/favicon.png';
            $bootName = $empresaBoot->nombre_largo ?: ($empresaBoot->nombre_corto ?: config('app.name', 'ObraLink ERP'));
        @endphp

        <title inertia>{{ $bootName }}</title>
        <link rel="icon" href="{{ $bootFavicon }}" type="image/png" sizes="any">
        <link rel="apple-touch-icon" href="{{ $empresaBoot->logo_url ?: '/branding/logo-mark.png' }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=source-sans-3:300,400,500,600,700&display=swap" rel="stylesheet" />

        <script>
            (function () {
                try {
                    var c = @json($bootPrimary);
                    var s = @json($bootSecondary);
                    var modo = @json($empresaBoot->tema_modo ?: 'claro');
                    if (!/^#[0-9a-fA-F]{6}$/.test(c)) c = '#0d9488';
                    if (!/^#[0-9a-fA-F]{6}$/.test(s)) s = '#1e293b';
                    var n = parseInt(c.slice(1), 16);
                    var r = (n >> 16) & 255, g = (n >> 8) & 255, b = n & 255;
                    var root = document.documentElement;
                    root.style.setProperty('--app-primary', c);
                    root.style.setProperty('--app-primary-rgb', r + ', ' + g + ', ' + b);
                    root.style.setProperty('--app-secondary', s);
                    root.style.setProperty('--app-sidebar-bg', s);
                    root.style.setProperty('--bs-primary', c);
                    root.style.setProperty('--bs-primary-rgb', r + ', ' + g + ', ' + b);
                    root.setAttribute('data-theme-color', c);
                    var dark = modo === 'oscuro';
                    if (modo === 'sistema' && window.matchMedia) {
                        dark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    }
                    root.setAttribute('data-bs-theme', dark ? 'dark' : 'light');
                } catch (e) {}
            })();
        </script>

        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
        @inertia
    </body>
</html>
