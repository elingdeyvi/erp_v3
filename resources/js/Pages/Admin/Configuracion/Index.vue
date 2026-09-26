<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BsModal from '@/Components/BsModal.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import ModuleGroupTabs from '@/Components/ModuleGroupTabs.vue';
import FormFields from './FormFields.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    configs: { type: [Object, Array], default: () => ({ data: [] }) },
    openModal: { type: Boolean, default: false },
    config: { type: Object, default: null },
});

const rows = computed(() => (Array.isArray(props.configs) ? props.configs : props.configs?.data ?? []));
const showForm = ref(false);
const showConfirm = ref(false);
const selected = ref(null);
const deletingId = ref(null);
const deleting = ref(false);

const modalTitle = computed(() => (selected.value?.id_configuracion ? 'Editar configuración' : 'Nueva configuración'));

watch(
    () => [props.openModal, props.config],
    ([open, config]) => {
        if (open) {
            selected.value = config;
            showForm.value = true;
        }
    },
    { immediate: true },
);

const openCreate = () => router.get(route('admin.configuracion.index'), { create: 1 }, { preserveState: true, preserveScroll: true });
const openEdit = (row) => router.get(route('admin.configuracion.index'), { edit: row.id_configuracion }, { preserveState: true, preserveScroll: true });
const closeForm = () => {
    showForm.value = false;
    selected.value = null;
    router.get(route('admin.configuracion.index'), {}, { preserveState: true, preserveScroll: true, replace: true });
};
const askDelete = (id) => {
    deletingId.value = id;
    showConfirm.value = true;
};
const confirmDelete = () => {
    deleting.value = true;
    router.delete(route('admin.configuracion.destroy', deletingId.value), {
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
    <Head title="Configuración — ObraLink ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Configuración</h3></template>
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
                    <thead><tr><th>#</th><th>Clave</th><th>Tipo</th><th>Valor</th><th>Estatus</th><th class="text-end">Acciones</th></tr></thead>
                    <tbody>
                        <tr v-for="row in rows" :key="row.id_configuracion">
                            <td>{{ row.id_configuracion }}</td>
                            <td>{{ row.clave_config }}</td>
                            <td>{{ row.tipo_config }}</td>
                            <td class="text-truncate" style="max-width: 200px">{{ row.valor }}</td>
                            <td>{{ row.estatus }}</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-primary me-1" @click="openEdit(row)">Editar</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" @click="askDelete(row.id_configuracion)">Eliminar</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <BsModal v-model:show="showForm" :title="modalTitle" size="lg" @close="closeForm">
            <FormFields :config="selected" embedded @cancel="closeForm" @saved="closeForm" />
        </BsModal>

        <ConfirmModal
            v-model:show="showConfirm"
            title="Eliminar configuración"
            message="¿Eliminar esta configuración?"
            confirm-text="Eliminar"
            :processing="deleting"
            @confirm="confirmDelete"
        />
    </AuthenticatedLayout>
</template>
