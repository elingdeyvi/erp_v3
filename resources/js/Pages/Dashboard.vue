<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BsModal from '@/Components/BsModal.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { usePermissions } from '@/composables/usePermissions';

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
});

const { can } = usePermissions();
const showSoon = ref(false);
const soonTitle = ref('');
const soonBody = ref('');

const stages = computed(() => [
    {
        paso: 1,
        fase: 'PROVEEDORES',
        titulo: 'Proveedores e insumos',
        desc: 'Materiales, consumibles, equipos y servicios',
        status: 'activo',
        icon: 'fa-truck-field',
        metrics: [
            { label: 'Proveedores', value: props.stats.proveedores ?? 0 },
            { label: 'Productos', value: props.stats.productos ?? 0 },
        ],
        href: can('proveedores.view') || can('proveedores.*') ? route('admin.proveedores.index') : null,
        links: [
            { label: 'Proveedores', show: can('proveedores.view') || can('proveedores.*'), route: 'admin.proveedores.index' },
            { label: 'Productos', show: can('productos.view') || can('productos.*'), route: 'admin.productos.index' },
        ],
    },
    {
        paso: 2,
        fase: 'COMPRAS',
        titulo: 'Compras y abastecimiento',
        desc: 'Solicitud → Cotización → OC → recepción / pago',
        status: 'activo',
        icon: 'fa-cart-shopping',
        metrics: [
            { label: 'Requisiciones', value: props.stats.requisiciones ?? 0 },
            { label: 'Cotizaciones', value: props.stats.cotizaciones ?? 0 },
            { label: 'OC pago pend.', value: props.stats.oc_pago_pendiente ?? 0 },
        ],
        href: can('requisiciones.view') ? route('admin.requisiciones.index') : null,
        links: [
            { label: 'Requisiciones', show: can('requisiciones.view'), route: 'admin.requisiciones.index' },
            { label: 'Cotizaciones', show: can('cotizaciones.view') || can('cotizaciones.manage'), route: 'admin.cotizaciones.index' },
            { label: 'Órdenes compra', show: can('ordenes_compras.view'), route: 'admin.ordenes-compras.index' },
            { label: 'Entradas', show: can('entradas.view'), route: 'admin.entradas.index' },
        ],
    },
    {
        paso: 3,
        fase: 'TRANSPORTE',
        titulo: 'Logística y transporte',
        desc: 'Rutas, tiempos, combustible, entregas',
        status: 'proximamente',
        icon: 'fa-route',
        metrics: [],
        soon: 'Seguimiento de rutas, combustible y entregas forma parte de Fase 2.2.',
    },
    {
        paso: 4,
        fase: 'ALMACÉN',
        titulo: 'Almacén y frente',
        desc: 'Recibir · verificar · registrar · despachar',
        status: 'activo',
        icon: 'fa-warehouse',
        metrics: [
            { label: 'Inventario', value: props.stats.inventario ?? 0 },
            { label: 'Stock bajo', value: props.stats.stock_bajo ?? 0 },
            { label: 'Salidas', value: props.stats.salidas ?? 0 },
        ],
        href: can('inventario.view') ? route('admin.inventario.index') : null,
        links: [
            { label: 'Inventario', show: can('inventario.view'), route: 'admin.inventario.index' },
            { label: 'Entradas', show: can('entradas.view'), route: 'admin.entradas.index' },
            { label: 'Salidas', show: can('salidas.view'), route: 'admin.salidas.index' },
        ],
    },
    {
        paso: 5,
        fase: 'EJECUCIÓN',
        titulo: 'Ejecución operativa',
        desc: 'Avance físico de obra / proyecto',
        status: 'activo',
        icon: 'fa-helmet-safety',
        metrics: [
            { label: 'Proyectos', value: props.stats.proyectos ?? 0 },
            { label: 'Activos', value: props.stats.proyectos_activos ?? 0 },
            { label: 'Avance prom.', value: `${props.stats.avance_promedio ?? 0}%` },
        ],
        href: can('proyectos.view') || can('proyectos.manage') ? route('admin.proyectos.index') : null,
        links: [
            { label: 'Proyectos / Obra', show: can('proyectos.view') || can('proyectos.manage'), route: 'admin.proyectos.index' },
            { label: 'Centros de costo', show: can('catalogos.manage'), route: 'admin.centro-costos.index' },
        ],
    },
    {
        paso: 6,
        fase: 'CALIDAD',
        titulo: 'Supervisión y calidad',
        desc: 'Calidad, seguridad y especificaciones',
        status: 'proximamente',
        icon: 'fa-clipboard-check',
        metrics: [],
        soon: 'Control de calidad documental y supervisión continua en Fase 2.3.',
    },
    {
        paso: 7,
        fase: 'CLIENTE',
        titulo: 'Entrega y evaluación',
        desc: 'Calidad · tiempo · costo · avance',
        status: 'activo',
        icon: 'fa-handshake',
        metrics: [
            { label: 'Clientes', value: props.stats.clientes ?? 0 },
            { label: 'Ventas activas', value: props.stats.ventas_activas ?? 0 },
        ],
        href: can('ventas.view') ? route('admin.ventas.index') : null,
        links: [
            { label: 'Clientes', show: can('clientes.view') || can('clientes.*'), route: 'admin.clientes.index' },
            { label: 'Ventas (RS)', show: can('ventas.view'), route: 'admin.ventas.index' },
        ],
    },
]);

