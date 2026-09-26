<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    orden: { type: Object, required: true },
    canUpdate: Boolean,
    canDelete: Boolean,
    canCancelar: Boolean,
    canFirmarSolicita: Boolean,
    canFirmarAutoriza: Boolean,
    canFirmarGeneral: Boolean,
    canPagar: Boolean,
});

const showConfirm = ref(false);
const processing = ref(false);
const pendingAction = ref(null);

const pagoForm = useForm({
    fecha: new Date().toISOString().slice(0, 10),
    monto: '',
    forma_pago: 'Transferencia',
    referencia: '',
    observacion: '',
    status: 2,
});

const askAction = (title, message, routeName) => {
    pendingAction.value = { title, message, routeName };
    showConfirm.value = true;
};

const askDelete = () => {
    pendingAction.value = {
        title: 'Eliminar orden',
        message: '¿Eliminar esta orden de compra?',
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
        router.delete(route('admin.ordenes-compras.destroy', props.orden.id_orden_compra), opts);
        return;
    }
    router.post(route(pendingAction.value.routeName, props.orden.id_orden_compra), {}, opts);
};

const submitPago = () => {
    pagoForm.post(route('admin.ordenes-compras.pagos', props.orden.id_orden_compra), {
        preserveScroll: true,
        onSuccess: () => pagoForm.reset('monto', 'referencia', 'observacion'),
    });
};

const badge = (ok) => (ok ? 'text-bg-success' : 'text-bg-secondary');
const pagoLabel = (s) => ({ pendiente: 'Pendiente', parcial: 'Parcial', pagado: 'Pagado' }[s] || 'Pendiente');
</script>
<template>
    <Head :title="`OC #${orden.id_orden_compra}`" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Orden de compra #{{ orden.id_orden_compra }}</h3></template>
        <div class="mb-3 d-flex flex-wrap gap-2">
            <Link v-if="canUpdate" :href="route('admin.ordenes-compras.edit', orden.id_orden_compra)" class="btn btn-primary btn-sm">Editar</Link>
            <button
                v-if="canFirmarSolicita"
                class="btn btn-outline-primary btn-sm"
                @click="askAction('Firmar solicitud', '¿Registrar firma de solicitud?', 'admin.ordenes-compras.firmar-solicita')"
            >Firmar solicita</button>
            <button
                v-if="canFirmarAutoriza"
                class="btn btn-outline-primary btn-sm"
                @click="askAction('Firmar autorización', '¿Registrar firma de autorización?', 'admin.ordenes-compras.firmar-autoriza')"
            >Firmar autoriza</button>
            <button
                v-if="canFirmarGeneral"
                class="btn btn-outline-primary btn-sm"
                @click="askAction('Firmar general', '¿Registrar firma general?', 'admin.ordenes-compras.firmar-general')"
            >Firmar general</button>
            <button
                v-if="canCancelar"
                class="btn btn-warning btn-sm"
                @click="askAction('Cancelar orden', '¿Cancelar esta orden de compra?', 'admin.ordenes-compras.cancelar')"
            >Cancelar</button>
            <button v-if="canDelete" class="btn btn-danger btn-sm" @click="askDelete">Eliminar</button>
            <Link :href="route('admin.ordenes-compras.index')" class="btn btn-secondary btn-sm">Volver</Link>
        </div>
        <div class="card card-body row mb-3">
            <div class="col-md-3"><strong>Fecha:</strong> {{ orden.fecha }}</div>
            <div class="col-md-3"><strong>Proveedor:</strong> {{ orden.proveedor?.razon_social }}</div>
            <div class="col-md-3"><strong>Depto:</strong> {{ orden.departamento?.departamento }}</div>
            <div class="col-md-3"><strong>Proyecto:</strong> {{ orden.proyecto?.nombre || '—' }}</div>
            <div class="col-md-3"><strong>Total:</strong> {{ orden.total }}</div>
            <div class="col-md-3"><strong>Pagado:</strong> {{ orden.monto_pagado ?? 0 }}</div>
            <div class="col-md-3"><strong>Estado pago:</strong> {{ pagoLabel(orden.estado_pago) }}</div>
            <div class="col-md-3"><strong>Estado:</strong> {{ orden.status === 0 ? 'Cancelada' : 'Activa' }}</div>
            <div class="col-12 mt-2">
                <span class="badge me-1" :class="badge(!!orden.firma_solicita)">Firma solicita</span>
                <span class="badge me-1" :class="badge(!!orden.firma_autoriza)">Firma autoriza</span>
                <span class="badge me-1" :class="badge(!!orden.firma_general)">Firma general</span>
                <span class="badge" :class="badge(orden.enviar_compra === 'SI')">Enviar compra</span>
            </div>
        </div>
        <div class="card mb-3">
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

        <div class="card mb-3">
            <div class="card-header">Pagos</div>
            <div class="card-body">
                <table v-if="orden.pagos?.length" class="table table-sm">
                    <thead><tr><th>Fecha</th><th>Monto</th><th>Forma</th><th>Ref.</th><th>Estado</th></tr></thead>
                    <tbody>
                        <tr v-for="p in orden.pagos" :key="p.id_pago">
                            <td>{{ String(p.fecha || '').slice(0, 10) }}</td>
                            <td>{{ p.monto }}</td>
                            <td>{{ p.forma_pago }}</td>
                            <td>{{ p.referencia || '—' }}</td>
                            <td>{{ p.status === 2 ? 'Pagado' : p.status === 0 ? 'Anulado' : 'Pendiente' }}</td>
                        </tr>
                    </tbody>
                </table>
                <p v-else class="text-muted small mb-3">Sin pagos registrados.</p>
                <form v-if="canPagar" class="row g-2" @submit.prevent="submitPago">
                    <div class="col-md-2"><input v-model="pagoForm.fecha" type="date" class="form-control form-control-sm" required /></div>
                    <div class="col-md-2"><input v-model="pagoForm.monto" type="number" step="0.01" min="0.01" class="form-control form-control-sm" placeholder="Monto" required /></div>
                    <div class="col-md-2"><input v-model="pagoForm.forma_pago" class="form-control form-control-sm" placeholder="Forma" /></div>
                    <div class="col-md-3"><input v-model="pagoForm.referencia" class="form-control form-control-sm" placeholder="Referencia" /></div>
                    <div class="col-md-3"><button class="btn btn-sm btn-primary w-100" :disabled="pagoForm.processing">Registrar pago</button></div>
                </form>
            </div>
        </div>

        <ConfirmModal
            v-model:show="showConfirm"
            :title="pendingAction?.title ?? 'Confirmar'"
            :message="pendingAction?.message ?? '¿Desea continuar?'"
            :processing="processing"
            @confirm="confirmPending"
        />
    </AuthenticatedLayout>
</template>
