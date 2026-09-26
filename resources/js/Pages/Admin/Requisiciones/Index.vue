<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BsModal from '@/Components/BsModal.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import ModuleGroupTabs from '@/Components/ModuleGroupTabs.vue';
import FormFields from './FormFields.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    requisiciones: { type: [Object, Array], default: () => ({ data: [] }) },
    openModal: { type: Boolean, default: false },
    requisicion: { type: Object, default: null },
    departamentos: { type: Array, default: () => [] },
    centros: { type: Array, default: () => [] },
    proyectos: { type: Array, default: () => [] },
    productos: { type: Array, default: () => [] },
    unidades: { type: Array, default: () => [] },
});

const rows = computed(() => (Array.isArray(props.requisiciones) ? props.requisiciones : props.requisiciones?.data ?? []));
const showForm = ref(false);
const showConfirm = ref(false);
const selected = ref(null);
const deletingId = ref(null);
const deleting = ref(false);
const modalTitle = computed(() => (selected.value?.id_requisicion ? 'Editar requisición' : 'Nueva requisición'));

watch(
    () => [props.openModal, props.requisicion],
    ([open, requisicion]) => {
        if (open) {
            selected.value = requisicion;
            showForm.value = true;
        }
    },
    { immediate: true },
);

const openCreate = () => router.get(route('admin.requisiciones.index'), { create: 1 }, { preserveState: true, preserveScroll: true });
const openEdit = (id) => router.get(route('admin.requisiciones.index'), { edit: id }, { preserveState: true, preserveScroll: true });
const closeForm = () => {
    showForm.value = false;
    selected.value = null;
    router.get(route('admin.requisiciones.index'), {}, { preserveState: true, preserveScroll: true, replace: true });
};
const askDelete = (id) => { deletingId.value = id; showConfirm.value = true; };
const confirmDelete = () => {
    deleting.value = true;
    router.delete(route('admin.requisiciones.destroy', deletingId.value), {
        preserveScroll: true,
        onFinish: () => { deleting.value = false; showConfirm.value = false; deletingId.value = null; },
    });
};
</script>

<template>
    <Head title="Requisiciones — ObraLink ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Requisiciones</h3></template>
        <ModuleGroupTabs group="compras" />
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <button type="button" class="btn btn-sm btn-primary" @click="openCreate"><i class="fa-solid fa-plus me-1"></i>Nueva</button>
            </div>
            <table class="table mb-0">
                <thead><tr><th>ID</th><th>Documento</th><th>Fecha</th><th>Depto</th><th>Urgencia</th><th>Estado</th><th>Indicadores</th><th class="text-end">Acciones</th></tr></thead>
                <tbody>
                    <tr v-for="r in rows" :key="r.id_requisicion">
                        <td>{{ r.id_requisicion }}</td>
                        <td>{{ r.id_documento }}</td>
                        <td>{{ r.fecha }}</td>
                        <td>{{ r.departamento?.departamento }}</td>
                        <td>{{ r.urgencia }}</td>
                        <td>{{ r.status }}</td>
                        <td>
                            <span class="badge text-bg-secondary me-1">compra={{ r.enviar_compra }}</span>
                            <span class="badge text-bg-secondary">prod={{ r.autoriza_produccion }}</span>
                        </td>
                        <td class="text-end">
                            <Link :href="route('admin.requisiciones.show', r.id_requisicion)" class="btn btn-sm btn-outline-info me-1">Ver</Link>
                            <button type="button" class="btn btn-sm btn-outline-primary me-1" @click="openEdit(r.id_requisicion)">Editar</button>
                            <button type="button" class="btn btn-sm btn-outline-danger" @click="askDelete(r.id_requisicion)">Eliminar</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <BsModal v-model:show="showForm" :title="modalTitle" size="xl" @close="closeForm">
            <FormFields
                :requisicion="selected"
                :departamentos="departamentos"
                :centros="centros"
                :proyectos="proyectos"
                :productos="productos"
                :unidades="unidades"
                @cancel="closeForm"
                @saved="closeForm"
            />
        </BsModal>

        <ConfirmModal
            v-model:show="showConfirm"
            title="Eliminar requisición"
            message="¿Eliminar esta requisición?"
            confirm-text="Eliminar"
            :processing="deleting"
            @confirm="confirmDelete"
        />
    </AuthenticatedLayout>
</template>
