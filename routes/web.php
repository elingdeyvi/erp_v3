<?php

use App\Http\Controllers\Admin\CentroCostoController;
use App\Http\Controllers\Admin\ClienteController;
use App\Http\Controllers\Admin\ConfiguracionController;
use App\Http\Controllers\Admin\CotizacionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DepartamentoController;
use App\Http\Controllers\Admin\EmpresaController;
use App\Http\Controllers\Admin\EntradaController;
use App\Http\Controllers\Admin\InventarioController;
use App\Http\Controllers\Admin\IvaController;
use App\Http\Controllers\Admin\MonedaController;
use App\Http\Controllers\Admin\OrdenCompraController;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\Admin\ProveedorController;
use App\Http\Controllers\Admin\ProyectoController;
use App\Http\Controllers\Admin\RequisicionController;
use App\Http\Controllers\Admin\SalidaController;
use App\Http\Controllers\Admin\UnidadController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VentaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)
        ->middleware('permission:dashboard.view')
        ->name('dashboard');

    Route::middleware('permission:clientes.view|clientes.manage|clientes.*')->group(function () {
        Route::resource('admin/clientes', ClienteController::class)
            ->parameters(['clientes' => 'cliente'])
            ->except(['show'])
            ->names('admin.clientes');
    });

    Route::middleware('permission:productos.view|productos.manage|productos.*')->group(function () {
        Route::resource('admin/productos', ProductoController::class)
            ->parameters(['productos' => 'producto'])
            ->except(['show'])
            ->names('admin.productos');
    });

    Route::middleware('permission:proveedores.view|proveedores.manage|proveedores.*')->group(function () {
        Route::resource('admin/proveedores', ProveedorController::class)
            ->parameters(['proveedores' => 'proveedor'])
            ->except(['show'])
            ->names('admin.proveedores');
    });

    Route::middleware('permission:unidades.view|unidades.manage|unidades.*')->group(function () {
        Route::resource('admin/unidades', UnidadController::class)
            ->parameters(['unidades' => 'unidad'])
            ->except(['show'])
            ->names('admin.unidades');
    });

    Route::middleware('permission:departamentos.view|departamentos.manage|departamentos.*|catalogos.manage')->group(function () {
        Route::resource('admin/departamentos', DepartamentoController::class)
            ->parameters(['departamentos' => 'departamento'])
            ->except(['show'])
            ->names('admin.departamentos');
    });

    Route::middleware('permission:catalogos.manage')->group(function () {
        Route::resource('admin/ivas', IvaController::class)
            ->parameters(['ivas' => 'iva'])
            ->except(['show'])
            ->names('admin.ivas');
        Route::resource('admin/monedas', MonedaController::class)
            ->parameters(['monedas' => 'moneda'])
            ->except(['show'])
            ->names('admin.monedas');
        Route::resource('admin/centro-costos', CentroCostoController::class)
            ->parameters(['centro-costos' => 'centroCosto'])
            ->except(['show'])
            ->names('admin.centro-costos');
        Route::resource('admin/configuracion', ConfiguracionController::class)
            ->parameters(['configuracion' => 'configuracion'])
            ->except(['show'])
            ->names('admin.configuracion');
    });

    Route::middleware('permission:ventas.view|ventas.manage')->group(function () {
        Route::post('admin/ventas/{venta}/enviar-produccion', [VentaController::class, 'enviarProduccion'])->name('admin.ventas.enviar-produccion');
        Route::post('admin/ventas/{venta}/enviar-almacen', [VentaController::class, 'enviarAlmacen'])->name('admin.ventas.enviar-almacen');
        Route::post('admin/ventas/{venta}/enviar-laboratorio', [VentaController::class, 'enviarLaboratorio'])->name('admin.ventas.enviar-laboratorio');
        Route::post('admin/ventas/{venta}/enviar-logistica', [VentaController::class, 'enviarLogistica'])->name('admin.ventas.enviar-logistica');
        Route::post('admin/ventas/{venta}/enviar-contabilidad', [VentaController::class, 'enviarContabilidad'])->name('admin.ventas.enviar-contabilidad');
        Route::post('admin/ventas/{venta}/finalizar', [VentaController::class, 'finalizar'])->name('admin.ventas.finalizar');
        Route::resource('admin/ventas', VentaController::class)
            ->parameters(['ventas' => 'venta'])
            ->names('admin.ventas');
    });

    Route::middleware('permission:requisiciones.view|requisiciones.manage')->group(function () {
        Route::post('admin/requisiciones/{requisicion}/cancelar', [RequisicionController::class, 'cancelar'])->name('admin.requisiciones.cancelar');
        Route::post('admin/requisiciones/{requisicion}/enviar-compra', [RequisicionController::class, 'enviarCompra'])->name('admin.requisiciones.enviar-compra');
        Route::post('admin/requisiciones/{requisicion}/autorizar-produccion', [RequisicionController::class, 'autorizarProduccion'])->name('admin.requisiciones.autorizar-produccion');
        Route::post('admin/requisiciones/{requisicion}/firmar-solicita', [RequisicionController::class, 'firmarSolicita'])->name('admin.requisiciones.firmar-solicita');
        Route::resource('admin/requisiciones', RequisicionController::class)
            ->parameters(['requisiciones' => 'requisicion'])
            ->names('admin.requisiciones');
    });

    Route::middleware('permission:ordenes_compras.view|ordenes_compras.manage|pagos.manage')->group(function () {
        Route::post('admin/ordenes-compras/{ordenCompra}/cancelar', [OrdenCompraController::class, 'cancelar'])->name('admin.ordenes-compras.cancelar');
        Route::post('admin/ordenes-compras/{ordenCompra}/firmar-solicita', [OrdenCompraController::class, 'firmarSolicita'])->name('admin.ordenes-compras.firmar-solicita');
        Route::post('admin/ordenes-compras/{ordenCompra}/firmar-autoriza', [OrdenCompraController::class, 'firmarAutoriza'])->name('admin.ordenes-compras.firmar-autoriza');
        Route::post('admin/ordenes-compras/{ordenCompra}/firmar-general', [OrdenCompraController::class, 'firmarGeneral'])->name('admin.ordenes-compras.firmar-general');
        Route::post('admin/ordenes-compras/{ordenCompra}/pagos', [OrdenCompraController::class, 'registrarPago'])->name('admin.ordenes-compras.pagos');
        Route::resource('admin/ordenes-compras', OrdenCompraController::class)
            ->parameters(['ordenes-compras' => 'ordenCompra'])
            ->names('admin.ordenes-compras');
    });

    Route::middleware('permission:cotizaciones.view|cotizaciones.manage')->group(function () {
        Route::post('admin/cotizaciones/{cotizacion}/seleccionar', [CotizacionController::class, 'seleccionar'])->name('admin.cotizaciones.seleccionar');
        Route::resource('admin/cotizaciones', CotizacionController::class)
            ->parameters(['cotizaciones' => 'cotizacion'])
            ->except(['show'])
            ->names('admin.cotizaciones');
    });

    Route::middleware('permission:proyectos.view|proyectos.manage')->group(function () {
        Route::resource('admin/proyectos', ProyectoController::class)
            ->parameters(['proyectos' => 'proyecto'])
            ->except(['show'])
            ->names('admin.proyectos');
    });

    Route::middleware('permission:inventario.view|inventario.manage')->group(function () {
        Route::get('admin/inventario', [InventarioController::class, 'index'])->name('admin.inventario.index');
        Route::get('admin/inventario/{inventario}/edit', [InventarioController::class, 'edit'])->name('admin.inventario.edit');
        Route::put('admin/inventario/{inventario}', [InventarioController::class, 'update'])->name('admin.inventario.update');
    });

    Route::middleware('permission:entradas.view|entradas.manage')->group(function () {
        Route::get('admin/entradas', [EntradaController::class, 'index'])->name('admin.entradas.index');
        Route::get('admin/entradas/create', [EntradaController::class, 'create'])->name('admin.entradas.create');
        Route::post('admin/entradas', [EntradaController::class, 'store'])->name('admin.entradas.store');
        Route::get('admin/entradas/{entrada}', [EntradaController::class, 'show'])->name('admin.entradas.show');
        Route::delete('admin/entradas/{entrada}', [EntradaController::class, 'destroy'])->name('admin.entradas.destroy');
    });

    Route::middleware('permission:salidas.view|salidas.manage')->group(function () {
        Route::get('admin/salidas', [SalidaController::class, 'index'])->name('admin.salidas.index');
        Route::get('admin/salidas/create', [SalidaController::class, 'create'])->name('admin.salidas.create');
        Route::post('admin/salidas', [SalidaController::class, 'store'])->name('admin.salidas.store');
        Route::get('admin/salidas/{salida}', [SalidaController::class, 'show'])->name('admin.salidas.show');
        Route::delete('admin/salidas/{salida}', [SalidaController::class, 'destroy'])->name('admin.salidas.destroy');
    });

    Route::middleware('permission:admin.users')->group(function () {
        Route::resource('admin/usuarios', UserController::class)
            ->parameters(['usuarios' => 'usuario'])
            ->except(['show'])
            ->names('admin.usuarios');
    });

    Route::get('admin/empresa', [EmpresaController::class, 'edit'])->name('admin.empresa.edit');
    Route::put('admin/empresa', [EmpresaController::class, 'update'])->name('admin.empresa.update');
    Route::post('admin/empresa/storage-link', [EmpresaController::class, 'enableStorage'])->name('admin.empresa.storage-link');
    Route::post('admin/empresa/logo', [EmpresaController::class, 'uploadLogo'])->name('admin.empresa.logo');
    Route::delete('admin/empresa/logo', [EmpresaController::class, 'deleteLogo'])->name('admin.empresa.logo.destroy');
    Route::post('admin/empresa/favicon', [EmpresaController::class, 'uploadFavicon'])->name('admin.empresa.favicon');
    Route::delete('admin/empresa/favicon', [EmpresaController::class, 'deleteFavicon'])->name('admin.empresa.favicon.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
