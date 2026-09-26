<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BsModal from '@/Components/BsModal.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import ModuleGroupTabs from '@/Components/ModuleGroupTabs.vue';
import FormFields from './FormFields.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    salidas: { type: [Object, Array], default: () => ({ data: [] }) },
    canManage: { type: Boolean, default: false },
    openModal: { type: Boolean, default: false },
    productos: { type: Array, default: () => [] },
    proyectos: { type: Array, default: () => [] },
});

const rows = computed(() => (Array.isArray(props.salidas) ? props.salidas : props.salidas?.data ?? []));
const showForm = ref(false);
const showConfirm = ref(false);
const deletingId = ref(null);
const deleting = ref(false);

watch(
    () => props.openModal,
    (open) => {
        if (open) showForm.value = true;
    },
    { immediate: true },
);

const openCreate = () => router.get(route('admin.salidas.index'), { create: 1 }, { preserveState: true, preserveScroll: true });
const closeForm = () => {
    showForm.value = false;
    router.get(route('admin.salidas.index'), {}, { preserveState: true, preserveScroll: true, replace: true });
};

const askDelete = (id) => {
    deletingId.value = id;
    showConfirm.value = true;
};

const confirmDelete = () => {
    deleting.value = true;
    router.delete(route('admin.salidas.destroy', deletingId.value), {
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
    <Head title="Salidas — ObraLink ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Salidas de almacén</h3></template>
        <ModuleGroupTabs group="almacen" />
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <button v-if="canManage" type="button" class="btn btn-sm btn-primary" @click="openCreate">
                    <i class="fa-solid fa-plus me-1"></i>Nueva
                </button>
            </div>
            <table class="table mb-0">
                <thead><tr><th>ID</th><th>Fecha</th><th>Envía</th><th>Recibe</th><th>Usuario</th><th class="text-end">Acciones</th></tr></thead>
                <tbody>
                    <tr v-for="s in rows" :key="s.id_salida">
                        <td>{{ s.id_salida }}</td>
                        <td>{{ s.fecha }}</td>
                        <td>{{ s.envia }}</td>
                        <td>{{ s.recibe }}</td>
                        <td>{{ s.usuario?.name }}</td>
                        <td class="text-end">
                            <Link :href="route('admin.salidas.show', s.id_salida)" class="btn btn-sm btn-outline-secondary me-1">Ver</Link>
                            <button v-if="canManage" type="button" class="btn btn-sm btn-outline-danger" @click="askDelete(s.id_salida)">Eliminar</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <BsModal v-model:show="showForm" title="Nueva salida" size="xl" @close="closeForm">
            <FormFields
                :productos="productos"
                :proyectos="proyectos"
                @cancel="closeForm"
                @saved="closeForm"
            />
        </BsModal>

        <ConfirmModal
            v-model:show="showConfirm"
            title="Eliminar salida"
            message="¿Eliminar salida y revertir stock?"
            confirm-text="Eliminar"
            :processing="deleting"
            @confirm="confirmDelete"
        />
    </AuthenticatedLayout>
</template>
