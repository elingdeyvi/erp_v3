<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    requisicion: { type: Object, required: true },
    canUpdate: Boolean,
    canDelete: Boolean,
    canCancelar: Boolean,
    canEnviarCompra: Boolean,
    canAutorizarProduccion: Boolean,
    canFirmarSolicita: Boolean,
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
        title: 'Eliminar requisición',
        message: '¿Eliminar esta requisición?',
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
        router.delete(route('admin.requisiciones.destroy', props.requisicion.id_requisicion), opts);
        return;
    }
    router.post(route(pendingAction.value.routeName, props.requisicion.id_requisicion), {}, opts);
};

const badge = (ok) => (ok ? 'text-bg-success' : 'text-bg-secondary');
const statusLabel = (s) => ({ 0: 'Cancelada', 1: 'Activa', 2: 'En proceso' }[s] ?? s);
</script>
<template>
    <Head :title="`Requisición #${requisicion.id_requisicion}`" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Requisición #{{ requisicion.id_requisicion }}</h3></template>
        <div class="mb-3 d-flex flex-wrap gap-2">
            <Link v-if="canUpdate" :href="route('admin.requisiciones.edit', requisicion.id_requisicion)" class="btn btn-primary btn-sm">Editar</Link>
            <button
                v-if="canFirmarSolicita"
                class="btn btn-outline-primary btn-sm"
                @click="askAction('Firmar solicitud', '¿Registrar firma de solicitud?', 'admin.requisiciones.firmar-solicita')"
            >Firmar solicita</button>
            <button
                v-if="canEnviarCompra"
                class="btn btn-outline-success btn-sm"
                @click="askAction('Enviar a compras', '¿Enviar esta requisición a compras?', 'admin.requisiciones.enviar-compra')"
            >Enviar a compras</button>
            <button
                v-if="canAutorizarProduccion"
                class="btn btn-outline-success btn-sm"
                @click="askAction('Autorizar producción', '¿Autorizar producción para esta requisición?', 'admin.requisiciones.autorizar-produccion')"
            >Autorizar producción</button>
            <button
                v-if="canCancelar"
                class="btn btn-warning btn-sm"
                @click="askAction('Cancelar requisición', '¿Cancelar esta requisición?', 'admin.requisiciones.cancelar')"
            >Cancelar</button>
            <button v-if="canDelete" class="btn btn-danger btn-sm" @click="askDelete">Eliminar</button>
            <Link :href="route('admin.requisiciones.index')" class="btn btn-secondary btn-sm">Volver</Link>
        </div>
        <div class="card mb-3 card-body row">
            <div class="col-md-3"><strong>Fecha:</strong> {{ requisicion.fecha }}</div>
            <div class="col-md-3"><strong>Depto:</strong> {{ requisicion.departamento?.departamento }}</div>
            <div class="col-md-3"><strong>Urgencia:</strong> {{ requisicion.urgencia }}</div>
            <div class="col-md-3"><strong>Estado:</strong> {{ statusLabel(requisicion.status) }}</div>
            <div class="col-12 mt-2"><strong>Comentarios:</strong> {{ requisicion.comentarios }}</div>
            <div class="col-12 mt-2">
                <span class="badge me-1" :class="badge(requisicion.enviar_compra === 'SI')">Enviar compra</span>
                <span class="badge me-1" :class="badge(requisicion.autoriza_produccion === 'SI')">Autoriza producción</span>
                <span class="badge" :class="badge(!!requisicion.firma_solicita)">Firma solicita</span>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Partidas</div>
            <table class="table mb-0">
                <thead><tr><th>Producto</th><th>Cantidad</th><th>Unidad</th><th>Obs.</th></tr></thead>
                <tbody>
                    <tr v-for="d in requisicion.detalles" :key="d.id">
                        <td>{{ d.producto }}</td>
                        <td>{{ d.cantidad }}</td>
                        <td>{{ d.unidad?.unidad }}</td>
                        <td>{{ d.observacion }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <ConfirmModal
            v-model:show="showConfirm"
            :title="pendingAction?.title ?? 'Confirmar'"
            :message="pendingAction?.message ?? '¿Desea continuar?'"
            :confirm-text="pendingAction?.delete ? 'Eliminar' : 'Confirmar'"
            :confirm-class="pendingAction?.delete || pendingAction?.routeName?.includes('cancelar') ? 'btn-danger' : 'btn-primary'"
            :processing="processing"
            @confirm="confirmPending"
        />
    </AuthenticatedLayout>
</template>
