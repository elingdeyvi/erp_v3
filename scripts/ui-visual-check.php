<?php

use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$outDir = storage_path('app/ui-tests/dom');
if (! is_dir($outDir)) {
    mkdir($outDir, 0777, true);
}

$kernel = $app->make(HttpKernel::class);
$user = User::query()->where('email', 'admin@obralink.demo')->firstOrFail();

function snap(HttpKernel $kernel, ?User $user, string $path, string $file, string $outDir): array
{
    if ($user) {
        Auth::login($user);
    } else {
        Auth::logout();
    }

    $request = Request::create($path, 'GET');
    $response = $kernel->handle($request);
    $content = $response->getContent() ?: '';
    $status = $response->getStatusCode();
    file_put_contents($outDir.'/'.$file, $content);

    $page = null;
    if (preg_match('/data-page="([^"]+)"/', $content, $m)) {
        $page = json_decode(html_entity_decode($m[1], ENT_QUOTES), true);
    }

    $checks = [
        'has_app_wrapper' => str_contains($content, 'app-wrapper') || ($page['component'] ?? '') === 'Dashboard' || str_contains($page['component'] ?? '', 'Admin/'),
        'has_sidebar_or_login' => str_contains($content, 'app-sidebar') || str_contains($content, 'login-page') || str_contains($content, 'login-box'),
        'component' => $page['component'] ?? null,
        'openModal' => $page['props']['openModal'] ?? null,
        'has_theme_storage_boot' => str_contains($content, 'obralink-theme-color'),
        'status' => $status,
    ];

    // Heuristics from Inertia props / compiled page payload
    $payload = json_encode($page['props'] ?? []);
    $checks['lists_rows'] = is_string($payload) && (
        str_contains($payload, '"data":')
        || str_contains($payload, 'id_cliente')
        || str_contains($payload, 'id_producto')
        || str_contains($payload, 'id_venta')
        || str_contains($payload, 'id_entrada')
        || str_contains($payload, 'id_salida')
        || str_contains($payload, 'id_inventario')
        || ($page['component'] ?? '') === 'Dashboard'
    );

    $kernel->terminate($request, $response);

    return $checks + ['file' => $file, 'path' => $path, 'bytes' => strlen($content)];
}

$pages = [
    ['path' => '/login', 'file' => 'login.html', 'user' => false],
    ['path' => '/dashboard', 'file' => 'dashboard.html', 'user' => true],
    ['path' => '/admin/clientes?create=1', 'file' => 'clientes-create-modal.html', 'user' => true, 'expectModal' => true],
    ['path' => '/admin/productos?create=1', 'file' => 'productos-create-modal.html', 'user' => true, 'expectModal' => true],
    ['path' => '/admin/ventas?create=1', 'file' => 'ventas-create-modal.html', 'user' => true, 'expectModal' => true],
    ['path' => '/admin/requisiciones', 'file' => 'requisiciones.html', 'user' => true],
    ['path' => '/admin/ordenes-compras', 'file' => 'ordenes.html', 'user' => true],
    ['path' => '/admin/inventario', 'file' => 'inventario.html', 'user' => true],
    ['path' => '/admin/entradas?create=1', 'file' => 'entradas-create-modal.html', 'user' => true, 'expectModal' => true],
    ['path' => '/admin/salidas?create=1', 'file' => 'salidas-create-modal.html', 'user' => true, 'expectModal' => true],
    ['path' => '/admin/proveedores', 'file' => 'proveedores.html', 'user' => true],
    ['path' => '/admin/unidades', 'file' => 'unidades.html', 'user' => true],
    ['path' => '/admin/monedas', 'file' => 'monedas.html', 'user' => true],
];

$results = [];
$pass = 0;
$fail = 0;

foreach ($pages as $p) {
    $r = snap($kernel, $p['user'] ? $user : null, $p['path'], $p['file'], $outDir);
    $ok = $r['status'] === 200 && $r['component'] !== null;
    if (! empty($p['expectModal'])) {
        $ok = $ok && $r['openModal'] === true;
    }
    if ($p['path'] === '/login') {
        $ok = $r['status'] === 200 && $r['has_theme_storage_boot'];
    }
    $ok ? $pass++ : $fail++;
    $results[] = $r + ['ok' => $ok, 'expectModal' => $p['expectModal'] ?? false];
}

// Menu structure from SidebarMenu source (static check)
$menuFile = resource_path('js/Components/SidebarMenu.vue');
$menu = file_get_contents($menuFile);
$menuChecks = [
    'has_catalogos' => str_contains($menu, 'Catálogos') || str_contains($menu, 'Catalogos'),
    'has_operaciones' => str_contains($menu, 'Operaciones'),
    'has_almacen' => str_contains($menu, 'Almacén') || str_contains($menu, 'Almacen'),
    'has_treeview' => str_contains($menu, 'nav-treeview') || str_contains($menu, 'treeview'),
];
$menuOk = ! in_array(false, $menuChecks, true);
$menuOk ? $pass++ : $fail++;

$themeFile = resource_path('js/Components/ThemeSwitcher.vue');
$themeOk = is_file($themeFile) && str_contains(file_get_contents($themeFile), 'THEME_PRESETS');
$themeOk ? $pass++ : $fail++;

$layout = file_get_contents(resource_path('js/Layouts/AuthenticatedLayout.vue'));
$layoutOk = str_contains($layout, 'ThemeSwitcher') && str_contains($layout, 'SidebarMenu');
$layoutOk ? $pass++ : $fail++;

$summary = [
    'generated_at' => date('c'),
    'pass' => $pass,
    'fail' => $fail,
    'pages' => $results,
    'menu' => $menuChecks + ['ok' => $menuOk],
    'theme_switcher' => ['ok' => $themeOk],
    'layout' => ['ok' => $layoutOk],
    'servers' => [
        'laravel' => 'http://127.0.0.1:8001',
        'vite' => 'http://127.0.0.1:5173',
        'note' => 'Puerto 8000 estaba ocupado por greenpoint-v2; erp-v3 corre en 8001',
    ],
];

file_put_contents(storage_path('app/ui-tests/visual-report.json'), json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
echo json_encode([
    'pass' => $pass,
    'fail' => $fail,
    'samples' => array_map(fn ($r) => [
        'path' => $r['path'],
        'ok' => $r['ok'],
        'component' => $r['component'],
        'openModal' => $r['openModal'],
    ], $results),
    'menu_ok' => $menuOk,
    'theme_ok' => $themeOk,
    'layout_ok' => $layoutOk,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE).PHP_EOL;

exit($fail > 0 ? 1 : 0);
