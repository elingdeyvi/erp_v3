<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BsModal from '@/Components/BsModal.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import ModuleGroupTabs from '@/Components/ModuleGroupTabs.vue';
import FormFields from './FormFields.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    unidades: { type: [Object, Array], default: () => ({ data: [] }) },
    openModal: { type: Boolean, default: false },
    unidad: { type: Object, default: null },
});

const rows = computed(() => (Array.isArray(props.unidades) ? props.unidades : props.unidades?.data ?? []));
const showForm = ref(false);
const showConfirm = ref(false);
const selected = ref(null);
const deletingId = ref(null);
const deleting = ref(false);

const modalTitle = computed(() => (selected.value?.id_unidad ? 'Editar unidad' : 'Nueva unidad'));

watch(
    () => [props.openModal, props.unidad],
    ([open, unidad]) => {
        if (open) {
            selected.value = unidad;
            showForm.value = true;
        }
    },
    { immediate: true },
);

const openCreate = () => router.get(route('admin.unidades.index'), { create: 1 }, { preserveState: true, preserveScroll: true });
const openEdit = (row) => router.get(route('admin.unidades.index'), { edit: row.id_unidad }, { preserveState: true, preserveScroll: true });
const closeForm = () => {
    showForm.value = false;
    selected.value = null;
    router.get(route('admin.unidades.index'), {}, { preserveState: true, preserveScroll: true, replace: true });
};
const askDelete = (id) => {
    deletingId.value = id;
    showConfirm.value = true;
};
const confirmDelete = () => {
    deleting.value = true;
    router.delete(route('admin.unidades.destroy', deletingId.value), {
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
    <Head title="Unidades — ObraLink ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Unidades</h3></template>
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
                    <thead><tr><th>ID</th><th>Unidad</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
                    <tbody>
                        <tr v-for="u in rows" :key="u.id_unidad">
                            <td>{{ u.id_unidad }}</td>
                            <td>{{ u.unidad }}</td>
                            <td>{{ u.status }}</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-primary me-1" @click="openEdit(u)">Editar</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" @click="askDelete(u.id_unidad)">Eliminar</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <BsModal v-model:show="showForm" :title="modalTitle" size="lg" @close="closeForm">
            <FormFields :unidad="selected" embedded @cancel="closeForm" @saved="closeForm" />
        </BsModal>

        <ConfirmModal
            v-model:show="showConfirm"
            title="Eliminar unidad"
            message="¿Eliminar esta unidad?"
            confirm-text="Eliminar"
            :processing="deleting"
            @confirm="confirmDelete"
        />
    </AuthenticatedLayout>
</template>
