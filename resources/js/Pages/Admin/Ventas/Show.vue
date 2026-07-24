<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    venta: { type: Object, required: true },
    canUpdate: { type: Boolean, default: false },
    canDelete: { type: Boolean, default: false },
    canEnviarProduccion: Boolean,
    canEnviarAlmacen: Boolean,
    canEnviarLaboratorio: Boolean,
    canEnviarLogistica: Boolean,
    canEnviarContabilidad: Boolean,
    canFinalizar: Boolean,
});

const post = (name) => {
    if (!confirm('¿Confirmar acción?')) return;
    router.post(route(name, props.venta.id));
};

const destroy = () => {
    if (confirm('¿Eliminar venta?')) {
        router.delete(route('admin.ventas.destroy', props.venta.id));
    }
};

const badge = (ok) => (ok ? 'text-bg-success' : 'text-bg-secondary');
</script>
<template>
    <Head :title="`Venta #${venta.id}`" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Venta #{{ venta.id }}</h3></template>
        <div class="mb-3 d-flex flex-wrap gap-2">
            <Link v-if="canUpdate" :href="route('admin.ventas.edit', venta.id)" class="btn btn-primary btn-sm">Editar</Link>
            <button v-if="canEnviarProduccion" class="btn btn-outline-success btn-sm" @click="post('admin.ventas.enviar-produccion')">Enviar producción</button>
            <button v-if="canEnviarAlmacen" class="btn btn-outline-success btn-sm" @click="post('admin.ventas.enviar-almacen')">Enviar almacén</button>
            <button v-if="canEnviarLaboratorio" class="btn btn-outline-success btn-sm" @click="post('admin.ventas.enviar-laboratorio')">Enviar laboratorio</button>
            <button v-if="canEnviarLogistica" class="btn btn-outline-success btn-sm" @click="post('admin.ventas.enviar-logistica')">Enviar logística</button>
            <button v-if="canEnviarContabilidad" class="btn btn-outline-success btn-sm" @click="post('admin.ventas.enviar-contabilidad')">Enviar contabilidad</button>
            <button v-if="canFinalizar" class="btn btn-success btn-sm" @click="post('admin.ventas.finalizar')">Finalizar</button>
            <button v-if="canDelete" class="btn btn-danger btn-sm" @click="destroy">Eliminar</button>
            <Link :href="route('admin.ventas.index')" class="btn btn-secondary btn-sm">Volver</Link>
        </div>
        <div class="card mb-3">
            <div class="card-body row">
                <div class="col-md-3"><strong>Folio:</strong> {{ venta.folio }}</div>
                <div class="col-md-3"><strong>Fecha:</strong> {{ venta.fecha }}</div>
                <div class="col-md-3"><strong>Cliente:</strong> {{ venta.cliente?.name }}</div>
                <div class="col-md-3"><strong>OC:</strong> {{ venta.oc }}</div>
                <div class="col-md-12 mt-2"><strong>Descripción:</strong> {{ venta.descripcion }}</div>
                <div class="col-md-12 mt-2">
                    <span class="badge me-1" :class="badge(venta.enviar_produccion === 'SI')">Producción</span>
                    <span class="badge me-1" :class="badge(venta.enviar_almacen === 'SI')">Almacén</span>
                    <span class="badge me-1" :class="badge(venta.enviar_laboratorio === 'SI')">Laboratorio</span>
                    <span class="badge me-1" :class="badge(venta.enviar_logistica === 'SI')">Logística</span>
                    <span class="badge me-1" :class="badge(venta.enviar_contabilidad === 'SI')">Contabilidad</span>
                    <span class="badge" :class="badge(venta.finalizado === 'SI')">Finalizado</span>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Partidas</div>
            <table class="table mb-0">
                <thead><tr><th>Producto</th><th>Clave</th><th>Cantidad</th><th>Unidad</th></tr></thead>
                <tbody>
                    <tr v-for="d in venta.detalles" :key="d.id">
                        <td>{{ d.name_producto }}</td>
                        <td>{{ d.clv_producto }}</td>
                        <td>{{ d.cantidad }}</td>
                        <td>{{ d.name_unidad || d.unidad?.unidad }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AuthenticatedLayout>
</template>
