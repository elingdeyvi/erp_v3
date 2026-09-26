<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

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

const showConfirm = ref(false);
const processing = ref(false);
const pendingAction = ref(null);

const askAction = (title, message, routeName) => {
    pendingAction.value = { title, message, routeName };
    showConfirm.value = true;
};

const askDelete = () => {
    pendingAction.value = {
        title: 'Eliminar venta',
        message: '¿Eliminar este requerimiento de venta?',
        routeName: null,
        delete: true,
    };
    showConfirm.value = true;
};

const confirmPending = () => {
    if (!pendingAction.value) return;
    processing.value = true;
    const opts = {
        preserveScroll: true,
        onFinish: () => {
            processing.value = false;
            showConfirm.value = false;
            pendingAction.value = null;
        },
    };
    if (pendingAction.value.delete) {
        router.delete(route('admin.ventas.destroy', props.venta.id), opts);
        return;
    }
    router.post(route(pendingAction.value.routeName, props.venta.id), {}, opts);
};

const badge = (ok) => (ok ? 'text-bg-success' : 'text-bg-secondary');
</script>
<template>
    <Head :title="`Venta #${venta.id}`" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Venta #{{ venta.id }}</h3></template>
        <div class="mb-3 d-flex flex-wrap gap-2">
            <Link v-if="canUpdate" :href="route('admin.ventas.edit', venta.id)" class="btn btn-primary btn-sm">Editar</Link>
            <button
                v-if="canEnviarProduccion"
                class="btn btn-outline-success btn-sm"
                @click="askAction('Enviar a producción', '¿Enviar este requerimiento a producción?', 'admin.ventas.enviar-produccion')"
            >Enviar producción</button>
            <button
                v-if="canEnviarAlmacen"
                class="btn btn-outline-success btn-sm"
                @click="askAction('Enviar a almacén', '¿Enviar este requerimiento a almacén?', 'admin.ventas.enviar-almacen')"
            >Enviar almacén</button>
            <button
                v-if="canEnviarLaboratorio"
                class="btn btn-outline-success btn-sm"
                @click="askAction('Enviar a laboratorio', '¿Enviar este requerimiento a laboratorio?', 'admin.ventas.enviar-laboratorio')"
            >Enviar laboratorio</button>
            <button
                v-if="canEnviarLogistica"
                class="btn btn-outline-success btn-sm"
                @click="askAction('Enviar a logística', '¿Enviar este requerimiento a logística?', 'admin.ventas.enviar-logistica')"
            >Enviar logística</button>
            <button
                v-if="canEnviarContabilidad"
                class="btn btn-outline-success btn-sm"
                @click="askAction('Enviar a contabilidad', '¿Enviar este requerimiento a contabilidad?', 'admin.ventas.enviar-contabilidad')"
            >Enviar contabilidad</button>
            <button
                v-if="canFinalizar"
                class="btn btn-success btn-sm"
                @click="askAction('Finalizar', '¿Finalizar este requerimiento de venta?', 'admin.ventas.finalizar')"
            >Finalizar</button>
            <button v-if="canDelete" class="btn btn-danger btn-sm" @click="askDelete">Eliminar</button>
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

        <ConfirmModal
            v-model:show="showConfirm"
            :title="pendingAction?.title ?? 'Confirmar'"
            :message="pendingAction?.message ?? '¿Desea continuar?'"
            :confirm-text="pendingAction?.delete ? 'Eliminar' : 'Confirmar'"
            :confirm-class="pendingAction?.delete ? 'btn-danger' : 'btn-primary'"
            :processing="processing"
            @confirm="confirmPending"
        />
    </AuthenticatedLayout>
</template>
