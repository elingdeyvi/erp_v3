<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BsModal from '@/Components/BsModal.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import ModuleGroupTabs from '@/Components/ModuleGroupTabs.vue';
import FormFields from './FormFields.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    cotizaciones: { type: [Object, Array], default: () => ({ data: [] }) },
    openModal: { type: Boolean, default: false },
    cotizacion: { type: Object, default: null },
    canManage: { type: Boolean, default: false },
    proveedores: { type: Array, default: () => [] },
    proyectos: { type: Array, default: () => [] },
    requisiciones: { type: Array, default: () => [] },
    productos: { type: Array, default: () => [] },
    ivas: { type: Array, default: () => [] },
    monedas: { type: Array, default: () => [] },
});

const rows = computed(() => (Array.isArray(props.cotizaciones) ? props.cotizaciones : props.cotizaciones?.data ?? []));
const showForm = ref(false);
const showConfirm = ref(false);
const selected = ref(null);
const deletingId = ref(null);
const deleting = ref(false);
const selectingId = ref(null);

const statusLabel = (s) => ({ 0: 'Descartada', 1: 'Borrador', 2: 'Enviada', 3: 'Seleccionada' }[s] ?? s);

watch(
    () => [props.openModal, props.cotizacion],
    ([open, cotizacion]) => {
        if (open) {
            selected.value = cotizacion;
            showForm.value = true;
        }
    },
    { immediate: true },
);

const openCreate = () => router.get(route('admin.cotizaciones.index'), { create: 1 }, { preserveState: true, preserveScroll: true });
const openEdit = (row) => router.get(route('admin.cotizaciones.index'), { edit: row.id_cotizacion }, { preserveState: true, preserveScroll: true });
const closeForm = () => {
    showForm.value = false;
    selected.value = null;
    router.get(route('admin.cotizaciones.index'), {}, { preserveState: true, preserveScroll: true, replace: true });
};
const askDelete = (id) => {
    deletingId.value = id;
    showConfirm.value = true;
};
const confirmDelete = () => {
    deleting.value = true;
    router.delete(route('admin.cotizaciones.destroy', deletingId.value), {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            showConfirm.value = false;
            deletingId.value = null;
        },
    });
};
const seleccionar = (id) => {
    selectingId.value = id;
    router.post(route('admin.cotizaciones.seleccionar', id), {}, {
        preserveScroll: true,
        onFinish: () => { selectingId.value = null; },
    });
};
</script>

<template>
    <Head title="Cotizaciones — ObraLink ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Cotizaciones</h3></template>
        <ModuleGroupTabs group="compras" />
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Comparativo multi-proveedor</h3>
                <button v-if="canManage" type="button" class="btn btn-sm btn-primary" @click="openCreate">
                    <i class="fa-solid fa-plus me-1"></i>Nueva
                </button>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Fecha</th>
                            <th>Proveedor</th>
                            <th>Proyecto</th>
                            <th>Req</th>
                            <th class="text-end">Total</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="c in rows" :key="c.id_cotizacion">
                            <td>{{ c.id_cotizacion }}</td>
                            <td>{{ String(c.fecha || '').slice(0, 10) }}</td>
                            <td>{{ c.proveedor?.razon_social || '—' }}</td>
                            <td>{{ c.proyecto?.nombre || '—' }}</td>
                            <td>{{ c.id_requisicion || '—' }}</td>
                            <td class="text-end">{{ Number(c.total || 0).toFixed(2) }}</td>
                            <td><span class="badge text-bg-secondary">{{ statusLabel(c.status) }}</span></td>
                            <td class="text-end text-nowrap">
                                <button
                                    v-if="canManage && c.status !== 3 && c.status !== 0"
                                    type="button"
                                    class="btn btn-sm btn-success me-1"
                                    :disabled="selectingId === c.id_cotizacion"
                                    @click="seleccionar(c.id_cotizacion)"
                                >→ OC</button>
                                <button
                                    v-if="canManage && c.status !== 3"
                                    type="button"
                                    class="btn btn-sm btn-outline-primary me-1"
                                    @click="openEdit(c)"
                                >Editar</button>
                                <button
                                    v-if="canManage && c.status !== 3"
                                    type="button"
                                    class="btn btn-sm btn-outline-danger"
                                    @click="askDelete(c.id_cotizacion)"
                                >Eliminar</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <BsModal :show="showForm" :title="selected?.id_cotizacion ? 'Editar cotización' : 'Nueva cotización'" size="xl" @close="closeForm">
            <FormFields
                :cotizacion="selected"
                :proveedores="proveedores"
                :proyectos="proyectos"
                :requisiciones="requisiciones"
                :productos="productos"
                :ivas="ivas"
                :monedas="monedas"
                @cancel="closeForm"
                @saved="closeForm"
            />
        </BsModal>
        <ConfirmModal
            :show="showConfirm"
            title="Eliminar cotización"
            message="¿Eliminar esta cotización?"
            :processing="deleting"
            @confirm="confirmDelete"
            @cancel="showConfirm = false"
        />
    </AuthenticatedLayout>
</template>
