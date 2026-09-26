<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BsModal from '@/Components/BsModal.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import ModuleGroupTabs from '@/Components/ModuleGroupTabs.vue';
import FormFields from './FormFields.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    departamentos: { type: [Object, Array], default: () => ({ data: [] }) },
    openModal: { type: Boolean, default: false },
    departamento: { type: Object, default: null },
});

const rows = computed(() => (Array.isArray(props.departamentos) ? props.departamentos : props.departamentos?.data ?? []));
const showForm = ref(false);
const showConfirm = ref(false);
const selected = ref(null);
const deletingId = ref(null);
const deleting = ref(false);

const modalTitle = computed(() => (selected.value?.id_departamento ? 'Editar departamento' : 'Nuevo departamento'));

watch(
    () => [props.openModal, props.departamento],
    ([open, departamento]) => {
        if (open) {
            selected.value = departamento;
            showForm.value = true;
        }
    },
    { immediate: true },
);

const openCreate = () => router.get(route('admin.departamentos.index'), { create: 1 }, { preserveState: true, preserveScroll: true });
const openEdit = (row) => router.get(route('admin.departamentos.index'), { edit: row.id_departamento }, { preserveState: true, preserveScroll: true });
const closeForm = () => {
    showForm.value = false;
    selected.value = null;
    router.get(route('admin.departamentos.index'), {}, { preserveState: true, preserveScroll: true, replace: true });
};
const askDelete = (id) => {
    deletingId.value = id;
    showConfirm.value = true;
};
const confirmDelete = () => {
    deleting.value = true;
    router.delete(route('admin.departamentos.destroy', deletingId.value), {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            showConfirm.value = false;
            deletingId.value = null;
        },
    });
};
</script>

<template>
    <Head title="Departamentos — ObraLink ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Departamentos</h3></template>
        <ModuleGroupTabs group="catalogos" />
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <button type="button" class="btn btn-sm btn-primary" @click="openCreate">
                    <i class="fa-solid fa-plus me-1"></i>Nuevo
                </button>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Departamento</th><th>Jefe</th><th>Clave</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
                    <tbody>
                        <tr v-for="d in rows" :key="d.id_departamento">
                            <td>{{ d.departamento }}</td>
                            <td>{{ d.jefe_departamento }}</td>
                            <td>{{ d.departamento_general }}</td>
                            <td>{{ d.status }}</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-primary me-1" @click="openEdit(d)">Editar</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" @click="askDelete(d.id_departamento)">Eliminar</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <BsModal v-model:show="showForm" :title="modalTitle" size="lg" @close="closeForm">
            <FormFields :departamento="selected" embedded @cancel="closeForm" @saved="closeForm" />
        </BsModal>

        <ConfirmModal
            v-model:show="showConfirm"
            title="Eliminar departamento"
            message="¿Eliminar este departamento?"
            confirm-text="Eliminar"
            :processing="deleting"
            @confirm="confirmDelete"
        />
    </AuthenticatedLayout>
</template>