const inversa = [
    { label: 'Reutilización', desc: 'Reasignar sobrante a otro frente/proyecto' },
    { label: 'Devolución', desc: 'Retorno a proveedor (nota de crédito)' },
    { label: 'Reciclaje', desc: 'Procesamiento de residuos' },
    { label: 'Disposición', desc: 'Desecho controlado normativo' },
];

const openStage = (stage) => {
    if (stage.status === 'proximamente' && !stage.links?.some((l) => l.show)) {
        soonTitle.value = stage.titulo;
        soonBody.value = stage.soon || 'Módulo diferido a Fase 2.';
        showSoon.value = true;
        return;
    }
    if (stage.href) {
        router.visit(stage.href);
    }
};
</script>

<template>
    <Head title="Cadena de suministro — ObraLink ERP" />
    <AuthenticatedLayout>
        <template #header>
            <h3 class="mb-0">Cadena de suministro</h3>
        </template>
        <template #breadcrumb>
            <li class="breadcrumb-item"><Link :href="route('dashboard')">Inicio</Link></li>
            <li class="breadcrumb-item active">Panel</li>
        </template>

        <div class="chain-intro card mb-3">
            <div class="card-body py-3">
                <p class="mb-1 fw-semibold">Operación orientada a proyectos</p>
                <p class="mb-0 text-muted small">
                    Cadena coordinada y trazable: proveedores → compras → transporte → almacén → ejecución → calidad → cliente.
                    Mejora continua en cada etapa.
                </p>
            </div>
        </div>

        <div class="chain-pipeline mb-4">
            <button
                v-for="stage in stages"
                :key="stage.paso"
                type="button"
                class="chain-stage"
                :class="[`is-${stage.status}`, { clickable: stage.href || stage.status === 'proximamente' }]"
                @click="openStage(stage)"
            >
                <div class="chain-stage-top">
                    <span class="chain-step">{{ stage.paso }}</span>
                    <span class="chain-badge" :class="`badge-${stage.status}`">
                        {{ stage.status === 'activo' ? 'Activo' : stage.status === 'parcial' ? 'Parcial' : 'Fase 2' }}
                    </span>
                </div>
                <div class="chain-icon"><i class="fa-solid" :class="stage.icon"></i></div>
                <h4 class="chain-title">{{ stage.titulo }}</h4>
                <p class="chain-desc">{{ stage.desc }}</p>
                <div v-if="stage.metrics?.length" class="chain-metrics">
                    <div v-for="m in stage.metrics" :key="m.label" class="chain-metric">
                        <strong>{{ m.value }}</strong>
                        <span>{{ m.label }}</span>
                    </div>
                </div>
                <div v-if="stage.links?.some((l) => l.show)" class="chain-links" @click.stop>
                    <Link
                        v-for="l in stage.links.filter((x) => x.show)"
                        :key="l.route"
                        :href="route(l.route)"
                        class="chain-link"
                    >
                        {{ l.label }}
                    </Link>
                </div>
            </button>
        </div>

        <h5 class="mb-2">Logística inversa</h5>
        <p class="text-muted small mb-3">Materiales sobrantes y residuos — disponible en Fase 2.</p>
        <div class="row g-3 mb-4">
            <div v-for="item in inversa" :key="item.label" class="col-md-6 col-lg-3">
                <div class="chain-inverse card h-100">
                    <div class="card-body">
                        <span class="badge text-bg-secondary mb-2">Próximamente</span>
                        <h6 class="mb-1">{{ item.label }}</h6>
                        <p class="small text-muted mb-0">{{ item.desc }}</p>
                    </div>
                </div>
            </div>
        </div>

        <BsModal v-model:show="showSoon" :title="soonTitle" size="sm">
            <p class="mb-0">{{ soonBody }}</p>
            <template #footer>
                <button type="button" class="btn btn-primary" @click="showSoon = false">Entendido</button>
            </template>
        </BsModal>
    </AuthenticatedLayout>
</template>
