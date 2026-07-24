<script setup>
import { computed, onMounted, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { usePermissions } from '@/composables/usePermissions';

const page = usePage();
const { can } = usePermissions();
const user = computed(() => page.props.auth.user);
const flashSuccess = computed(() => page.props.flash?.success);
const flashError = computed(() => page.props.flash?.error);
const avatarUrl = computed(
    () =>
        `https://ui-avatars.com/api/?name=${encodeURIComponent(user.value?.name || 'U')}&background=0D6EFD&color=fff`,
);
const avatarLightUrl = computed(
    () =>
        `https://ui-avatars.com/api/?name=${encodeURIComponent(user.value?.name || 'U')}&background=ffffff&color=0D6EFD`,
);
const sidebarOpen = ref(true);

const toggleSidebar = () => {
    document.body.classList.toggle('sidebar-collapse');
    sidebarOpen.value = !sidebarOpen.value;
};

onMounted(() => {
    document.body.classList.add('layout-fixed', 'sidebar-expand-lg', 'bg-body-tertiary');
});

const isActive = (names) => {
    const current = route().current();
    return names.some((name) => current === name || current?.startsWith(`${name}.`) || current?.startsWith(name));
};
</script>

<template>
    <div class="app-wrapper">
        <nav class="app-header navbar navbar-expand bg-body border-bottom">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="#" role="button" @click.prevent="toggleSidebar">
                            <i class="fa-solid fa-bars"></i>
                        </a>
                    </li>
                    <li class="nav-item d-none d-md-block">
                        <Link :href="route('dashboard')" class="nav-link">Inicio</Link>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img :src="avatarUrl" class="user-image rounded-circle shadow" alt="User" width="32" height="32" />
                            <span class="d-none d-md-inline">{{ user?.name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <li class="user-header text-bg-primary">
                                <img :src="avatarLightUrl" class="rounded-circle shadow" alt="User" />
                                <p>
                                    {{ user?.name }}
                                    <small>{{ user?.email }}</small>
                                </p>
                            </li>
                            <li class="user-footer">
                                <Link :href="route('profile.edit')" class="btn btn-default btn-flat">Perfil</Link>
                                <Link :href="route('logout')" method="post" as="button" class="btn btn-default btn-flat float-end">
                                    Salir
                                </Link>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <Link :href="route('dashboard')" class="brand-link d-flex align-items-center gap-2">
                    <img src="/branding/logo.png" alt="VERTAB" class="brand-logo" />
                    <span class="brand-text app-brand-text">VERTAB ERP</span>
                </Link>
            </div>

            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" data-accordion="false">
                        <li class="nav-header">PRINCIPAL</li>
                        <li v-if="can('dashboard.view')" class="nav-item">
                            <Link :href="route('dashboard')" class="nav-link" :class="{ active: isActive(['dashboard']) }">
                                <i class="nav-icon fa-solid fa-gauge-high"></i>
                                <p>Dashboard</p>
                            </Link>
                        </li>

                        <template v-if="can('clientes.view') || can('productos.view') || can('proveedores.view') || can('unidades.view') || can('departamentos.view') || can('catalogos.manage')">
                            <li class="nav-header">CATÁLOGOS</li>
                            <li v-if="can('clientes.view') || can('clientes.*')" class="nav-item">
                                <Link :href="route('admin.clientes.index')" class="nav-link" :class="{ active: isActive(['admin.clientes']) }">
                                    <i class="nav-icon fa-solid fa-building"></i>
                                    <p>Clientes</p>
                                </Link>
                            </li>
                            <li v-if="can('productos.view') || can('productos.*')" class="nav-item">
                                <Link :href="route('admin.productos.index')" class="nav-link" :class="{ active: isActive(['admin.productos']) }">
                                    <i class="nav-icon fa-solid fa-box"></i>
                                    <p>Productos</p>
                                </Link>
                            </li>
                            <li v-if="can('proveedores.view') || can('proveedores.*')" class="nav-item">
                                <Link :href="route('admin.proveedores.index')" class="nav-link" :class="{ active: isActive(['admin.proveedores']) }">
                                    <i class="nav-icon fa-solid fa-truck"></i>
                                    <p>Proveedores</p>
                                </Link>
                            </li>
                            <li v-if="can('unidades.view') || can('unidades.*')" class="nav-item">
                                <Link :href="route('admin.unidades.index')" class="nav-link" :class="{ active: isActive(['admin.unidades']) }">
                                    <i class="nav-icon fa-solid fa-ruler"></i>
                                    <p>Unidades</p>
                                </Link>
                            </li>
                            <li v-if="can('departamentos.view') || can('departamentos.*') || can('catalogos.manage')" class="nav-item">
                                <Link :href="route('admin.departamentos.index')" class="nav-link" :class="{ active: isActive(['admin.departamentos']) }">
                                    <i class="nav-icon fa-solid fa-sitemap"></i>
                                    <p>Departamentos</p>
                                </Link>
                            </li>
                            <li v-if="can('catalogos.manage')" class="nav-item">
                                <Link :href="route('admin.ivas.index')" class="nav-link" :class="{ active: isActive(['admin.ivas']) }">
                                    <i class="nav-icon fa-solid fa-percent"></i>
                                    <p>IVAs</p>
                                </Link>
                            </li>
                            <li v-if="can('catalogos.manage')" class="nav-item">
                                <Link :href="route('admin.monedas.index')" class="nav-link" :class="{ active: isActive(['admin.monedas']) }">
                                    <i class="nav-icon fa-solid fa-coins"></i>
                                    <p>Monedas</p>
                                </Link>
                            </li>
                            <li v-if="can('catalogos.manage')" class="nav-item">
                                <Link :href="route('admin.centro-costos.index')" class="nav-link" :class="{ active: isActive(['admin.centro-costos']) }">
                                    <i class="nav-icon fa-solid fa-diagram-project"></i>
                                    <p>Centros de costo</p>
                                </Link>
                            </li>
                            <li v-if="can('catalogos.manage')" class="nav-item">
                                <Link :href="route('admin.configuracion.index')" class="nav-link" :class="{ active: isActive(['admin.configuracion']) }">
                                    <i class="nav-icon fa-solid fa-sliders"></i>
                                    <p>Configuración</p>
                                </Link>
                            </li>
                        </template>

                        <template v-if="can('ventas.view') || can('requisiciones.view') || can('ordenes_compras.view')">
                            <li class="nav-header">OPERACIONES</li>
                            <li v-if="can('ventas.view')" class="nav-item">
                                <Link :href="route('admin.ventas.index')" class="nav-link" :class="{ active: isActive(['admin.ventas']) }">
                                    <i class="nav-icon fa-solid fa-file-invoice-dollar"></i>
                                    <p>Ventas (RS)</p>
                                </Link>
                            </li>
                            <li v-if="can('requisiciones.view')" class="nav-item">
                                <Link :href="route('admin.requisiciones.index')" class="nav-link" :class="{ active: isActive(['admin.requisiciones']) }">
                                    <i class="nav-icon fa-solid fa-clipboard-list"></i>
                                    <p>Requisiciones</p>
                                </Link>
                            </li>
                            <li v-if="can('ordenes_compras.view')" class="nav-item">
                                <Link :href="route('admin.ordenes-compras.index')" class="nav-link" :class="{ active: isActive(['admin.ordenes-compras']) }">
                                    <i class="nav-icon fa-solid fa-cart-shopping"></i>
                                    <p>Órdenes de compra</p>
                                </Link>
                            </li>
                        </template>

                        <template v-if="can('inventario.view') || can('entradas.view') || can('salidas.view')">
                            <li class="nav-header">ALMACÉN</li>
                            <li v-if="can('inventario.view')" class="nav-item">
                                <Link :href="route('admin.inventario.index')" class="nav-link" :class="{ active: isActive(['admin.inventario']) }">
                                    <i class="nav-icon fa-solid fa-warehouse"></i>
                                    <p>Inventario</p>
                                </Link>
                            </li>
                            <li v-if="can('entradas.view')" class="nav-item">
                                <Link :href="route('admin.entradas.index')" class="nav-link" :class="{ active: isActive(['admin.entradas']) }">
                                    <i class="nav-icon fa-solid fa-arrow-down"></i>
                                    <p>Entradas</p>
                                </Link>
                            </li>
                            <li v-if="can('salidas.view')" class="nav-item">
                                <Link :href="route('admin.salidas.index')" class="nav-link" :class="{ active: isActive(['admin.salidas']) }">
                                    <i class="nav-icon fa-solid fa-arrow-up"></i>
                                    <p>Salidas</p>
                                </Link>
                            </li>
                        </template>

                        <li class="nav-header">CUENTA</li>
                        <li class="nav-item">
                            <Link :href="route('profile.edit')" class="nav-link" :class="{ active: isActive(['profile.edit']) }">
                                <i class="nav-icon fa-solid fa-user-gear"></i>
                                <p>Perfil</p>
                            </Link>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <main class="app-main">
            <div v-if="flashSuccess" class="alert alert-success m-3 mb-0">{{ flashSuccess }}</div>
            <div v-if="flashError" class="alert alert-danger m-3 mb-0">{{ flashError }}</div>

            <div class="app-content-header" v-if="$slots.header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <slot name="header" />
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end" v-if="$slots.breadcrumb">
                                <slot name="breadcrumb" />
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <slot />
                </div>
            </div>
        </main>

        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline">Laravel 12 · Vue 3 · AdminLTE · Fase 1</div>
            <strong>
                Copyright &copy; {{ new Date().getFullYear() }}
                <a href="#">VERTAB ERP</a>.
            </strong>
        </footer>
    </div>
</template>
