<?php

namespace Database\Seeders;

use App\Models\CentroCosto;
use App\Models\Cliente;
use App\Models\Configuracion;
use App\Models\Departamento;
use App\Models\Inventario;
use App\Models\Iva;
use App\Models\Moneda;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Unidad;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Catálogos demo derivados del dump legado erp_v2/db/dbs8924845.
 */
class CatalogDemoSeeder extends Seeder
{
    public function run(): void
    {
        $departamentos = [
            ['departamento' => 'COMPRAS', 'jefe_departamento' => 'CANDY DEGYVES PERALTA', 'status' => 1, 'departamento_general' => 'compras'],
            ['departamento' => 'QHSE', 'jefe_departamento' => 'CARLOS MICHEL MONTEJO SANCHEZ', 'status' => 1, 'departamento_general' => 'calidad'],
            ['departamento' => 'ADMINISTRACIÓN Y FINANZAS', 'jefe_departamento' => 'ANGELES CASTAÑEDA OCHOA', 'status' => 1, 'departamento_general' => 'contabilidad'],
            ['departamento' => 'PRODUCCION', 'jefe_departamento' => 'EDGAR RODRIGUEZ FLORES', 'status' => 1, 'departamento_general' => 'produccion'],
            ['departamento' => 'LABORATORIO', 'jefe_departamento' => 'YARALI GARCIA CASANGO', 'status' => 1, 'departamento_general' => 'laboratorio'],
            ['departamento' => 'LOGISTICA', 'jefe_departamento' => 'GUILLERMO NARANJO ARIAS', 'status' => 1, 'departamento_general' => 'logistica'],
            ['departamento' => 'ALMACEN', 'jefe_departamento' => 'SANTIAGO PEREZ MELO', 'status' => 1, 'departamento_general' => 'almacen'],
            ['departamento' => 'AUXILIAR LABORATORIO', 'jefe_departamento' => 'KRISTHELL VALLECILLO PEREZ', 'status' => 1, 'departamento_general' => 'laboratorio_aux'],
            ['departamento' => 'VENTAS', 'jefe_departamento' => 'JUAN JOSÉ ANTONIO ZUÑIGA', 'status' => 1, 'departamento_general' => 'ventas'],
            ['departamento' => 'DIRECCIÓN GENERAL', 'jefe_departamento' => 'JUAN JOSÉ ANTONIO ZUÑIGA', 'status' => 1, 'departamento_general' => 'direccion_general'],
            ['departamento' => 'RECURSOS HUMANOS', 'jefe_departamento' => 'YAZMIN PATRICIA MURILLO SANTIAGO', 'status' => 1, 'departamento_general' => 'recursos_humanos'],
            ['departamento' => 'RECEPCION', 'jefe_departamento' => 'SARAI PRIEGO', 'status' => 1, 'departamento_general' => 'recepcion'],
            ['departamento' => 'MANTENIMIENTO', 'jefe_departamento' => 'MANTENIMIENTO', 'status' => 1, 'departamento_general' => 'mantenimiento'],
        ];

        foreach ($departamentos as $row) {
            Departamento::query()->updateOrCreate(
                ['departamento_general' => $row['departamento_general']],
                $row
            );
        }

        foreach (['SACO', 'TAMBOR', 'TOTE', 'GRANEL', 'SERVICIO', 'PIEZA', 'CAJA', 'TONELADA', 'KILO', 'LITRO', 'CUBETA', 'BULTO', 'METRO', 'BOLSA', 'LOTE', 'PAQUETE', 'JUEGO'] as $unidad) {
            Unidad::query()->firstOrCreate(['unidad' => $unidad], ['status' => 1]);
        }

        Iva::query()->firstOrCreate(['iva' => 16], ['status' => 1]);
        Moneda::query()->firstOrCreate(['nomenglatura' => 'MXN'], ['tipo_moneda' => 'Mexicana', 'status' => 1]);
        Moneda::query()->firstOrCreate(['nomenglatura' => 'USD'], ['tipo_moneda' => 'Estadounidense', 'status' => 1]);

        $centros = [
            ['clave' => 'produccion', 'centro_costo' => '001', 'descripcion' => 'Producción'],
            ['clave' => 'logistica', 'centro_costo' => '002', 'descripcion' => 'Logística'],
            ['clave' => 'almacen', 'centro_costo' => '003', 'descripcion' => 'Almacén'],
            ['clave' => 'laboratorio', 'centro_costo' => '004', 'descripcion' => 'Laboratorio'],
            ['clave' => 'mantenimiento', 'centro_costo' => '005', 'descripcion' => 'Mantenimiento'],
            ['clave' => 'recursos_humanos', 'centro_costo' => '006', 'descripcion' => 'Recursos Humanos'],
            ['clave' => 'contabilidad', 'centro_costo' => '007', 'descripcion' => 'Administración y Finanzas'],
            ['clave' => 'direccion_general', 'centro_costo' => '008', 'descripcion' => 'Direccion General'],
            ['clave' => 'calidad', 'centro_costo' => '009', 'descripcion' => 'QHSE'],
            ['clave' => 'compras', 'centro_costo' => '010', 'descripcion' => 'Compras'],
            ['clave' => 'recepcion', 'centro_costo' => '011', 'descripcion' => 'Asistente de dirección'],
        ];

        foreach ($centros as $cc) {
            CentroCosto::query()->updateOrCreate(
                ['clave' => $cc['clave']],
                [...$cc, 'status' => 1]
            );
        }

        $configs = [
            ['clave_config' => '1', 'descripcion' => 'Nombre Empresa', 'valor' => 'ObraLink Construcciones S.A. de C.V.', 'tipo_config' => 'nom_empresa'],
            ['clave_config' => '2', 'descripcion' => 'Nombre corto empresa', 'valor' => 'ObraLink', 'tipo_config' => 'nom_cort_empresa'],
            ['clave_config' => '3', 'descripcion' => 'RFC empresa', 'valor' => 'XAXX010101000', 'tipo_config' => 'rfc_empresa'],
            ['clave_config' => '4', 'descripcion' => 'Dirección Empresa', 'valor' => 'Sector Campestre, Ranchería Gonzalez 3era sección, centro, Tabasco cp 86280', 'tipo_config' => 'direc_empresa'],
            ['clave_config' => '5', 'descripcion' => 'Estado Empresa', 'valor' => 'TABASCO', 'tipo_config' => 'estado_empresa'],
            ['clave_config' => '12', 'descripcion' => 'link del logo de la empresa', 'valor' => '/branding/logo.png', 'tipo_config' => 'link_logo_general'],
            ['clave_config' => '13', 'descripcion' => 'Correo de la empresa', 'valor' => 'contacto@obralink.demo', 'tipo_config' => 'correo_empresa'],
            ['clave_config' => '14', 'descripcion' => 'Telefono', 'valor' => '(993) 359 0674', 'tipo_config' => 'telefono_empresa'],
        ];

        foreach ($configs as $cfg) {
            Configuracion::query()->updateOrCreate(
                ['tipo_config' => $cfg['tipo_config']],
                [...$cfg, 'registrado' => now(), 'estatus' => 'Activo']
            );
        }

        Cliente::query()->updateOrCreate(
            ['name' => 'Constructora Golfo del Sur'],
            [
                'contacto' => 'María Elena Ruiz',
                'correo' => 'compras@golfodelsur.demo',
                'direccion' => 'Blvd. Adolfo Ruiz Cortines, Villahermosa',
                'telefono' => '9932001100',
                'registrado' => now(),
                'modificado' => now(),
            ]
        );
        Cliente::query()->updateOrCreate(
            ['name' => 'KRAP'],
            [
                'contacto' => 'ANGELICA PALMA OLAN',
                'correo' => 'ap.olan@kraptics.com.mx',
                'direccion' => 'SANCHEZ MARMOL, COMALCALCO',
                'telefono' => '9331234567',
                'registrado' => now(),
                'modificado' => now(),
            ]
        );
        Cliente::query()->updateOrCreate(
            ['name' => 'KRAP SI'],
            [
                'contacto' => 'ANGELICA PALMA',
                'correo' => 'ap.olan@kraptics.com.mx',
                'direccion' => 'SANCHEZ MARMOL, COMALCALCO',
                'telefono' => '9331234567',
                'registrado' => now(),
                'modificado' => now(),
            ]
        );

        $monedaId = Moneda::query()->where('nomenglatura', 'MXN')->value('id_moneda');

        $proveedores = [
            ['RFC' => 'ADS850101XXX', 'razon_social' => 'ACERO DEL SURESTE S.A. DE C.V.', 'alias' => 'ACERO DEL SURESTE', 'contacto' => 'Luis Méndez', 'correo' => 'ventas@acerosureste.demo', 'telefono' => '9931112233', 'calle' => 'Carretera Federal', 'municipio' => 'CENTRO', 'estado' => 'TABASCO'],
            ['RFC' => 'MTA900202YYY', 'razon_social' => 'MATERIALES TABASCO S.A. DE C.V.', 'alias' => 'MATERIALES TABASCO', 'contacto' => 'Rosa Jiménez', 'correo' => 'cotizaciones@mattab.demo', 'telefono' => '9934445566', 'calle' => 'Av. Universidad', 'municipio' => 'COMALCALCO', 'estado' => 'TABASCO'],
            ['RFC' => 'BAR800928HX8', 'razon_social' => 'BARMEX S.A DE C.V', 'alias' => 'BARMEX', 'contacto' => 'ALEJANDRO ROSARIO', 'telefono' => '8116609551', 'calle' => 'ANTIGUO CAMINO A MINERA DEL NORTE', 'municipio' => 'SANTA CATARINA', 'estado' => 'NUEVO LEON'],
            ['RFC' => 'DSO210204B48', 'razon_social' => 'DRILLMAT SOLUTIONS S.A DE C.V', 'alias' => 'DRILLMAT', 'contacto' => 'RUBEN REYES RODRIGUEZ', 'telefono' => '9331351448', 'calle' => 'EJIDO MARIN SN', 'municipio' => 'CENTRO', 'estado' => 'TABASCO'],
            ['RFC' => 'EIA151016SS0', 'razon_social' => 'ENERGY INDUSTRY & CHEMICAL SOLUTIONS S.A DE C.V', 'alias' => 'ENERGY INDUSTRY', 'contacto' => 'CESAR SOLER', 'telefono' => '9932293383', 'calle' => 'LANGOSTURA 503', 'municipio' => 'CD MADERO', 'estado' => 'TAMAULIPAS', 'cp' => '89519'],
            ['RFC' => 'USE180810E56', 'razon_social' => 'UG SERVICES ENERGY SOLUTIONS S.A DE C.V', 'alias' => 'UG SERVICES', 'contacto' => 'IVAN ULLOA', 'telefono' => '9933614638', 'calle' => 'CIRCUITO FLORENCIA', 'num_int' => '27', 'num_ext' => '4', 'municipio' => 'NACAJUCA', 'estado' => 'TABASCO'],
            ['RFC' => 'XAXX010101000', 'razon_social' => 'ObraLink Construcciones S.A. de C.V.', 'alias' => 'ObraLink', 'contacto' => 'JUAN JOSE ANTONIO ZUÑIGA', 'correo' => 'contacto@obralink.demo', 'telefono' => '(993) 359 0674', 'calle' => 'Cerrada de los tucanes', 'num_ext' => '3', 'colonia' => 'Primero de mayo centro', 'municipio' => 'Comalcalco', 'estado' => 'Tabasco', 'cp' => '86528'],
        ];

        foreach ($proveedores as $prov) {
            Proveedor::query()->updateOrCreate(
                ['RFC' => $prov['RFC']],
                [
                    'razon_social' => $prov['razon_social'],
                    'alias' => $prov['alias'],
                    'tipo_pago' => 'Contado',
                    'id_moneda' => $monedaId,
                    'contacto' => $prov['contacto'],
                    'correo' => $prov['correo'] ?? null,
                    'telefono' => $prov['telefono'] ?? null,
                    'id_tipo' => 1,
                    'status' => 1,
                    'calle' => $prov['calle'] ?? null,
                    'num_int' => $prov['num_int'] ?? null,
                    'num_ext' => $prov['num_ext'] ?? null,
                    'colonia' => $prov['colonia'] ?? null,
                    'municipio' => $prov['municipio'] ?? null,
                    'estado' => $prov['estado'] ?? null,
                    'cp' => $prov['cp'] ?? null,
                ]
            );
        }

        $unidadSaco = Unidad::query()->where('unidad', 'SACO')->value('id_unidad');
        $unidadTambor = Unidad::query()->where('unidad', 'TAMBOR')->value('id_unidad');
        $unidadTote = Unidad::query()->where('unidad', 'TOTE')->value('id_unidad');
        $provUg = Proveedor::query()->where('alias', 'UG SERVICES')->value('id_proveedor');
        $provDrill = Proveedor::query()->where('alias', 'DRILLMAT')->value('id_proveedor');
        $provEnergy = Proveedor::query()->where('alias', 'ENERGY INDUSTRY')->value('id_proveedor');
        $depAlmacen = (string) Departamento::query()->where('departamento_general', 'almacen')->value('id_departamento');

        $productos = [
            ['clv_producto' => 'VOS-ALM001', 'nombre' => 'CAL HIDRATADA', 'presentacion' => '25 KILOGRAMOS', 'id_unidad' => $unidadSaco, 'id_proveedor' => $provUg],
            ['clv_producto' => 'VOS-ALM002', 'nombre' => 'GRAFITO AMORFO MALLA 200', 'presentacion' => '22.7 KILOGRAMOS', 'id_unidad' => $unidadSaco, 'id_proveedor' => $provDrill],
            ['clv_producto' => 'VOS-ALM003', 'nombre' => 'ASFALTO SULFONADO', 'presentacion' => '22.7 KILOGRAMOS', 'id_unidad' => $unidadSaco, 'id_proveedor' => $provDrill],
            ['clv_producto' => 'VOS-ALM004', 'nombre' => 'BACTERICIDA', 'presentacion' => '200 LITROS', 'id_unidad' => $unidadTambor, 'id_proveedor' => $provEnergy],
            ['clv_producto' => 'VOS-ALM005', 'nombre' => 'CLORURO DE CALCIO', 'presentacion' => '36.3 KILOGRAMOS', 'id_unidad' => $unidadSaco, 'id_proveedor' => $provUg],
            ['clv_producto' => 'VOS-ALM006', 'nombre' => 'CARBONATO DE CALCIO FINO', 'presentacion' => '50 KILOGRAMOS', 'id_unidad' => $unidadSaco, 'id_proveedor' => $provUg],
            ['clv_producto' => 'VOS-ALM009', 'nombre' => 'PHPA LIQUIDA', 'presentacion' => '1000 LITROS', 'id_unidad' => $unidadTote, 'id_proveedor' => $provEnergy],
            ['clv_producto' => 'VOS-ALM010', 'nombre' => 'GILSONITA SOLIDA', 'presentacion' => '25 KILOGRAMOS', 'id_unidad' => $unidadSaco, 'id_proveedor' => $provDrill],
        ];

        foreach ($productos as $p) {
            $producto = Producto::query()->updateOrCreate(
                ['clv_producto' => $p['clv_producto']],
                [
                    'nombre' => $p['nombre'],
                    'presentacion' => $p['presentacion'],
                    'id_unidad' => $p['id_unidad'],
                    'id_proveedor' => $p['id_proveedor'],
                    'id_moneda' => $monedaId,
                    'id_tipo_producto' => 1,
                    'costo' => 100,
                    'p_u' => 150,
                    'status' => 1,
                    'departamento' => $depAlmacen,
                    'registrado' => now(),
                    'modificado' => now(),
                ]
            );

            Inventario::query()->updateOrCreate(
                ['id_producto' => $producto->id_producto],
                ['cantidad' => 120, 'ubicacion' => 'Almacén principal', 'status' => 1]
            );
        }

        $map = [
            'ventas@obralink.demo' => 'ventas',
            'compras@obralink.demo' => 'compras',
            'almacen@obralink.demo' => 'almacen',
            'produccion@obralink.demo' => 'produccion',
            'contabilidad@obralink.demo' => 'contabilidad',
            'direccion@obralink.demo' => 'direccion_general',
            'logistica@obralink.demo' => 'logistica',
            'laboratorio@obralink.demo' => 'laboratorio',
            'calidad@obralink.demo' => 'calidad',
            'rh@obralink.demo' => 'recursos_humanos',
            'recepcion@obralink.demo' => 'recepcion',
            'mantenimiento@obralink.demo' => 'mantenimiento',
        ];

        foreach ($map as $email => $clave) {
            $depId = Departamento::query()->where('departamento_general', $clave)->value('id_departamento');
            User::query()->where('email', $email)->update(['departamento_id' => $depId]);
        }
    }
}
