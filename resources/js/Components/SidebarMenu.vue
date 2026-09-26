<script setup>
/**
 * Menú por fases de la cadena de suministro + catálogos + administración.
 */
import { computed, reactive, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { usePermissions } from '@/composables/usePermissions';

const { can } = usePermissions();
const page = usePage();

const isActive = (names) => {
    const current = route().current();
    return names.some((name) => current === name || current?.startsWith(`${name}.`) || current?.startsWith(name));
};

const linkActive = (names) => (isActive(names) ? 'active' : '');

const open = reactive({
    proveedores: false,
    compras: false,
    almacen: false,
    ejecucion: false,
    cliente: false,
    catalogos: false,
});

const syncOpenFromRoute = () => {
    if (isActive(['admin.proveedores', 'admin.productos'])) open.proveedores = true;
    if (isActive(['admin.requisiciones', 'admin.ordenes-compras', 'admin.cotizaciones'])) open.compras = true;
    if (isActive(['admin.inventario', 'admin.entradas', 'admin.salidas'])) open.almacen = true;
    if (isActive(['admin.proyectos'])) open.ejecucion = true;
    if (isActive(['admin.clientes', 'admin.ventas'])) open.cliente = true;
    if (
        isActive([
            'admin.unidades',
            'admin.departamentos',
            'admin.ivas',
            'admin.monedas',
            'admin.centro-costos',
            'admin.configuracion',
        ])
    ) {
        open.catalogos = true;
    }
};

syncOpenFromRoute();
watch(() => page.url, syncOpenFromRoute);

const toggle = (key) => {
    open[key] = !open[key];
};

const showProveedores = computed(
    () => can('proveedores.view') || can('proveedores.*') || can('productos.view') || can('productos.*'),
);
const showCompras = computed(
    () => can('requisiciones.view') || can('ordenes_compras.view') || can('cotizaciones.view') || can('cotizaciones.manage'),
);
const showAlmacen = computed(() => can('inventario.view') || can('entradas.view') || can('salidas.view'));
const showEjecucion = computed(() => can('proyectos.view') || can('proyectos.manage'));
const showCliente = computed(() => can('clientes.view') || can('clientes.*') || can('ventas.view'));
const showCatalogos = computed(
    () =>
        can('unidades.view') ||
        can('unidades.*') ||
        can('departamentos.view') ||
        can('departamentos.*') ||
        can('catalogos.manage'),
);
const showAdmin = computed(() => can('admin.users'));
const showEmpresa = computed(() => !!page.props.auth?.user?.can_manage_empresa);
</script>

<template>
    <ul class="nav sidebar-menu flex-column" role="navigation">
        <li class="nav-header">PRINCIPAL</li>
        <li v-if="can('dashboard.view')" class="nav-item">
            <Link :href="route('dashboard')" class="nav-link" :class="linkActive(['dashboard'])">
                <i class="nav-icon fa-solid fa-gauge-high"></i>
                <p>Cadena / Panel</p>
            </Link>
        </li>

        <li class="nav-header">CADENA DE SUMINISTRO</li>

        <li v-if="showProveedores" class="nav-item" :class="{ 'menu-open': open.proveedores }">
            <a
                href="#"
                class="nav-link"
                :class="linkActive(['admin.proveedores', 'admin.productos'])"
                @click.prevent="toggle('proveedores')"
            >
                <i class="nav-icon fa-solid fa-truck-field"></i>
                <p>
                    1. Proveedores
                    <i class="nav-arrow fa-solid fa-angle-right"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li v-if="can('proveedores.view') || can('proveedores.*')" class="nav-item">
                    <Link :href="route('admin.proveedores.index')" class="nav-link" :class="linkActive(['admin.proveedores'])">
                        <i class="nav-icon fa-solid fa-truck"></i>
                        <p>Proveedores</p>
                    </Link>
                </li>
                <li v-if="can('productos.view') || can('productos.*')" class="nav-item">
                    <Link :href="route('admin.productos.index')" class="nav-link" :class="linkActive(['admin.productos'])">
                        <i class="nav-icon fa-solid fa-box"></i>
                        <p>Productos / insumos</p>
                    </Link>
                </li>
            </ul>
        </li>

        <li v-if="showCompras" class="nav-item" :class="{ 'menu-open': open.compras }">
            <a
                href="#"
                class="nav-link"
                :class="linkActive(['admin.requisiciones', 'admin.ordenes-compras', 'admin.cotizaciones'])"
                @click.prevent="toggle('compras')"
            >
                <i class="nav-icon fa-solid fa-cart-shopping"></i>
                <p>
                    2. Compras
                    <i class="nav-arrow fa-solid fa-angle-right"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li v-if="can('requisiciones.view')" class="nav-item">
                    <Link :href="route('admin.requisiciones.index')" class="nav-link" :class="linkActive(['admin.requisiciones'])">
                        <i class="nav-icon fa-solid fa-clipboard-list"></i>
                        <p>Requisiciones</p>
                    </Link>
                </li>
                <li v-if="can('cotizaciones.view') || can('cotizaciones.manage')" class="nav-item">
                    <Link :href="route('admin.cotizaciones.index')" class="nav-link" :class="linkActive(['admin.cotizaciones'])">
                        <i class="nav-icon fa-solid fa-file-signature"></i>
                        <p>Cotizaciones</p>
                    </Link>
                </li>
                <li v-if="can('ordenes_compras.view')" class="nav-item">
                    <Link :href="route('admin.ordenes-compras.index')" class="nav-link" :class="linkActive(['admin.ordenes-compras'])">
                        <i class="nav-icon fa-solid fa-file-invoice"></i>
                        <p>Órdenes de compra</p>
                    </Link>
                </li>
            </ul>
        </li>

        <li v-if="showAlmacen" class="nav-item" :class="{ 'menu-open': open.almacen }">
            <a
                href="#"
                class="nav-link"
                :class="linkActive(['admin.inventario', 'admin.entradas', 'admin.salidas'])"
                @click.prevent="toggle('almacen')"
            >
                <i class="nav-icon fa-solid fa-warehouse"></i>
                <p>
                    4. Almacén
                    <i class="nav-arrow fa-solid fa-angle-right"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li v-if="can('inventario.view')" class="nav-item">
                    <Link :href="route('admin.inventario.index')" class="nav-link" :class="linkActive(['admin.inventario'])">
                        <i class="nav-icon fa-solid fa-boxes-stacked"></i>
                        <p>Inventario</p>
                    </Link>
                </li>
                <li v-if="can('entradas.view')" class="nav-item">
                    <Link :href="route('admin.entradas.index')" class="nav-link" :class="linkActive(['admin.entradas'])">
                        <i class="nav-icon fa-solid fa-arrow-down"></i>
                        <p>Entradas</p>
                    </Link>
                </li>
                <li v-if="can('salidas.view')" class="nav-item">
                    <Link :href="route('admin.salidas.index')" class="nav-link" :class="linkActive(['admin.salidas'])">
                        <i class="nav-icon fa-solid fa-arrow-up"></i>
                        <p>Salidas a frente</p>
                    </Link>
                </li>
            </ul>
        </li>

        <li v-if="showEjecucion" class="nav-item" :class="{ 'menu-open': open.ejecucion }">
            <a
                href="#"
                class="nav-link"
                :class="linkActive(['admin.proyectos'])"
                @click.prevent="toggle('ejecucion')"
            >
                <i class="nav-icon fa-solid fa-helmet-safety"></i>
                <p>
                    5. Ejecución
                    <i class="nav-arrow fa-solid fa-angle-right"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <Link :href="route('admin.proyectos.index')" class="nav-link" :class="linkActive(['admin.proyectos'])">
                        <i class="nav-icon fa-solid fa-diagram-project"></i>
                        <p>Proyectos / Obra</p>
                    </Link>
                </li>
            </ul>
        </li>

        <li v-if="showCliente" class="nav-item" :class="{ 'menu-open': open.cliente }">
            <a
                href="#"
                class="nav-link"
                :class="linkActive(['admin.clientes', 'admin.ventas'])"
                @click.prevent="toggle('cliente')"
            >
                <i class="nav-icon fa-solid fa-handshake"></i>
                <p>
                    7. Cliente
                    <i class="nav-arrow fa-solid fa-angle-right"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li v-if="can('clientes.view') || can('clientes.*')" class="nav-item">
                    <Link :href="route('admin.clientes.index')" class="nav-link" :class="linkActive(['admin.clientes'])">
                        <i class="nav-icon fa-solid fa-building"></i>
                        <p>Clientes</p>
                    </Link>
                </li>
                <li v-if="can('ventas.view')" class="nav-item">
                    <Link :href="route('admin.ventas.index')" class="nav-link" :class="linkActive(['admin.ventas'])">
                        <i class="nav-icon fa-solid fa-file-invoice-dollar"></i>
                        <p>Ventas (RS)</p>
                    </Link>
                </li>
            </ul>
        </li>

        <li v-if="showCatalogos" class="nav-item" :class="{ 'menu-open': open.catalogos }">
            <a
                href="#"
                class="nav-link"
                :class="
                    linkActive([
                        'admin.unidades',
                        'admin.departamentos',
                        'admin.ivas',
                        'admin.monedas',
                        'admin.centro-costos',
                        'admin.configuracion',
                    ])
                "
                @click.prevent="toggle('catalogos')"
            >
                <i class="nav-icon fa-solid fa-folder-tree"></i>
                <p>
                    Catálogos
                    <i class="nav-arrow fa-solid fa-angle-right"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li v-if="can('unidades.view') || can('unidades.*')" class="nav-item">
                    <Link :href="route('admin.unidades.index')" class="nav-link" :class="linkActive(['admin.unidades'])">
                        <i class="nav-icon fa-solid fa-ruler"></i>
                        <p>Unidades</p>
                    </Link>
                </li>
                <li v-if="can('departamentos.view') || can('departamentos.*') || can('catalogos.manage')" class="nav-item">
                    <Link :href="route('admin.departamentos.index')" class="nav-link" :class="linkActive(['admin.departamentos'])">
                        <i class="nav-icon fa-solid fa-sitemap"></i>
                        <p>Departamentos</p>
                    </Link>
                </li>
                <li v-if="can('catalogos.manage')" class="nav-item">
                    <Link :href="route('admin.ivas.index')" class="nav-link" :class="linkActive(['admin.ivas'])">
                        <i class="nav-icon fa-solid fa-percent"></i>
                        <p>IVAs</p>
                    </Link>
                </li>
                <li v-if="can('catalogos.manage')" class="nav-item">
                    <Link :href="route('admin.monedas.index')" class="nav-link" :class="linkActive(['admin.monedas'])">
                        <i class="nav-icon fa-solid fa-coins"></i>
                        <p>Monedas</p>
                    </Link>
                </li>
                <li v-if="can('catalogos.manage')" class="nav-item">
                    <Link :href="route('admin.centro-costos.index')" class="nav-link" :class="linkActive(['admin.centro-costos'])">
                        <i class="nav-icon fa-solid fa-diagram-project"></i>
                        <p>Centros de costo</p>
                    </Link>
                </li>
                <li v-if="can('catalogos.manage')" class="nav-item">
                    <Link :href="route('admin.configuracion.index')" class="nav-link" :class="linkActive(['admin.configuracion'])">
                        <i class="nav-icon fa-solid fa-gear"></i>
                        <p>Configuración</p>
                    </Link>
                </li>
            </ul>
        </li>

        <li class="nav-header">ADMINISTRACIÓN</li>
        <li v-if="showEmpresa" class="nav-item">
            <Link :href="route('admin.empresa.edit')" class="nav-link" :class="linkActive(['admin.empresa'])">
                <i class="nav-icon fa-solid fa-palette"></i>
                <p>Apariencia y empresa</p>
            </Link>
        </li>
        <li v-if="showAdmin" class="nav-item">
            <Link :href="route('admin.usuarios.index')" class="nav-link" :class="linkActive(['admin.usuarios'])">
                <i class="nav-icon fa-solid fa-users-gear"></i>
                <p>Usuarios y roles</p>
            </Link>
        </li>
        <li class="nav-item">
            <Link :href="route('profile.edit')" class="nav-link" :class="linkActive(['profile.edit'])">
                <i class="nav-icon fa-solid fa-user-gear"></i>
                <p>Mi perfil</p>
            </Link>
        </li>
    </ul>
</template>
