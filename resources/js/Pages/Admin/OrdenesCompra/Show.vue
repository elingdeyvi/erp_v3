<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    orden: { type: Object, required: true },
    canUpdate: Boolean,
    canDelete: Boolean,
    canCancelar: Boolean,
    canFirmarSolicita: Boolean,
    canFirmarAutoriza: Boolean,
    canFirmarGeneral: Boolean,
});

const post = (name) => {
    if (!confirm('¿Confirmar acción?')) return;
    router.post(route(name, props.orden.id_orden_compra));
};

const destroy = () => {
    if (confirm('¿Eliminar orden?')) {
        router.delete(route('admin.ordenes-compras.destroy', props.orden.id_orden_compra));
    }
};

const badge = (ok) => (ok ? 'text-bg-success' : 'text-bg-secondary');
</script>
<template>
    <Head :title="`OC #${orden.id_orden_compra}`" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Orden de compra #{{ orden.id_orden_compra }}</h3></template>
        <div class="mb-3 d-flex flex-wrap gap-2">
            <Link v-if="canUpdate" :href="route('admin.ordenes-compras.edit', orden.id_orden_compra)" class="btn btn-primary btn-sm">Editar</Link>
            <button v-if="canFirmarSolicita" class="btn btn-outline-primary btn-sm" @click="post('admin.ordenes-compras.firmar-solicita')">Firmar solicita</button>
            <button v-if="canFirmarAutoriza" class="btn btn-outline-primary btn-sm" @click="post('admin.ordenes-compras.firmar-autoriza')">Firmar autoriza</button>
            <button v-if="canFirmarGeneral" class="btn btn-outline-primary btn-sm" @click="post('admin.ordenes-compras.firmar-general')">Firmar general</button>
            <button v-if="canCancelar" class="btn btn-warning btn-sm" @click="post('admin.ordenes-compras.cancelar')">Cancelar</button>
            <button v-if="canDelete" class="btn btn-danger btn-sm" @click="destroy">Eliminar</button>
            <Link :href="route('admin.ordenes-compras.index')" class="btn btn-secondary btn-sm">Volver</Link>
        </div>
        <div class="card card-body row mb-3">
            <div class="col-md-3"><strong>Fecha:</strong> {{ orden.fecha }}</div>
            <div class="col-md-3"><strong>Proveedor:</strong> {{ orden.proveedor?.razon_social }}</div>
            <div class="col-md-3"><strong>Depto:</strong> {{ orden.departamento?.departamento }}</div>
            <div class="col-md-3"><strong>Total:</strong> {{ orden.total }}</div>
            <div class="col-md-3"><strong>Subtotal:</strong> {{ orden.subtotal }}</div>
            <div class="col-md-3"><strong>IVA:</strong> {{ orden.iva }}</div>
            <div class="col-md-3"><strong>Status:</strong> {{ orden.status === 0 ? 'Cancelada' : 'Activa' }}</div>
            <div class="col-12 mt-2">
                <span class="badge me-1" :class="badge(!!orden.firma_solicita)">Firma solicita</span>
                <span class="badge me-1" :class="badge(!!orden.firma_autoriza)">Firma autoriza</span>
                <span class="badge me-1" :class="badge(!!orden.firma_general)">Firma general</span>
                <span class="badge" :class="badge(orden.enviar_compra === 'SI')">Enviar compra</span>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Partidas</div>
            <table class="table mb-0">
                <thead><tr><th>Producto</th><th>Cant.</th><th>P.U.</th><th>Importe</th><th>Unidad</th></tr></thead>
                <tbody>
                    <tr v-for="d in orden.detalles" :key="d.id">
                        <td>{{ d.name }}</td>
                        <td>{{ d.cantidad }}</td>
                        <td>{{ d.precio_unitario }}</td>
                        <td>{{ d.importe }}</td>
                        <td>{{ d.id_unidad }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AuthenticatedLayout>
</template>
