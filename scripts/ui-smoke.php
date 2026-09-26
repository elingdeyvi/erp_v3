<?php

use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$outDir = storage_path('app/ui-tests');
if (! is_dir($outDir)) {
    mkdir($outDir, 0777, true);
}

$kernel = $app->make(HttpKernel::class);
$user = User::query()->where('email', 'admin@obralink.demo')->firstOrFail();

function visit(HttpKernel $kernel, User $user, string $path): array
{
    Auth::login($user);
    $request = Request::create($path, 'GET');
    $response = $kernel->handle($request);
    $status = $response->getStatusCode();
    $content = $response->getContent() ?: '';
    $location = $response->headers->get('Location');
    $component = null;
    $openModal = null;
    $propsKeys = [];

    if (preg_match('/data-page="([^"]+)"/', $content, $m)) {
        $page = json_decode(html_entity_decode($m[1], ENT_QUOTES), true);
        $component = $page['component'] ?? null;
        $openModal = $page['props']['openModal'] ?? null;
        $propsKeys = array_keys($page['props'] ?? []);
    } elseif ($status === 200 && str_starts_with(ltrim($content), '{')) {
        $page = json_decode($content, true);
        $component = $page['component'] ?? null;
        $openModal = $page['props']['openModal'] ?? null;
        $propsKeys = array_keys($page['props'] ?? []);
    }

    $kernel->terminate($request, $response);

    return compact('status', 'location', 'component', 'openModal', 'propsKeys', 'content');
}

$checks = [
    ['path' => '/dashboard', 'component' => 'Dashboard'],
    ['path' => '/admin/clientes', 'component' => 'Admin/Clientes/Index'],
    ['path' => '/admin/clientes?create=1', 'component' => 'Admin/Clientes/Index', 'openModal' => true],
    ['path' => '/admin/unidades', 'component' => 'Admin/Unidades/Index'],
    ['path' => '/admin/unidades?create=1', 'component' => 'Admin/Unidades/Index', 'openModal' => true],
    ['path' => '/admin/departamentos', 'component' => 'Admin/Departamentos/Index'],
    ['path' => '/admin/ivas', 'component' => 'Admin/Ivas/Index'],
    ['path' => '/admin/monedas', 'component' => 'Admin/Monedas/Index'],
    ['path' => '/admin/centro-costos', 'component' => 'Admin/CentroCostos/Index'],
    ['path' => '/admin/configuracion', 'component' => 'Admin/Configuracion/Index'],
    ['path' => '/admin/productos', 'component' => 'Admin/Productos/Index'],
    ['path' => '/admin/productos?create=1', 'component' => 'Admin/Productos/Index', 'openModal' => true],
    ['path' => '/admin/proveedores', 'component' => 'Admin/Proveedores/Index'],
    ['path' => '/admin/proveedores?create=1', 'component' => 'Admin/Proveedores/Index', 'openModal' => true],
    ['path' => '/admin/ventas', 'component' => 'Admin/Ventas/Index'],
    ['path' => '/admin/ventas?create=1', 'component' => 'Admin/Ventas/Index', 'openModal' => true],
    ['path' => '/admin/requisiciones', 'component' => 'Admin/Requisiciones/Index'],
    ['path' => '/admin/requisiciones?create=1', 'component' => 'Admin/Requisiciones/Index', 'openModal' => true],
    ['path' => '/admin/ordenes-compras', 'component' => 'Admin/OrdenesCompra/Index'],
    ['path' => '/admin/ordenes-compras?create=1', 'component' => 'Admin/OrdenesCompra/Index', 'openModal' => true],
    ['path' => '/admin/inventario', 'component' => 'Admin/Inventario/Index'],
    ['path' => '/admin/entradas', 'component' => 'Admin/Entradas/Index'],
    ['path' => '/admin/entradas?create=1', 'component' => 'Admin/Entradas/Index', 'openModal' => true],
    ['path' => '/admin/salidas', 'component' => 'Admin/Salidas/Index'],
    ['path' => '/admin/salidas?create=1', 'component' => 'Admin/Salidas/Index', 'openModal' => true],
];

$redirects = [
    '/admin/clientes/create',
    '/admin/productos/create',
    '/admin/proveedores/create',
    '/admin/ventas/create',
    '/admin/requisiciones/create',
    '/admin/ordenes-compras/create',
    '/admin/entradas/create',
    '/admin/salidas/create',
    '/admin/unidades/create',
    '/admin/departamentos/create',
    '/admin/ivas/create',
    '/admin/monedas/create',
    '/admin/centro-costos/create',
    '/admin/configuracion/create',
];

$results = [];
$pass = 0;
$fail = 0;

foreach ($checks as $check) {
    $r = visit($kernel, $user, $check['path']);
    $ok = $r['status'] === 200
        && $r['component'] === $check['component']
        && (! array_key_exists('openModal', $check) || $r['openModal'] === $check['openModal']);
    $ok ? $pass++ : $fail++;
    $results[] = [
        'type' => 'page',
        'path' => $check['path'],
        'ok' => $ok,
        'status' => $r['status'],
        'expected' => $check['component'],
        'got' => $r['component'],
        'openModal' => $r['openModal'],
        'expectedOpenModal' => $check['openModal'] ?? null,
    ];
}

foreach ($redirects as $path) {
    $r = visit($kernel, $user, $path);
    $ok = in_array($r['status'], [301, 302, 303, 307, 308], true)
        && $r['location']
        && str_contains($r['location'], 'create=1');
    $ok ? $pass++ : $fail++;
    $results[] = [
        'type' => 'redirect',
        'path' => $path,
        'ok' => $ok,
        'status' => $r['status'],
        'location' => $r['location'],
    ];
}

// Login page guest
Auth::logout();
$request = Request::create('/login', 'GET');
$response = $kernel->handle($request);
$content = $response->getContent() ?: '';
$loginOk = $response->getStatusCode() === 200
    && (str_contains($content, 'admin@obralink.demo') || str_contains($content, 'Login') || str_contains($content, 'Iniciar'));
$loginOk ? $pass++ : $fail++;
$results[] = [
    'type' => 'guest',
    'path' => '/login',
    'ok' => $loginOk,
    'status' => $response->getStatusCode(),
    'has_ObraLink_email' => str_contains($content, 'admin@obralink.demo'),
    'has_ObraLink_brand' => str_contains(strtolower($content), 'ObraLink'),
];
$kernel->terminate($request, $response);

$summary = [
    'generated_at' => date('c'),
    'user' => $user->email,
    'pass' => $pass,
    'fail' => $fail,
    'total' => $pass + $fail,
    'results' => $results,
];

file_put_contents($outDir.'/report.json', json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

$failed = array_values(array_filter($results, fn ($r) => ! $r['ok']));
echo json_encode([
    'pass' => $pass,
    'fail' => $fail,
    'total' => $pass + $fail,
    'failed' => $failed,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE).PHP_EOL;

exit($fail > 0 ? 1 : 0);
