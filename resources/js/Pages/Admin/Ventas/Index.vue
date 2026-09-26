<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BsModal from '@/Components/BsModal.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import ModuleGroupTabs from '@/Components/ModuleGroupTabs.vue';
import FormFields from './FormFields.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    ventas: { type: [Object, Array], default: () => ({ data: [] }) },
    openModal: { type: Boolean, default: false },
    venta: { type: Object, default: null },
    clientes: { type: Array, default: () => [] },
    proyectos: { type: Array, default: () => [] },
    productos: { type: Array, default: () => [] },
    unidades: { type: Array, default: () => [] },
});

const rows = computed(() => (Array.isArray(props.ventas) ? props.ventas : props.ventas?.data ?? []));
const showForm = ref(false);
const showConfirm = ref(false);
const selected = ref(null);
const deletingId = ref(null);
const deleting = ref(false);
const modalTitle = computed(() => (selected.value?.id ? 'Editar venta' : 'Nueva venta'));

watch(
    () => [props.openModal, props.venta],
    ([open, venta]) => {
        if (open) {
            selected.value = venta;
            showForm.value = true;
        }
    },
    { immediate: true },
);

const openCreate = () => router.get(route('admin.ventas.index'), { create: 1 }, { preserveState: true, preserveScroll: true });
const openEdit = (id) => router.get(route('admin.ventas.index'), { edit: id }, { preserveState: true, preserveScroll: true });
const closeForm = () => {
    showForm.value = false;
    selected.value = null;
    router.get(route('admin.ventas.index'), {}, { preserveState: true, preserveScroll: true, replace: true });
};
const askDelete = (id) => { deletingId.value = id; showConfirm.value = true; };
const confirmDelete = () => {
    deleting.value = true;
    router.delete(route('admin.ventas.destroy', deletingId.value), {
        preserveScroll: true,
        onFinish: () => { deleting.value = false; showConfirm.value = false; deletingId.value = null; },
    });
};
</script>

<template>
    <Head title="Ventas — ObraLink ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Ventas (Requerimientos)</h3></template>
        <ModuleGroupTabs group="cliente" />
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <button type="button" class="btn btn-sm btn-primary" @click="openCreate"><i class="fa-solid fa-plus me-1"></i>Nuevo</button>
            </div>
            <table class="table mb-0">
                <thead><tr><th>ID</th><th>Folio</th><th>Fecha</th><th>Cliente</th><th>OC</th><th>Estado</th><th>Flujo</th><th class="text-end">Acciones</th></tr></thead>
                <tbody>
                    <tr v-for="v in rows" :key="v.id">
                        <td>{{ v.id }}</td>
                        <td>{{ v.folio }}</td>
                        <td>{{ v.fecha }}</td>
                        <td>{{ v.cliente?.name }}</td>
                        <td>{{ v.oc }}</td>
                        <td>{{ v.status }}</td>
                        <td>
                            <span class="badge text-bg-secondary me-1">Prod: {{ v.enviar_produccion }}</span>
                            <span class="badge text-bg-secondary">Fin: {{ v.finalizado }}</span>
                        </td>
                        <td class="text-end">
                            <Link :href="route('admin.ventas.show', v.id)" class="btn btn-sm btn-outline-info me-1">Ver</Link>
                            <button type="button" class="btn btn-sm btn-outline-primary me-1" @click="openEdit(v.id)">Editar</button>
                            <button type="button" class="btn btn-sm btn-outline-danger" @click="askDelete(v.id)">Eliminar</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <BsModal v-model:show="showForm" :title="modalTitle" size="xl" @close="closeForm">
            <FormFields
                :venta="selected"
                :clientes="clientes"
                :proyectos="proyectos"
                :productos="productos"
                :unidades="unidades"
                @cancel="closeForm"
                @saved="closeForm"
            />
        </BsModal>

        <ConfirmModal
            v-model:show="showConfirm"
            title="Eliminar venta"
            message="¿Eliminar este requerimiento de venta?"
            confirm-text="Eliminar"
            :processing="deleting"
            @confirm="confirmDelete"
        />
    </AuthenticatedLayout>
</template>
