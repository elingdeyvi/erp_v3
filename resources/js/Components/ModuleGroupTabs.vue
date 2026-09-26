<script setup>
import ModuleTabs from '@/Components/ModuleTabs.vue';
import { computed } from 'vue';
import { usePermissions } from '@/composables/usePermissions';

const { can } = usePermissions();

const props = defineProps({
    /** proveedores | compras | almacen | cliente | catalogos | operaciones (alias compras+cliente legacy) */
    group: { type: String, required: true },
});

const proveedores = computed(() => [
    { label: 'Proveedores', route: 'admin.proveedores.index', match: 'admin.proveedores', icon: 'fa-solid fa-truck', show: can('proveedores.view') || can('proveedores.*') },
    { label: 'Productos', route: 'admin.productos.index', match: 'admin.productos', icon: 'fa-solid fa-box', show: can('productos.view') || can('productos.*') },
]);

const compras = computed(() => [
    { label: 'Requisiciones', route: 'admin.requisiciones.index', match: 'admin.requisiciones', icon: 'fa-solid fa-clipboard-list', show: can('requisiciones.view') },
    { label: 'Cotizaciones', route: 'admin.cotizaciones.index', match: 'admin.cotizaciones', icon: 'fa-solid fa-file-signature', show: can('cotizaciones.view') || can('cotizaciones.manage') },
    { label: 'Órdenes de compra', route: 'admin.ordenes-compras.index', match: 'admin.ordenes-compras', icon: 'fa-solid fa-cart-shopping', show: can('ordenes_compras.view') },
]);

const almacen = computed(() => [
    { label: 'Inventario', route: 'admin.inventario.index', match: 'admin.inventario', icon: 'fa-solid fa-boxes-stacked', show: can('inventario.view') },
    { label: 'Entradas', route: 'admin.entradas.index', match: 'admin.entradas', icon: 'fa-solid fa-arrow-down', show: can('entradas.view') },
    { label: 'Salidas', route: 'admin.salidas.index', match: 'admin.salidas', icon: 'fa-solid fa-arrow-up', show: can('salidas.view') },
]);

const cliente = computed(() => [
    { label: 'Clientes', route: 'admin.clientes.index', match: 'admin.clientes', icon: 'fa-solid fa-building', show: can('clientes.view') || can('clientes.*') },
    { label: 'Ventas (RS)', route: 'admin.ventas.index', match: 'admin.ventas', icon: 'fa-solid fa-file-invoice-dollar', show: can('ventas.view') },
]);

const catalogos = computed(() => [
    { label: 'Unidades', route: 'admin.unidades.index', match: 'admin.unidades', icon: 'fa-solid fa-ruler', show: can('unidades.view') || can('unidades.*') },
    { label: 'Departamentos', route: 'admin.departamentos.index', match: 'admin.departamentos', icon: 'fa-solid fa-sitemap', show: can('departamentos.view') || can('departamentos.*') || can('catalogos.manage') },
    { label: 'IVAs', route: 'admin.ivas.index', match: 'admin.ivas', icon: 'fa-solid fa-percent', show: can('catalogos.manage') },
    { label: 'Monedas', route: 'admin.monedas.index', match: 'admin.monedas', icon: 'fa-solid fa-coins', show: can('catalogos.manage') },
    { label: 'Centros de costo', route: 'admin.centro-costos.index', match: 'admin.centro-costos', icon: 'fa-solid fa-diagram-project', show: can('catalogos.manage') },
    { label: 'Configuración', route: 'admin.configuracion.index', match: 'admin.configuracion', icon: 'fa-solid fa-gear', show: can('catalogos.manage') },
]);

/** Legacy: ventas+req+oc antes juntos */
const operaciones = computed(() => [...compras.value, ...cliente.value.filter((t) => t.match === 'admin.ventas')]);

const tabs = computed(() => {
    if (props.group === 'proveedores') return proveedores.value;
    if (props.group === 'compras' || props.group === 'operaciones') return props.group === 'operaciones' ? operaciones.value : compras.value;
    if (props.group === 'almacen') return almacen.value;
    if (props.group === 'cliente') return cliente.value;
    if (props.group === 'catalogos') return catalogos.value;
    return [];
});
</script>

<template>
    <ModuleTabs :tabs="tabs" />
</template>
