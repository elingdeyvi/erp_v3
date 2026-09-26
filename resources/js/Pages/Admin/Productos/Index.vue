<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BsModal from '@/Components/BsModal.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import ModuleGroupTabs from '@/Components/ModuleGroupTabs.vue';
import FormFields from './FormFields.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    productos: { type: [Object, Array], default: () => ({ data: [] }) },
    unidades: { type: Array, default: () => [] },
    proveedores: { type: Array, default: () => [] },
    monedas: { type: Array, default: () => [] },
    departamentos: { type: Array, default: () => [] },
    openModal: { type: Boolean, default: false },
    producto: { type: Object, default: null },
});

const rows = computed(() => (Array.isArray(props.productos) ? props.productos : props.productos?.data ?? []));
const showForm = ref(false);
const showConfirm = ref(false);
const selected = ref(null);
const deletingId = ref(null);
const deleting = ref(false);
const modalTitle = computed(() => (selected.value?.id_producto ? 'Editar producto' : 'Nuevo producto'));

watch(
    () => [props.openModal, props.producto],
    ([open, producto]) => {
        if (open) {
            selected.value = producto;
            showForm.value = true;
        }
    },
    { immediate: true },
);

const openCreate = () => router.get(route('admin.productos.index'), { create: 1 }, { preserveState: true, preserveScroll: true });
const openEdit = (row) => router.get(route('admin.productos.index'), { edit: row.id_producto }, { preserveState: true, preserveScroll: true });
const closeForm = () => {
    showForm.value = false;
    selected.value = null;
    router.get(route('admin.productos.index'), {}, { preserveState: true, preserveScroll: true, replace: true });
};
const askDelete = (id) => { deletingId.value = id; showConfirm.value = true; };
const confirmDelete = () => {
    deleting.value = true;
    router.delete(route('admin.productos.destroy', deletingId.value), {
        preserveScroll: true,
        onFinish: () => { deleting.value = false; showConfirm.value = false; deletingId.value = null; },
    });
};
</script>

<template>
    <Head title="Productos — ObraLink ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Productos</h3></template>
        <ModuleGroupTabs group="proveedores" />
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <button type="button" class="btn btn-sm btn-primary" @click="openCreate"><i class="fa-solid fa-plus me-1"></i>Nuevo</button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Clave</th><th>Nombre</th><th>Unidad</th><th>Costo</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
                    <tbody>
                        <tr v-for="p in rows" :key="p.id_producto">
                            <td>{{ p.clv_producto }}</td>
                            <td>{{ p.nombre }}</td>
                            <td>{{ p.unidad?.unidad }}</td>
                            <td>{{ p.costo }}</td>
                            <td>{{ p.status }}</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-primary me-1" @click="openEdit(p)">Editar</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" @click="askDelete(p.id_producto)">Eliminar</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <BsModal v-model:show="showForm" :title="modalTitle" size="xl" @close="closeForm">
            <FormFields
                :producto="selected"
                :unidades="unidades"
                :proveedores="proveedores"
                :monedas="monedas"
                :departamentos="departamentos"
                @cancel="closeForm"
                @saved="closeForm"
            />
        </BsModal>

        <ConfirmModal
            v-model:show="showConfirm"
            title="Eliminar producto"
            message="¿Eliminar este producto?"
            confirm-text="Eliminar"
            :processing="deleting"
            @confirm="confirmDelete"
        />
    </AuthenticatedLayout>
</template>
