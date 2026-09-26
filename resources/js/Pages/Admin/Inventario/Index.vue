<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BsModal from '@/Components/BsModal.vue';
import ModuleGroupTabs from '@/Components/ModuleGroupTabs.vue';
import FormFields from './FormFields.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    inventario: { type: [Object, Array], default: () => ({ data: [] }) },
    canManage: { type: Boolean, default: false },
    openModal: { type: Boolean, default: false },
    item: { type: Object, default: null },
});

const rows = computed(() => (Array.isArray(props.inventario) ? props.inventario : props.inventario?.data ?? []));
const showForm = ref(false);
const selected = ref(null);

watch(
    () => [props.openModal, props.item],
    ([open, item]) => {
        if (open) {
            selected.value = item;
            showForm.value = true;
        }
    },
    { immediate: true },
);

const openEdit = (row) => router.get(route('admin.inventario.index'), { edit: row.id_inventario }, { preserveState: true, preserveScroll: true });
const closeForm = () => {
    showForm.value = false;
    selected.value = null;
    router.get(route('admin.inventario.index'), {}, { preserveState: true, preserveScroll: true, replace: true });
};
</script>

<template>
    <Head title="Inventario — ObraLink ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Inventario</h3></template>
        <ModuleGroupTabs group="almacen" />
        <div class="card">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Producto</th><th>Clave</th><th>Cantidad</th><th>Ubicación</th><th>Unidad</th><th>Estado</th>
                        <th v-if="canManage" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="i in rows" :key="i.id_inventario">
                        <td>{{ i.producto?.nombre }}</td>
                        <td>{{ i.producto?.clv_producto }}</td>
                        <td>{{ i.cantidad }}</td>
                        <td>{{ i.ubicacion }}</td>
                        <td>{{ i.producto?.unidad?.unidad }}</td>
                        <td>{{ i.status }}</td>
                        <td v-if="canManage" class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-primary" @click="openEdit(i)">Editar</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <BsModal v-model:show="showForm" title="Editar inventario" size="lg" @close="closeForm">
            <FormFields :inventario="selected" @cancel="closeForm" @saved="closeForm" />
        </BsModal>
    </AuthenticatedLayout>
</template>
